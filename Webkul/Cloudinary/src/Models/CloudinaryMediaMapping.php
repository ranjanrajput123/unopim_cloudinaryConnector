<?php

namespace Webkul\Cloudinary\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Cloudinary\Contracts\CloudinaryMediaMapping as CloudinaryMediaMappingContract;
use Webkul\HistoryControl\Contracts\HistoryAuditable;
use Webkul\HistoryControl\Interfaces\PresentableHistoryInterface;
use Webkul\HistoryControl\Traits\HistoryTrait;

class CloudinaryMediaMapping extends Model implements CloudinaryMediaMappingContract, PresentableHistoryInterface, HistoryAuditable
{
    use HistoryTrait;

    protected $auditExclude = ['local_path', 'cloudinary_url'];

    protected $historyTags = ['cloudinary_media_mappings'];

    protected $table = 'cloudinary_media_mappings';

    public $timestamps = true;

    protected $fillable = [
        'model_type',
        'model_id',
        'field',
        'local_path',
        'cloudinary_url',
        'public_id',
        'status',
        'extra',
    ];

    protected $casts = [
        'extra' => 'array',
        'status' => 'boolean',
    ];

    public static function getPresenters(): array
    {
        return [
            'common' => \Webkul\Cloudinary\Presenters\MediaMappingPresenter::class,
        ];
    }

    public function getPrimaryModelIdForHistory(): int
    {
        return 1;
    }
}
