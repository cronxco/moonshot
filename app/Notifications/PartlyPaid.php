<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PartlyPaid extends Notification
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
                    ->subject("💷 Payment Received")
                    ->greeting('Hi 👋')
                    ->line("We've recieved your payment – you've now paid £". number_format($notifiable->amountPaid, 2).'.')
                    ->line("The remaining amount to pay is £". number_format($notifiable->amountRemaining, 2).'. If you need a reminder of the payment details, click on the link below.')
                    ->action('Manage Gifts', 'https://danandwill.com/gifts')
                    ->line("We really appreciate your generosity - give either of us a shout if you encounter any issues.");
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
