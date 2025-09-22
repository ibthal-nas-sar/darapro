<?php

namespace App\Providers;

use App\Services\ArabicTextProcessor;
use Illuminate\Support\ServiceProvider;

class ArabicTextServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(ArabicTextProcessor::class, function () {
            return new ArabicTextProcessor();
        });
    }

    public function boot()
    {
        //
    }
}