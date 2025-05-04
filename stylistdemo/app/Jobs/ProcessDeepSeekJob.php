<?php

namespace App\Jobs;

use App\Events\ChatMessageChunkReceived;
use App\Events\ChatMessageInfo;
use App\Events\ChatMessageStreamEnd;
use App\Events\ChatMessageStreamError;
use App\Events\ChatMessageUpdated;
use App\Events\ProductRecommendationsReady;
use App\Models\ChatResponse;
use App\Models\User;
use App\Services\ClothingExtractorService;
use App\Services\DeepSeekChatService;
use App\Services\ProductFinderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Throwable;
use Exception;

class ProcessDeepSeekJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 180;
    public array $backoff = [10, 30];
    private null|User $user;
    private const PRODUCT_LIMIT_PER_ITEM = 2;
    public function __construct(
        public string $messageId,
        public string $question,
        public bool $isStreamingEnabled,
        public string $personaKey,
        public ?int $userId,
        public ?string $guestToken,
        public string $channelIdentifier,
        public ?string $gender = null
    ) {
        $this->user = $this->userId ? User::find($this->userId) : null;
        if (empty($this->channelIdentifier)) {
            Log::critical("[ProcessDeepSeekJob] Job created without a valid identifier passed from Controller.", [
                'message_id' => $this->messageId,
                'userId' => $this->userId,
                'guestToken' => $this->guestToken
            ]);
            throw new \InvalidArgumentException("Job requires a non-empty identifier for broadcasting.");
        }
        Log::debug("[ProcessDeepSeekJob] Constructor identifier check passed.", ['identifier' => $this->channelIdentifier]);
    }

    /**
     * @param DeepSeekChatService $deepSeekService
     * @param ProductFinderService $productFinder
     * @return void
     * @throws Throwable
     */
    public function handle(DeepSeekChatService $deepSeekService, ProductFinderService $productFinder): void
    {
        Log::info("[ProcessDeepSeekJob] Starting job", [
            'message_id' => $this->messageId,
            'streaming' => $this->isStreamingEnabled,
            'personaKey' => $this->personaKey,
            'identifier' => $this->channelIdentifier
        ]);

        $chatResponse = $this->findAndValidateChatResponse();
        if (!$chatResponse) {
            return;
        }

        try {
            $personaName = Config::get("personas.{$this->personaKey}.name", 'Assistant');
            Log::info("[ProcessDeepSeekJob] Broadcasting message info event.", ['message_id' => $this->messageId, 'personaName' => $personaName]);
            broadcast(new ChatMessageInfo($this->messageId, $personaName, $this->channelIdentifier))->toOthers();
        } catch (Throwable $broadcastError) {
            Log::error("[ProcessDeepSeekJob] Failed to broadcast message info event.", [
                'message_id' => $this->messageId,
                'error' => $broadcastError->getMessage()
            ]);
        }

        if (!$this->updateStatus($chatResponse, 'in_progress')) {
            return;
        }

        $finalAiResponse = null;

        try {
            $broadcastUpdate = false;

            if ($this->isStreamingEnabled) {
                Log::debug("[ProcessDeepSeekJob] Executing STREAMING logic", ['message_id' => $this->messageId]);
                $finalAiResponse = $this->processStreamingResponse($deepSeekService);
            } else {
                Log::debug("[ProcessDeepSeekJob] Executing NON-STREAMING logic", ['message_id' => $this->messageId]);
                $finalAiResponse = $this->processNonStreamingResponse($deepSeekService);
                $broadcastUpdate = true;
            }

            if ($finalAiResponse === null || trim($finalAiResponse) === '') {
                throw new Exception("No valid AI response content received from service.");
            }

            $this->finalizeProcessing($chatResponse, $finalAiResponse, $broadcastUpdate, $productFinder);

        } catch (Throwable $exception) {
            Log::error("[ProcessDeepSeekJob] Exception caught in handle", [
                'message_id' => $this->messageId,
                'error' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString()
            ]);

            Log::info("[ProcessDeepSeekJob] Broadcasting stream error event.", ['message_id' => $this->messageId]);
            broadcast(new ChatMessageStreamError($this->messageId, $exception->getMessage(), $this->channelIdentifier))->toOthers();

            $this->handleProcessingError($chatResponse, $exception);

            throw $exception;
        }
    }

    /**
     * @param Throwable $exception
     * @return void
     */
    public function failed(Throwable $exception): void
    {
        Log::critical("[ProcessDeepSeekJob] JOB PERMANENTLY FAILED after all retries.", [
            'message_id' => $this->messageId,
            'exception_message' => $exception->getMessage(),
        ]);

        $chatResponse = ChatResponse::where('message_id', $this->messageId)->first();
        if ($chatResponse) {
            $errorMessage = 'Processing failed permanently after multiple retries: ' . $exception->getMessage();
            if (!in_array($chatResponse->status, ['completed', 'error'])) {
                $updateData = [
                    'status' => 'error',
                    'error_message' => $errorMessage,
                    'persona' => $chatResponse->persona ?? $this->personaKey,
                ];
                $chatResponse->update($updateData);
                Log::info("[ProcessDeepSeekJob] Status updated to error after permanent failure.", ['message_id' => $this->messageId]);
            }
        } else {
            Log::error("[ProcessDeepSeekJob][failed] ChatResponse not found during permanent failure handling.", ['message_id' => $this->messageId]);
        }
    }

    /**
     * @return ChatResponse|null
     */
    private function findAndValidateChatResponse(): ?ChatResponse
    {
        $chatResponse = ChatResponse::where('message_id', $this->messageId)->first();

        if (!$chatResponse) {
            Log::error("[ProcessDeepSeekJob] ChatResponse not found.", ['message_id' => $this->messageId]);
            $this->fail(new Exception("ChatResponse record not found for message_id: " . $this->messageId));
            return null;
        }

        if (($this->userId && $chatResponse->user_id !== $this->userId) ||
            (!$this->userId && $this->guestToken && $chatResponse->guest_token !== $this->guestToken)) {
            Log::error("[ProcessDeepSeekJob] Owner mismatch.", [
                'message_id' => $this->messageId,
                'job_user_id' => $this->userId, 'record_user_id' => $chatResponse->user_id,
                'job_guest_token' => $this->guestToken, 'record_guest_token' => $chatResponse->guest_token,
                'job_identifier' => $this->channelIdentifier,
            ]);
            $chatResponse->update(['status' => 'error', 'error_message' => 'Job owner mismatch.']);
            $this->fail(new Exception("Job owner mismatch for message_id: " . $this->messageId));
            return null;
        }

        if (in_array($chatResponse->status, ['completed', 'error'])) {
            Log::warning("[ProcessDeepSeekJob] Job skipped, already processed.", [
                'message_id' => $this->messageId,
                'status' => $chatResponse->status
            ]);
            return null;
        }

        if (empty($chatResponse->persona)) {
            $chatResponse->persona = $this->personaKey;
            $chatResponse->save();
            Log::info("[ProcessDeepSeekJob] Persona set in database.", ['message_id' => $this->messageId, 'persona' => $this->personaKey]);
        }

        return $chatResponse;
    }

    /**
     * @param ChatResponse $chatResponse
     * @param string $status
     * @return bool
     * @throws Throwable
     */
    private function updateStatus(ChatResponse $chatResponse, string $status): bool
    {
        try {
            if ($chatResponse->status !== $status) {
                $chatResponse->update(['status' => $status]);
                Log::info("[ProcessDeepSeekJob] Status updated to {$status}", ['message_id' => $this->messageId]);
            }
            return true;
        } catch (Throwable $e) {
            Log::error("[ProcessDeepSeekJob] Failed to update status to {$status}", ['message_id' => $this->messageId, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * @param ChatResponse $chatResponse
     * @param string $finalAiResponse
     * @param bool $broadcastUpdate
     * @param ProductFinderService|null $productFinder
     * @return void
     * @throws Throwable
     */
    private function finalizeProcessing(ChatResponse $chatResponse, string $finalAiResponse, bool $broadcastUpdate = false, ?ProductFinderService $productFinder = null): void
    {
        try {
            $updateData = [
                'response' => trim($finalAiResponse),
                'status' => 'completed',
                'error_message' => null
            ];
            $metadata = $chatResponse->metadata ?? [];

            if ($productFinder !== null) {
                $clothingExtractor = app(ClothingExtractorService::class);
                $extractedClothingItems = $clothingExtractor->extractClothingItems($finalAiResponse);

                Log::info("[ProcessDeepSeekJob] Clothing items extracted", [
                    'message_id' => $this->messageId,
                    'items_count' => count($extractedClothingItems)
                ]);

                $metadata['extracted_clothing_items'] = $extractedClothingItems;

                if (!empty($extractedClothingItems)) {
                    $products = $productFinder->findProductsByExtractedItems(
                        $extractedClothingItems,
                        $this->gender,
                        self::PRODUCT_LIMIT_PER_ITEM
                    );

                    $metadata['products'] = $products;

                    Log::info("[ProcessDeepSeekJob] Relevant products found", [
                        'message_id' => $this->messageId,
                        'products_found_by_item' => array_map('count', $products)
                    ]);

                    broadcast(new ProductRecommendationsReady(
                        $this->messageId,
                        $extractedClothingItems,
                        $products,
                        $this->channelIdentifier
                    ))->toOthers();

                    Log::info("[ProcessDeepSeekJob] Relevant product recommendations event broadcasted", [
                        'message_id' => $this->messageId,
                        'channel' => $this->channelIdentifier,
                        'extracted_item_count' => count($extractedClothingItems),
                        'product_count_total' => collect($products)->sum(fn($p) => count($p))
                    ]);
                } else {
                    Log::info("[ProcessDeepSeekJob] No clothing items extracted, skipping product search.", ['message_id' => $this->messageId]);
                    $metadata['products'] = [];
                }
            } else {
                Log::warning("[ProcessDeepSeekJob] ProductFinderService not available, skipping product search.", ['message_id' => $this->messageId]);
            }

            $updateData['metadata'] = $metadata;

            if ($chatResponse->status === 'in_progress') {
                $chatResponse->update($updateData);
                Log::info("[ProcessDeepSeekJob] Successfully completed, database updated.", ['message_id' => $this->messageId]);
            } else {
                Log::warning("[ProcessDeepSeekJob] Finalize called but status was already {$chatResponse->status}. DB record response/metadata might not reflect the latest AI response/products if job was re-run.", ['message_id' => $this->messageId]);
            }


            if ($broadcastUpdate) {
                Log::info("[ProcessDeepSeekJob] Broadcasting final ChatMessageUpdated event for non-streaming.", ['message_id' => $this->messageId]);
                broadcast(new ChatMessageUpdated($chatResponse->fresh()))->toOthers();
                Log::warning("[ProcessDeepSeekJob] Broadcasting ChatMessageUpdated for non-stream - ensure this event is necessary and payload is efficient.", ['message_id' => $this->messageId]);
            }

        } catch (Throwable $e) {
            Log::error("[ProcessDeepSeekJob] Error during final processing (DB update/Product Search/Broadcast).", [
                'message_id' => $this->messageId, 'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * @param ChatResponse $chatResponse
     * @param Throwable $exception
     * @return void
     */
    private function handleProcessingError(ChatResponse $chatResponse, Throwable $exception): void
    {
        try {
            $chatResponse->refresh();
            if (!in_array($chatResponse->status, ['completed', 'error'])) {
                $chatResponse->update([
                    'status' => 'error',
                    'error_message' => $exception->getMessage(),
                ]);
                Log::info("[ProcessDeepSeekJob] Status updated to error in database due to processing exception.", ['message_id' => $this->messageId]);
            } else {
                Log::warning("[ProcessDeepSeekJob] Processing error occurred but status was already {$chatResponse->status}. DB not updated again.", ['message_id' => $this->messageId]);
            }
        } catch (Throwable $updateException) {
            Log::error("[ProcessDeepSeekJob] Could not update ChatResponse status during error handling.", [
                'message_id' => $this->messageId,
                'original_error' => $exception->getMessage(),
                'update_error' => $updateException->getMessage()
            ]);
        }
    }

    /**
     * @param DeepSeekChatService $deepSeekService
     * @return string|null
     * @throws Exception
     */
    private function processStreamingResponse(DeepSeekChatService $deepSeekService): ?string
    {
        Log::debug("[ProcessDeepSeekJob] Calling STREAMING service method", ['message_id' => $this->messageId]);
        $stream = null;
        try {
            $stream = $deepSeekService->getChatCompletionStreamAsync(
                $this->question, [], $this->personaKey, $this->user
            );
        } catch (Throwable $e) {
            throw new Exception('Streaming failed: Service initiation error. ' . $e->getMessage(), 0, $e);
        }

        if ($stream === null || !is_iterable($stream)) {
            throw new Exception('Streaming failed: Service did not return an iterable stream.');
        }

        $fullResponse = '';
        $streamHadContent = false;
        try {
            foreach ($stream as $chunk) {
                $chunkData = json_decode($chunk, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::warning("[ProcessDeepSeekJob] Invalid JSON chunk received, skipping.", ['message_id' => $this->messageId, 'raw_chunk' => $chunk]);
                    continue;
                }

                $contentDelta = data_get($chunkData, 'choices.0.delta.content');
                if ($contentDelta === null && $fullResponse === '') {
                    $contentDelta = data_get($chunkData, 'choices.0.message.content');
                }


                if ($contentDelta !== null && $contentDelta !== '') {
                    $fullResponse .= $contentDelta;
                    $streamHadContent = true;
                    broadcast(new ChatMessageChunkReceived($this->messageId, $contentDelta, $this->channelIdentifier))->toOthers();
                }
            }
        } catch (Throwable $e) {
            Log::error("[ProcessDeepSeekJob] Error during stream iteration.", ['message_id' => $this->messageId, 'error' => $e->getMessage(), 'partial_response' => $fullResponse]);
            throw new Exception('Streaming failed: Error during stream processing. ' . $e->getMessage(), 0, $e);
        }

        Log::info("[ProcessDeepSeekJob] Stream iteration finished.", ['message_id' => $this->messageId, 'received_content' => $streamHadContent]);

        if (!$streamHadContent && trim($fullResponse) === '') {
            throw new Exception("Streaming finished successfully, but no content was received from the AI.");
        }

        Log::info("[ProcessDeepSeekJob] Broadcasting stream end event.", ['message_id' => $this->messageId]);
        broadcast(new ChatMessageStreamEnd($this->messageId, $this->channelIdentifier))->toOthers();

        return $fullResponse;
    }

    /**
     * @param DeepSeekChatService $deepSeekService
     * @return string|null
     * @throws Exception
     */
    private function processNonStreamingResponse(DeepSeekChatService $deepSeekService): ?string
    {
        Log::debug("[ProcessDeepSeekJob] Calling NON-STREAMING service method", ['message_id' => $this->messageId]);
        $responseArray = null;
        try {
            $responseArray = $deepSeekService->getChatCompletionAsync(
                $this->question, [], $this->personaKey, $this->user
            );
        } catch (Throwable $e) {
            throw new Exception('Non-streaming request failed: Service communication error. ' . $e->getMessage(), 0, $e);
        }

        if (isset($responseArray['error'])) {
            Log::error("[ProcessDeepSeekJob] Non-streaming service returned an error.", ['message_id' => $this->messageId, 'service_error' => $responseArray['error']]);
            throw new Exception("Service returned error: " . (is_string($responseArray['error']) ? $responseArray['error'] : json_encode($responseArray['error'])));
        }

        $reply = data_get($responseArray, 'reply');

        if ($reply === null || trim($reply) === '') {
            Log::error("[ProcessDeepSeekJob] Non-streaming service returned empty or invalid response content.", ['message_id' => $this->messageId, 'response' => $responseArray]);
            throw new Exception("Non-streaming service returned empty or invalid response content.");
        }

        Log::info("[ProcessDeepSeekJob] Non-streaming response received successfully.", ['message_id' => $this->messageId]);

        return $reply;
    }
}
