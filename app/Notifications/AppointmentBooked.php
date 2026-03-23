<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentBooked extends Notification
{
    use Queueable;

    protected $appointment;

    /**
     * Create a new notification instance.
     */
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Appointment Confirmation - Josephine Healthcare')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Your appointment has been successfully booked.')
            ->line('Doctor: '.$this->appointment->doctor->user->name)
            ->line('Date: '.\Carbon\Carbon::parse($this->appointment->date)->format('F d, Y'))
            ->line('Time: '.\Carbon\Carbon::parse($this->appointment->time)->format('h:i A'))
            ->action('View Appointment', route('bookings.index'))
            ->line('Thank you for choosing Josephine Healthcare.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
