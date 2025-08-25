<?php
// app/Providers/EventServiceProvider.php

namespace App\Providers;

use App\Events\ProductCreated;
use App\Listeners\SendProductNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        ProductCreated::class => [
            SendProductNotification::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}