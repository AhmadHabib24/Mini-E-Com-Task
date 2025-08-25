<?php
// app/Listeners/SendProductNotification.php

namespace App\Listeners;

use App\Events\ProductCreated;
use App\Models\User;
use App\Notifications\ProductPendingApproval;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendProductNotification implements ShouldQueue
{
    public function handle(ProductCreated $event): void
    {
        $admins = User::where('role', 'admin')->get();
        
        Notification::send($admins, new ProductPendingApproval($event->product));
    }
}