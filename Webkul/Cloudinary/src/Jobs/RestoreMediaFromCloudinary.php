<?php

namespace Webkul\Cloudinary\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Webkul\Cloudinary\Repositories\MediaMappingRepository;
use Webkul\Cloudinary\Services\CloudinaryService;

class RestoreMediaFromCloudinary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 30;

    public function __construct(
        protected int|null $modelId = null,
        protected string|null $modelType = null,
    ) {}

    public function handle(): void
    {
        $cloudinaryService = app(CloudinaryService::class);
        $mediaMappingRepository = app(MediaMappingRepository::class);

        if ($this->modelId && $this->modelType) {
            $this->restoreModel($this->modelId, $this->modelType, $cloudinaryService, $mediaMappingRepository);
        } else {
            $this->restoreAll($cloudinaryService, $mediaMappingRepository);
        }
    }

    protected function restoreModel(int $modelId, string $modelType, CloudinaryService $cloudinaryService, MediaMappingRepository $mediaMappingRepository): void
    {
        if (! class_exists($modelType)) {
            return;
        }

        $model = $modelType::find($modelId);

        if (! $model) {
            return;
        }

        $mappings = $mediaMappingRepository->findWhere([
                'model_type' => $modelType,
                'model_id'   => $modelId,
                'status'     => 1,
            ]);

        foreach ($mappings as $mapping) {
            if (! $mapping->cloudinary_url || ! $mapping->local_path) {
                continue;
            }

            $this->downloadMedia($mapping);
        }
    }

    protected function restoreAll(CloudinaryService $cloudinaryService, MediaMappingRepository $mediaMappingRepository): void
    {
        $mappings = $mediaMappingRepository->findWhere(['status' => 1]);

        foreach ($mappings as $mapping) {
            if (! $mapping->cloudinary_url || ! $mapping->local_path) {
                continue;
            }

            $this->downloadMedia($mapping);
        }
    }

    protected function downloadMedia(object $mapping): void
    {
        try {
            $localPath = $mapping->local_path;

            if (file_exists($localPath)) {
                $this->restoreModelPath($mapping);

                return;
            }

            $directory = dirname($localPath);

            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $content = file_get_contents($mapping->cloudinary_url);

            if ($content === false) {
                Log::error('Cloudinary restore download failed', ['mapping_id' => $mapping->id, 'url' => $mapping->cloudinary_url]);

                return;
            }

            file_put_contents($localPath, $content);

            $this->restoreModelPath($mapping);
        } catch (\Throwable $e) {
            Log::error('Cloudinary restore failed', ['mapping_id' => $mapping->id, 'error' => $e->getMessage()]);
        }
    }

    protected function restoreModelPath(object $mapping): void
    {
        if (! class_exists($mapping->model_type)) {
            return;
        }

        $model = $mapping->model_type::find($mapping->model_id);

        if (! $model) {
            return;
        }

        if (str_starts_with($mapping->field, 'image_')) {
            $position = (int) str_replace('image_', '', $mapping->field);

            $image = $model->images->firstWhere('position', $position);

            if ($image) {
                $relativePath = str_replace(storage_path('app/public/'), '', $mapping->local_path);
                $relativePath = str_replace('\\', '/', $relativePath);

                $image->update(['path' => $relativePath]);
            }

            return;
        }

        if (! $model instanceof \Webkul\Product\Models\Product) {
            return;
        }

        $relativePath = str_replace(storage_path('app/public/'), '', $mapping->local_path);
        $relativePath = str_replace('\\', '/', $relativePath);

        $values = $model->values ?? [];

        foreach ($values as $scopeKey => $scopeValue) {
            if (! is_array($scopeValue)) {
                continue;
            }

            $values[$scopeKey] = $this->replaceCloudinaryUrlInValues($scopeValue, $mapping->cloudinary_url, $relativePath);
        }

        $model->forceFill(['values' => $values])->save();
    }

    protected function replaceCloudinaryUrlInValues($values, string $cloudinaryUrl, string $localPath)
    {
        if (is_array($values)) {
            foreach ($values as $key => $value) {
                $values[$key] = $this->replaceCloudinaryUrlInValues($value, $cloudinaryUrl, $localPath);
            }
        } elseif (is_string($values) && $values === $cloudinaryUrl) {
            return $localPath;
        }

        return $values;
    }
}
