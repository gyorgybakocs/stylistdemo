<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ChatMessageStreamEnd implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $messageId;
    public string $status = 'completed';
    public string $type = 'end';
    private string $identifier;

    /**
     * Create a new event instance.
     *
     * @param string $messageId
     * @param string|int $identifier
     */
    public function __construct(string $messageId, string|int $identifier)
    {
        $this->messageId = $messageId;
        $this->identifier = (string) $identifier;

        Log::debug("[ChatMessageStreamEnd] Event created", [
            'message_id' => $this->messageId,
            'status' => $this->status,
            'identifier' => $this->identifier,
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        if (empty($this->identifier)) {
            Log::error("[ChatMessageStreamEnd] Cannot broadcast event: Identifier is empty.", [
                'message_id' => $this->messageId,
            ]);
            return [];
        }
        $channelName = 'chat.' . $this->identifier;
        Log::debug("[ChatMessageStreamEnd] Broadcasting on private channel", ['channel' => $channelName]);
        return [
            new PrivateChannel($channelName)
        ];
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'message.stream.end';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'messageId' => $this->messageId,
            'status' => $this->status,
            'type' => $this->type,
        ];
    }
}
