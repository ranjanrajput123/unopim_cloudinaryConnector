<?php

namespace Webkul\Cloudinary\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Webkul\Cloudinary\Repositories\MediaMappingRepository;
use Webkul\Cloudinary\Services\CloudinaryService;

class SyncMediaToCloudinary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 30;

    public function __construct(
        protected int|null $modelId = null,
        protected string|null $modelType = null,
        protected string|null $eventType = null
    ) {}

    public function handle(CloudinaryService $cloudinaryService, MediaMappingRepository $mediaMappingRepository): void
    {
        if (! $cloudinaryService->isEnabled()) {
            return;
        }

        if ($this->modelId && $this->modelType) {
            $this->syncModel($this->modelId, $this->modelType, $cloudinaryService, $mediaMappingRepository);
        } else {
            $this->syncAll($cloudinaryService, $mediaMappingRepository);
        }
    }

    protected function syncModel(int $modelId, string $modelType, CloudinaryService $cloudinaryService, MediaMappingRepository $mediaMappingRepository): void
    {
        if (! class_exists($modelType)) {
            return;
        }

        $model = $modelType::find($modelId);

        if (! $model) {
            return;
        }

        $mediaPaths = $this->getMediaPaths($model);

        foreach ($mediaPaths as $field => $path) {
            if (! $path) {
                continue;
            }

            $mapping = $mediaMappingRepository->findOneBy([
                'model_type' => $modelType,
                'model_id'   => $modelId,
                'field'      => $field,
            ]);

            $alreadySynced = $mapping && $mapping->status && ! $this->isModelLocalPath($model, $field, $path);

            if ($alreadySynced) {
                continue;
            }

            $result = $cloudinaryService->uploadFromPath($path);

            if (! $result['success']) {
                Log::error('Cloudinary sync failed', ['model' => $modelType, 'id' => $modelId, 'field' => $field, 'error' => $result['message']]);

                continue;
            }

            $mediaMappingRepository->updateOrCreateMapping([
                'model_type'     => $modelType,
                'model_id'       => $modelId,
                'field'          => $field,
                'local_path'     => $path,
                'cloudinary_url' => $result['url'],
                'public_id'      => $result['public_id'],
                'status'         => 1,
            ]);

            $this->updateModelMediaPath($model, $field, $path, $result['url']);
        }
    }

    protected function syncAll(CloudinaryService $cloudinaryService, MediaMappingRepository $mediaMappingRepository): void
    {
        $products = \Webkul\Product\Models\Product::all();

        foreach ($products as $product) {
            $this->syncModel($product->id, get_class($product), $cloudinaryService, $mediaMappingRepository);
        }
    }

    protected function getMediaPaths(object $model): array
    {
        $paths = [];

        try {
            if ($model instanceof \Webkul\Product\Models\Product) {
                foreach ($model->images as $image) {
                    if (! $image->path) {
                        continue;
                    }

                    if (filter_var($image->path, FILTER_VALIDATE_URL)) {
                        continue;
                    }

                    $paths['image_'.$image->position] = storage_path('app/public/'.$image->path);
                }

                $values = $model->values;

                foreach (['common', 'channel_specific', 'channel_locale_specific'] as $scope) {
                    if (! isset($values[$scope])) {
                        continue;
                    }

                    $scopeValues = $values[$scope];

                    if ($scope === 'channel_locale_specific') {
                        foreach ($scopeValues as $channel => $locales) {
                            foreach ($locales as $locale => $attributes) {
                                $this->extractMediaFromScope($attributes, $paths);
                            }
                        }
                    } elseif ($scope === 'channel_specific') {
                        foreach ($scopeValues as $channel => $attributes) {
                            $this->extractMediaFromScope($attributes, $paths);
                        }
                    } else {
                        $this->extractMediaFromScope($scopeValues, $paths);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Cloudinary media path extraction skipped', [
                'model' => $model::class,
                'id' => $model->id ?? null,
                'error' => $e->getMessage(),
            ]);
        }

        if ($model instanceof \Webkul\Attribute\Models\AttributeOption) {
            try {
                if ($model->swatch_value && ! filter_var($model->swatch_value, FILTER_VALIDATE_URL)) {
                    $paths['swatch_value'] = storage_path('app/public/'.$model->swatch_value);
                }
            } catch (\Throwable $e) {
                Log::warning('Cloudinary attribute option path extraction skipped', [
                    'model' => $model::class,
                    'id' => $model->id ?? null,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $paths;
    }

    protected function extractMediaFromScope(array $attributes, array &$paths): void
    {
        foreach ($attributes as $attributeCode => $fieldValue) {
            if (is_string($fieldValue) && str_contains($fieldValue, 'product') && ! filter_var($fieldValue, FILTER_VALIDATE_URL)) {
                $paths[$attributeCode] = storage_path('app/public/'.$fieldValue);
            }
        }
    }

    protected function updateModelMediaPath(object $model, string $field, string $localPath, string $cloudinaryUrl): void
    {
        if (str_starts_with($field, 'image_')) {
            $position = (int) str_replace('image_', '', $field);

            $image = $model->images->firstWhere('position', $position);

            if ($image) {
                $image->update(['path' => $cloudinaryUrl]);
            }

            return;
        }

        if (! $model instanceof \Webkul\Product\Models\Product) {
            return;
        }

        $relativePath = str_replace(storage_path('app/public/'), '', $localPath);
        $relativePath = str_replace('\\', '/', $relativePath);

        $values = $model->values ?? [];

        $values = $this->replacePathInValues($values, $relativePath, $cloudinaryUrl);

        $model->forceFill(['values' => $values])->save();
    }

    protected function isModelLocalPath(object $model, string $field, string $localPath): bool
    {
        if (str_starts_with($field, 'image_')) {
            $position = (int) str_replace('image_', '', $field);

            $image = $model->images->firstWhere('position', $position);

            if (! $image) {
                return true;
            }

            return filter_var($image->path, FILTER_VALIDATE_URL) === false;
        }

        if (! $model instanceof \Webkul\Product\Models\Product) {
            return false;
        }

        $relativePath = str_replace(storage_path('app/public/'), '', $localPath);
        $relativePath = str_replace('\\', '/', $relativePath);

        $values = $model->values ?? [];

        return $this->pathExistsInValues($values, $relativePath);
    }

    protected function replacePathInValues($values, string $localPath, string $cloudinaryUrl)
    {
        if (is_array($values)) {
            foreach ($values as $key => $value) {
                $values[$key] = $this->replacePathInValues($value, $localPath, $cloudinaryUrl);
            }
        } elseif (is_string($values) && $this->isSameLocalPath($values, $localPath)) {
            return $cloudinaryUrl;
        }

        return $values;
    }

    protected function isSameLocalPath(string $storedPath, string $localPath): bool
    {
        $normalizedStored = str_replace(['\\', '/'], '/', $storedPath);
        $normalizedLocal = str_replace(['\\', '/'], '/', $localPath);

        return $normalizedStored === $normalizedLocal;
    }

    protected function pathExistsInValues($values, string $localPath): bool
    {
        if (is_array($values)) {
            foreach ($values as $value) {
                if ($this->pathExistsInValues($value, $localPath)) {
                    return true;
                }
            }

            return false;
        }

        return $this->isSameLocalPath((string) $values, $localPath);
    }
}
