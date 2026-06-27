<?php
namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(private Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Confirmed - ' . $this->booking->booking_number)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your booking has been confirmed.')
            ->line('Booking Number: ' . $this->booking->booking_number)
            ->line('Trip: ' . $this->booking->trip->route->sourceCity->name . ' → ' . $this->booking->trip->route->destinationCity->name)
            ->line('Date: ' . $this->booking->trip->date->format('d M Y'))
            ->line('Departure: ' . $this->booking->trip->departure_time)
            ->line('Total Fare: BDT ' . number_format($this->booking->net_amount, 2))
            ->action('View Booking', url('/api/v1/bookings/' . $this->booking->id))
            ->line('Thank you for choosing our service!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'booking_number' => $this->booking->booking_number,
            'message' => 'Booking confirmed: ' . $this->booking->booking_number,
            'type' => 'booking_confirmed',
        ];
    }
}
