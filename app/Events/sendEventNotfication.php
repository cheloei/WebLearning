<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class sendEventNotfication
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $user;
    public $text ;
    public $title;
    public $system;
    /**
     * Create a new event instance.
     */
    public function __construct($title, $text, $user, $system)
    {
        
        $this->user = $user;
        $this->text = $text;
        $this->title = $title;
        $this->system = $system;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
