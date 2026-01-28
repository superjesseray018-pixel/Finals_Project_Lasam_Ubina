<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NewLikeNotification extends Notification
{
    use Queueable;

    protected $post;
    protected $fromUserId;

    public function __construct($post, $fromUserId)
    {
        $this->post = $post;
        $this->fromUserId = $fromUserId;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'like',
            'post_id' => $this->post->id,
            'from_user_id' => $this->fromUserId,
            'message' => 'Your post was liked',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
