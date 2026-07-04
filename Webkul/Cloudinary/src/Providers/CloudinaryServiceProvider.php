<?php

namespace Webkul\Cloudinary\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Cloudinary\Models\CloudinarySetting;
use Webkul\Cloudinary\Models\CloudinaryMediaMapping;

class CloudinaryServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Route::middleware('web')->group(__DIR__.'/../Routes/web.php');

        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'cloudinary');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'cloudinary');

        $this->app->register(EventServiceProvider::class);
    }

    public function register()
    {
        $this->registerConfig();
    }

    protected function registerConfig()
    {
        $this->mergeConfigFrom(dirname(__DIR__).'/Config/menu.php', 'menu.admin');

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/acl.php', 'acl'
        );
    }
}
