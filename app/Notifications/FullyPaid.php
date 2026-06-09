<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class FullyPaid extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {

        return (new MailMessage)
                    ->subject("🎉 Fully Paid")
                    ->greeting('Hi '. $notifiable->name.',')
                    ->line("We've recieved your payment & your gift is now fully paid for.")
                    ->line("If you change your mind, you can update your gift message before the wedding using the link below.")
                    ->action('Manage Gifts', 'https://danandwill.com/gifts')
                    ->line("Otherwise, thank you again so much for your generosity, we're working hard to get things ready for the 22nd June and cannot wait to share our day with you!");
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
