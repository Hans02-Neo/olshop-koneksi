<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    protected $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = "Status pesanan {$this->order->order_number} Anda telah berubah menjadi " . ucfirst($this->order->status) . ".";
        
        if ($this->order->status === 'shipped' && $this->order->shipment && $this->order->shipment->tracking_number) {
            $message .= " Nomor Resi: " . $this->order->shipment->tracking_number;
        }

        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'status' => $this->order->status,
            'message' => $message,
            'url' => route('orders.show', $this->order->id),
        ];
    }
}
