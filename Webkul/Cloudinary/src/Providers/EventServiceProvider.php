<?php

namespace Webkul\Cloudinary\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Webkul\Cloudinary\Listeners\Asset;
use Webkul\Cloudinary\Listeners\ProductListener;
use Webkul\Cloudinary\Listeners\SettingsListener;

class EventServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Event::listen('catalog.product.create.after', [ProductListener::class, 'afterCreate']);
        Event::listen('catalog.product.update.after', [ProductListener::class, 'afterUpdate']);
        Event::listen('catalog.product.bulk.edit.after', [ProductListener::class, 'afterBulkEdit']);
        Event::listen('data_transfer.imports.batch.product.save.after', [ProductListener::class, 'afterBulkUpdate']);
        Event::listen('data_transfer.imports.bulk.import.before', [ProductListener::class, 'beforeImport']);

        Event::listen('attribute.option.create.after', [Asset::class, 'afterSwatchCreate']);
        Event::listen('attribute.option.update.after', [Asset::class, 'afterSwatchUpdate']);

        Event::listen('core.model.proxy.sync.cloudinarySettings', [SettingsListener::class, 'afterUpdate']);
    }
}
