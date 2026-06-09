<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewUser extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($name)
    {
        $this->name = $name;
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

        $a = new \DateTime('now');
        $b = new \DateTime('2019-06-22');

        $diff = $a->diff($b);

        $days = $diff->days+1;

        $url = "https://danandwill.com/login/";
        return (new MailMessage)
                    ->subject("👋 You're all registered")
                    ->greeting('Hello '. $notifiable->name.',')
                    ->line('Thank you for creating your account.')
                    ->line('You should have been automatically logged in, but if not, click on the big blue button below!')
                    ->action('Log In', $url)
                    ->line('You can now RSVP, manage contact details / dietary requirements and find out more about our wedding.')
                    ->line('We look forward to sharing more information with you as we count down the '.$days.' days left to go.');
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
