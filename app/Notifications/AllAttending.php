<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AllAttending extends Notification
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
        $a = new \DateTime('now');
        $b = new \DateTime('2019-06-22');

        $diff = $a->diff($b);

        $days = $diff->days+1;

        $url = "https://danandwill.com/rsvp/";
        return (new MailMessage)
                    ->subject("🙌 Thank you for confirming")
                    ->greeting('Hi '. $notifiable->name.',')
                    ->line('Thank you confirming that you can make our wedding - we look forward to seeing you there!')
                    ->line('If you have a moment, please could you check that we have the right email addresses for everyone on the invitiation - you can see them at the bottom of the RSVP page.')
                    ->action('RSVP Page', $url)
                    ->line('We want to be able to get in touch with everyone both before and after the wedding so we can share important updates (and later, photos).')
                    ->line('You can also use the same page to let us know if anyone on your invitation is vegetarian or has other dietary requirements.')
                    ->line('Hope you are as excited as we are — not long now!');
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
