<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NewFollowNotification extends Notification
{
    use Queueable;

    protected $fromUserId;

    public function __construct($fromUserId)
    {
        $this->fromUserId = $fromUserId;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'follow',
            'from_user_id' => $this->fromUserId,
            'message' => 'You have a new follower',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
