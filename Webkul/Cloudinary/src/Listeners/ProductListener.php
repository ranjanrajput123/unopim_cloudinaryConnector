<?php

namespace Webkul\Cloudinary\Listeners;

use Webkul\Cloudinary\Jobs\SyncMediaToCloudinary;
use Webkul\Cloudinary\Repositories\SettingsRepository;
use Webkul\Cloudinary\Services\CloudinaryService;
use Webkul\Product\Models\Product as ProductModel;

class ProductListener
{
    public function __construct(
        protected SettingsRepository $settingsRepository,
        protected CloudinaryService $cloudinaryService
    ) {}

    public function afterCreate(ProductModel $product): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        $this->queueSync($product, 'create');
    }

    public function afterUpdate(ProductModel $product): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        $this->queueSync($product, 'update');
    }

    public function afterBulkEdit(array $ids): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        foreach ($ids as $id) {
            $product = ProductModel::find($id);

            if ($product) {
                $this->queueSync($product, 'update');
            }
        }
    }

    public function afterBulkUpdate(array $ids): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        foreach ($ids as $id) {
            $product = ProductModel::find($id);

            if ($product) {
                $this->queueSync($product, 'update');
            }
        }
    }

    public function beforeImport(array $data): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        if (isset($data['products']) && is_array($data['products'])) {
            foreach ($data['products'] as $productData) {
                if (isset($productData['sku'])) {
                    $product = ProductModel::where('sku', $productData['sku'])->first();

                    if ($product) {
                        $this->queueSync($product, 'update');
                    }
                }
            }
        }
    }

    protected function shouldSync(): bool
    {
        return $this->cloudinaryService->isEnabled()
            && $this->cloudinaryService->isAutoSyncEnabled();
    }

    protected function queueSync(ProductModel $product, string $eventType): void
    {
        SyncMediaToCloudinary::dispatch($product->id, get_class($product), $eventType);
    }
}
