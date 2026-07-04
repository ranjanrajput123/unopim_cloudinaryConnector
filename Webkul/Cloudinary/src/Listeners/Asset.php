<?php

namespace Webkul\Cloudinary\Listeners;

use Illuminate\Support\Facades\Storage;
use Webkul\Attribute\Models\AttributeOption;
use Webkul\Cloudinary\Jobs\SyncMediaToCloudinary;
use Webkul\Cloudinary\Repositories\SettingsRepository;
use Webkul\Cloudinary\Services\CloudinaryService;

class Asset
{
    public function __construct(
        protected SettingsRepository $settingsRepository,
        protected CloudinaryService $cloudinaryService
    ) {}

    public function afterSwatchCreate(AttributeOption $option): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        if (! $option->swatch_value) {
            return;
        }

        $this->queueSync($option, 'create');
    }

    public function afterSwatchUpdate(AttributeOption $option): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        if (! $option->swatch_value) {
            return;
        }

        $this->queueSync($option, 'update');
    }

    protected function shouldSync(): bool
    {
        return $this->cloudinaryService->isEnabled()
            && $this->cloudinaryService->isAutoSyncEnabled();
    }

    protected function queueSync(AttributeOption $option, string $eventType): void
    {
        SyncMediaToCloudinary::dispatch($option->id, get_class($option), $eventType);
    }
}
