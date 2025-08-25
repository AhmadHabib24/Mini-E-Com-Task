<?php
// app/Notifications/ProductPendingApproval.php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductPendingApproval extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // Store in database AND send email
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Product Pending Approval')
                    ->line('New product pending approval.')
                    ->line('Product: ' . $this->product->name)
                    ->line('Vendor: ' . $this->product->vendor->name)
                    ->action('View Products', url('/admin/products'))
                    ->line('Please review and approve or reject this product.');
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'vendor_name' => $this->product->vendor->name,
            'message' => 'New product "' . $this->product->name . '" pending approval from ' . $this->product->vendor->name,
            'action_url' => route('admin.products.index')
        ];
    }
}