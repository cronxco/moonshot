<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewGift extends Notification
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

        $url = "https://danandwill.com/gifts/";
        return (new MailMessage)
                    ->subject("🎁 Thank you!")
                    ->greeting('Hi '. $notifiable->name.',')
                    ->line("Thank you very much for your gift, we're excited that you'll be part of our honeymoon.")
                    ->line('If you change your mind, you can update your gift message before the wedding using the link below.')
                    ->action('Manage Gift', $url)
                    ->line('You can also find payment details through that link if you need them.');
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
