<?php

namespace Webkul\Cloudinary\Listeners;

use Illuminate\Support\Facades\Log;
use Webkul\Cloudinary\Jobs\RestoreMediaFromCloudinary;

class SettingsListener
{
    public function afterUpdate(array $payload): void
    {
        $oldValues = $payload['old_values'] ?? [];
        $newValues = $payload['new_values'] ?? [];

        Log::info('Cloudinary settings listener triggered', [
            'old_enabled' => $oldValues['enabled'] ?? null,
            'new_enabled' => $newValues['enabled'] ?? null,
        ]);

        if (empty($oldValues['enabled']) || ! empty($newValues['enabled'])) {
            return;
        }

        try {
            RestoreMediaFromCloudinary::dispatchSync();

            Log::info('Cloudinary auto restore completed');
        } catch (\Throwable $e) {
            Log::error('Cloudinary auto restore failed', ['error' => $e->getMessage()]);
        }
    }
}
