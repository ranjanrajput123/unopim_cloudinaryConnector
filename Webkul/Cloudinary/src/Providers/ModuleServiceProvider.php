<?php

namespace Webkul\Cloudinary\Providers;

use Konekt\Concord\BaseModuleServiceProvider;
use Webkul\Cloudinary\Models\CloudinaryMediaMapping;
use Webkul\Cloudinary\Models\CloudinarySetting;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        CloudinarySetting::class,
        CloudinaryMediaMapping::class,
    ];
}
