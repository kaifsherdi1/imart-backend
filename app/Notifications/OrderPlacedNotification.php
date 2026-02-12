<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderPlacedNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $order;

  public function __construct(Order $order)
  {
    $this->order = $order;
  }

  public function via($notifiable): array
  {
    return ['database', 'mail'];
  }

  public function toMail($notifiable): MailMessage
  {
    return (new MailMessage)
      ->subject('Order Placed Successfully - iMart')
      ->greeting('Hello ' . $notifiable->name . '!')
      ->line('Your order #' . $this->order->order_number . ' has been placed successfully.')
      ->line('Order Total: ' . $this->order->grand_total)
      ->action('View Order', url('/orders/' . $this->order->id))
      ->line('Thank you for shopping with us!');
  }

  public function toArray($notifiable): array
  {
    return [
      'order_id' => $this->order->id,
      'order_number' => $this->order->order_number,
      'amount' => $this->order->grand_total,
      'message' => 'Your order #' . $this->order->order_number . ' has been placed.'
    ];
  }
}
