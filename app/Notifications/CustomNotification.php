<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Notifiable;
class CustomNotification extends Notification
{
    use Queueable;
    use Notifiable; // Include the Notifiable trait

    protected $customEmail;

    protected $data = [];

    protected $subject;

    // Add an id property, even if it's not used directly
    public $id;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($customEmail, $subject,  $data = array())
    {
        //
        $this->customEmail = $customEmail;
        $this->subject = $subject;
        $this->data = $data;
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
            ->subject($this->subject)
            ->view('emails.custom_notification', $this->data);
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
