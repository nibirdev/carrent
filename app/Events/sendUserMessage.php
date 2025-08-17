<?php

namespace App\Events;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendUserMessage implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Chat $message)
    {
        $this->message = $message;
    }

    /**
     * The channel the event should broadcast on.
     */
    public function broadcastOn()
    {
        return new Channel('admin-messages');
    }

    /**
     * The data to broadcast with the event.
     */
    public function broadcastWith()
    {
        $user = User::find($this->message->sender_id);

        return [
            'message' => $this->message->message,
            'receiver_id' => $this->message->receiver_id,
            'sender_id' => $this->message->sender_id,
            'user' => [
                'id' => $user?->id,
                'name' => $user?->name ?? 'Unknown User',
                'image' => asset('storage/' . ($user?->picture ?? 'default-avatar.png')),
            ],
            'created_at' => $this->message->created_at,
        ];
    }

    /**
     * Custom event name.
     */
    public function broadcastAs()
    {
        return 'user-message';
    }
}
