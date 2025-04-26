<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ChatMessageChunkReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $messageId;
    public string $chunk;
    public string $type = 'chunk';
    private string $identifier;

    /**
     * Create a new event instance.
     *
     * @param string $messageId
     * @param string $chunk
     * @param string|int $identifier
     */
    public function __construct(string $messageId, string $chunk, string|int $identifier)
    {
        $this->messageId = $messageId;
        $this->chunk = $chunk;
        $this->identifier = (string) $identifier;

        Log::debug("[ChatMessageChunkReceived] Event created", [
            'message_id' => $this->messageId,
            'chunk_length' => strlen($this->chunk),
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
            Log::error("[ChatMessageChunkReceived] Cannot broadcast event: Identifier is empty.", [
                'message_id' => $this->messageId,
            ]);
            return [];
        }
        $channelName = 'chat.' . $this->identifier;
        Log::debug("[ChatMessageChunkReceived] Broadcasting on private channel", ['channel' => $channelName]);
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
        return 'message.chunk.received';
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
            'chunk' => $this->chunk,
            'type' => $this->type,
        ];
    }
}
