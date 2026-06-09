<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PersonEdited extends Notification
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

        if ($notifiable->vegetarian == 0) {
            $veggie = "You're not vegetarian.";
        } else {
            $veggie = "You're down as being vegetarian.";
        }

        if ($notifiable->dietary_requirements) {
            $dietary = "Your dietary requirements are: ". $notifiable->dietary_requirements." - we and our caterers will do our best to accommodate.";
        } else {
            $dietary = "You have no dietary requirements.";
        }

        return (new MailMessage)
                    ->subject("🎉 Details Updated")
                    ->greeting('Hi '. $notifiable->first_name.',')
                    ->line("Just to confirm, we now have the following details recorded for you:")
                    ->line("Your email address is listed as ". $notifiable->email." (that's this one!)")
                    ->line($veggie)
                    ->line($dietary)
                    ->line("Hopefully those are all correct - if not, please update them!");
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
