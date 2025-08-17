<?php

namespace App\Events;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendAdminMessage implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     *
     * @param Chat $message
     */
    public function __construct(Chat $message)
    {
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel
     */
    public function broadcastOn()
    {
        return new Channel('admin-messages');
    }

    /**
     * Prepare the data to be broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        $admin = User::find($this->message->sender_id);

        return [
            'message' => $this->message->message,
            'receiver_id' => $this->message->receiver_id,
            'sender_id' => $this->message->sender_id,
            'admin' => [
                'id' => $admin?->id,
                'name' => $admin?->name ?? 'Unknown Admin',
                'image' => asset('storage/' . ($admin?->picture ?? 'default-avatar.png')),
            ],
            'created_at' => $this->message->created_at,
        ];
    }

    /**
     * Name the event
     */
    public function broadcastAs()
    {
        return 'admin-message';
    }
}
