<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class UserRegistered extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    // Channels to send the notification
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    // Mail channel
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Welcome to Our Platform')
            ->greeting('Hello ' . $this->user->name)
            ->line('Thank you for registering!')
            // ->action('Visit Website', url('/'))
            ->line('We hope you enjoy your experience.');
    }

    // Database channel
    public function toDatabase($notifiable)
    {
        return [
            'user_id' => $this->user->id,
            'message' => 'User ' . $this->user->name . ' has registered successfully.',
        ];
    }
}
