<?php

namespace Webkul\Cloudinary\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Cloudinary\Contracts\CloudinarySetting as CloudinarySettingContract;
use Webkul\HistoryControl\Contracts\HistoryAuditable;
use Webkul\HistoryControl\Interfaces\PresentableHistoryInterface;
use Webkul\HistoryControl\Traits\HistoryTrait;

class CloudinarySetting extends Model implements CloudinarySettingContract, HistoryAuditable, PresentableHistoryInterface
{
    use HistoryTrait;

    protected $auditExclude = ['apiSecret', 'value'];

    protected $historyTags = ['cloudinary_settings'];

    protected $table = 'cloudinary_settings';

    public $timestamps = true;

    protected $fillable = [
        'field',
        'value',
        'extra',
    ];

    protected $casts = [
        'extra' => 'array',
    ];

    public static function getPresenters(): array
    {
        return [
            'common' => \Webkul\Cloudinary\Presenters\SettingsPresenter::class,
        ];
    }

    public function getPrimaryModelIdForHistory(): int
    {
        return 1;
    }
}
