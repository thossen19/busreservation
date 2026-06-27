<?php
namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(private Payment $payment) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Payment Received - ' . $this->payment->booking->booking_number)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your payment has been received successfully.')
            ->line('Amount: BDT ' . number_format($this->payment->amount, 2))
            ->line('Method: ' . strtoupper($this->payment->payment_method))
            ->line('Transaction ID: ' . ($this->payment->gateway_transaction_id ?? 'N/A'))
            ->line('Booking Number: ' . $this->payment->booking->booking_number)
            ->action('View Details', url('/api/v1/bookings/' . $this->payment->booking_id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'payment_id' => $this->payment->id,
            'booking_number' => $this->payment->booking->booking_number,
            'amount' => $this->payment->amount,
            'message' => 'Payment received: BDT ' . number_format($this->payment->amount, 2),
            'type' => 'payment_received',
        ];
    }
}
