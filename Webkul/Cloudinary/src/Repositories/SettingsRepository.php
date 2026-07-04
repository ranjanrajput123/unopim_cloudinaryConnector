<?php

namespace Webkul\Cloudinary\Repositories;

use Webkul\Cloudinary\Models\CloudinarySetting;
use Webkul\Core\Eloquent\Repository;

class SettingsRepository extends Repository
{
    public function model(): string
    {
        return CloudinarySetting::class;
    }

    public function createOrUpdate(string $field, $value, array $extra = [])
    {
        return $this->updateOrCreate(
            ['field' => $field],
            [
                'value' => $value,
                'extra' => $extra,
            ]
        );
    }

    public function getAllDataAndNormalize(): array
    {
        $configurations = $this->all();
        $normalizedData = [];

        foreach ($configurations as $config) {
            $value = $config->value;

            if ($config->field === 'enabled' || $config->field === 'auto_sync_enabled') {
                $value = (int) $config->value;
            }

            $normalizedData[$config->field] = $value;
        }

        return $normalizedData;
    }

    public function isEnabled(): bool
    {
        return (bool) ((int) $this->where('field', 'enabled')->first()?->value ?? 0);
    }

    public function isAutoSyncEnabled(): bool
    {
        return (bool) ((int) $this->where('field', 'auto_sync_enabled')->first()?->value ?? 0);
    }

    public function getCloudName(): ?string
    {
        return $this->where('field', 'cloud_name')->first()?->value;
    }

    public function getApiKey(): ?string
    {
        return $this->where('field', 'api_key')->first()?->value;
    }

    public function getApiSecret(): ?string
    {
        return $this->where('field', 'api_secret')->first()?->value;
    }

    public function getFolder(): ?string
    {
        return $this->where('field', 'folder')->first()?->value;
    }
}
