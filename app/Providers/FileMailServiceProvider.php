<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Mailers\FileMailer;

class FileMailServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->extend('mail.manager', function($manager) {
            $manager->extend('file', function() {
                return new FileMailer;
            });
            return $manager;
        });
    }
}
