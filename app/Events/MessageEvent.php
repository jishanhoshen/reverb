<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $fromMobile;
    public $toMobile;
    public $timestamp;

    /**
     * Create a new event instance.
     */
    public function __construct($message, $fromMobile, $toMobile = null)
    {
        $this->message = $message;
        $this->fromMobile = $fromMobile;
        $this->toMobile = $toMobile;
        $this->timestamp = now()->toISOString();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        \Log::info(__LINE__.'Broadcasting message to channels:', [
            'toMobile' => $this->toMobile,
            'fromMobile' => $this->fromMobile
        ]);
        
        // If toMobile is specified, broadcast to both channels
        if ($this->toMobile) {
            return [
                new Channel('chat.' . $this->toMobile),
                new Channel('chat.' . $this->fromMobile)
            ];
        }
        
        // Otherwise broadcast to a general channel
        return [
            new Channel('chat.' . $this->fromMobile)
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
       \Log::info(__LINE__.'Broadcasting message to channels:', [
            'toMobile' => $this->toMobile,
            'fromMobile' => $this->fromMobile
        ]);
        return [
            'message' => $this->message,
            'from_mobile' => $this->fromMobile,
            'to_mobile' => $this->toMobile,
            'timestamp' => $this->timestamp,
            'type' => 'message'
        ];
    }
}
