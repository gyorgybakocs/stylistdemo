<?php

namespace App\Events;

use App\Models\ChatResponse;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ChatMessageUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $messageId;
    public string $status;
    public ?string $response;
    public ?string $errorMessage;
    public ?string $personaKey;

    protected ChatResponse $chatResponse;

    /**
     * @param ChatResponse $chatResponse
     */
    public function __construct(ChatResponse $chatResponse)
    {
        $this->chatResponse = $chatResponse;

        $this->messageId = (string) $chatResponse->message_id;
        $this->status = $chatResponse->status;
        $this->personaKey = $chatResponse->persona;

        $this->response = ($chatResponse->status === 'completed') ? $chatResponse->response : null;
        $this->errorMessage = ($chatResponse->status === 'error') ? ($chatResponse->error_message ?? 'An unknown error occurred.') : null;

        Log::debug("[ChatMessageUpdated] Event created for broadcast", [
            'message_id' => $this->messageId,
            'status' => $this->status,
            'has_response' => !is_null($this->response),
            'has_error' => !is_null($this->errorMessage),
            'persona' => $this->personaKey,
        ]);
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $identifier = $this->chatResponse->user_id ?? $this->chatResponse->guest_token;

        if (!$identifier) {
            Log::error("[ChatMessageUpdated] Cannot broadcast event: No user_id or guest_token found on ChatResponse.", [
                'message_id' => $this->messageId,
                'chat_response_id' => $this->chatResponse->id ?? 'N/A'
            ]);
            return [];
        }

        $channelName = 'chat.' . $identifier;
        Log::debug("[ChatMessageUpdated] Broadcasting on private channel", ['channel' => $channelName]);
        return [
            new PrivateChannel($channelName)
        ];
    }

    /**
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'message.updated';
    }
}
