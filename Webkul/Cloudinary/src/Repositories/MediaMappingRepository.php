<?php

namespace Webkul\Cloudinary\Repositories;

use Webkul\Cloudinary\Models\CloudinaryMediaMapping;
use Webkul\Core\Eloquent\Repository;

class MediaMappingRepository extends Repository
{
    public function model(): string
    {
        return CloudinaryMediaMapping::class;
    }

    public function findOneBy(array $criteria): ?CloudinaryMediaMapping
    {
        return $this->where($criteria)->first();
    }

    public function updateOrCreateMapping(array $attributes): CloudinaryMediaMapping
    {
        return $this->updateOrCreate(
            [
                'model_type' => $attributes['model_type'],
                'model_id'   => $attributes['model_id'],
                'field'      => $attributes['field'],
            ],
            [
                'local_path'     => $attributes['local_path'] ?? null,
                'cloudinary_url' => $attributes['cloudinary_url'] ?? null,
                'public_id'      => $attributes['public_id'] ?? null,
                'status'         => $attributes['status'] ?? 0,
                'extra'          => $attributes['extra'] ?? [],
            ]
        );
    }
}
