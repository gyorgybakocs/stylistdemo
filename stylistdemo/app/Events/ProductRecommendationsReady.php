<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProductRecommendationsReady implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $messageId;
    public array $extractedItems;
    public array $products;
    public string $type = 'product_recommendations';
    private string $identifier;

    /**
     * @param string $messageId
     * @param array $extractedItems
     * @param array $products
     * @param string|int $identifier
     */
    public function __construct(
        string $messageId,
        array $extractedItems,
        array $products,
        string|int $identifier
    ) {
        $this->messageId = $messageId;
        $this->extractedItems = $extractedItems;
        $this->products = $products;
        $this->identifier = (string) $identifier;

        Log::debug("[ProductRecommendationsReady] Event created", [
            'message_id' => $this->messageId,
            'identifier' => $this->identifier,
            'extracted_items_count' => count($this->extractedItems),
            'products_count' => count($this->products),
        ]);
    }

    /**
     * @return array|Channel[]|PrivateChannel[]|string[]
     */
    public function broadcastOn(): array
    {
        if (empty($this->identifier)) {
            Log::error("[ProductRecommendationsReady] Cannot broadcast event: Identifier is empty.", [
                'message_id' => $this->messageId,
            ]);
            return [];
        }
        $channelName = 'chat.' . $this->identifier;
        Log::debug("[ProductRecommendationsReady] Broadcasting on private channel", ['channel' => $channelName]);
        return [
            new PrivateChannel($channelName)
        ];
    }

    /**
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'product.recommendations';
    }

    /**
     * @return array
     */
    public function broadcastWith(): array
    {
        return [
            'messageId' => $this->messageId,
            'extractedItems' => $this->extractedItems,
            'products' => $this->products,
            'type' => $this->type,
        ];
    }
}
