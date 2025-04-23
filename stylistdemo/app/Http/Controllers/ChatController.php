<?php

namespace App\Http\Controllers;

use App\Services\DeepSeekChatService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
// use App\Models\User;

class ChatController extends Controller
{
    protected DeepSeekChatService $chatService;
    /**
     * @var mixed
     */
    private $chatPersonaName;

    /**
     * Inject the service via the constructor.
     * @param DeepSeekChatService $chatService
     */
    public function __construct(DeepSeekChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    /**
     * Public entry point called by the route.
     * Handles request validation and dispatches to the appropriate handler based on config.
     *
     * @param Request $request
     * @return StreamedResponse|JsonResponse
     */
    public function handleRequest(Request $request): StreamedResponse|JsonResponse
    {
        $currentUser = Auth::user();
        $this->chatPersonaName = config('personas.guest.name', 'Style Assistant');
        if ($currentUser) {
            $this->chatPersonaName = Session::get('chat_persona_name', 'General Assistant');
        }
        $userMessage = $request->isMethod('get') ? $request->query('message') : $request->input('message');
        $validatedData = validator(['message' => $userMessage], [
            'message' => 'required|string|max:4096',
        ])->validate();
        $userMessage = $validatedData['message'];

        $history = Session::get('chat_history', []);

        // --- Decide based on configuration ---
        $isStreamingEnabled = config('deepseek.streaming_enabled', false);

        if ($isStreamingEnabled) {
            \Log::debug('Dispatching to STREAMING handler');
            return $this->executeStreamingRequest($userMessage, $history);
        } else {
            \Log::debug('Dispatching to NON-STREAMING handler');
            return $this->executeNonStreamingRequest($userMessage, $history);
        }
    }

    /**
     * Handles the request when streaming is ENABLED.
     * Initiates the stream and returns a StreamedResponse.
     *
     * @param string $userMessage
     * @param array $history
     * @return StreamedResponse|JsonResponse Returns JsonResponse only on stream initiation error.
     */
    private function executeStreamingRequest(string $userMessage, array $history): StreamedResponse|JsonResponse
    {
        try {
            $stream = $this->chatService->getChatCompletionStream($userMessage, $history);

            if ($stream === null || !is_iterable($stream)) {
                \Log::error('Failed to initiate AI stream or received non-iterable.', [
                    'return_value' => $stream === null ? 'null' : gettype($stream)
                ]);
                return response()->json(['error' => 'Failed to initiate AI stream.'], 500);
            }

            $chatPersonaName = $this->chatPersonaName;
            // Create and return a StreamedResponse
            $response = new StreamedResponse(function() use ($stream, $userMessage, $chatPersonaName) {
                if (ob_get_level() == 0) ob_start();
                $aiResponseBuffer = '';

                try {
                    // --- SEND PERSONA NAME ---
                    Log::debug('Sending persona event with name: ' . $chatPersonaName);
                    echo "event: persona\n";
                    echo "data: " . json_encode(['name' => $chatPersonaName]) . "\n\n";
                    ob_flush();
                    flush();
                    // --- END SEND PERSONA NAME ---

                    // --- Stream the actual AI response chunks ---
                    foreach ($stream as $chunk) {
                        echo "data: " . $chunk . "\n\n";

                        $chunkData = json_decode($chunk, true);
                        $contentDelta = data_get($chunkData, 'choices.0.delta.content');
                        if ($contentDelta === null && $aiResponseBuffer === '') {
                            $contentDelta = data_get($chunkData, 'choices.0.message.content');
                        }
                        if ($contentDelta !== null) {
                            $aiResponseBuffer .= $contentDelta;
                        }

                        ob_flush();
                        flush();
                    }

                    $this->updateHistory($userMessage, $aiResponseBuffer);

                } catch (Exception $e) {
                    \Log::error('Error during stream processing callback: ' . $e->getMessage(), ['exception_trace' => $e->getTraceAsString()]);
                    try { echo "event: error\ndata: {\"message\": \"An error occurred during streaming.\"}\n\n"; ob_flush(); flush(); } catch (Exception $ex) {}
                } finally {
                    if (ob_get_level() > 0) ob_end_flush();
                }
            });

            $response->headers->set('Content-Type', 'text/event-stream');
            $response->headers->set('Cache-Control', 'no-cache');
            $response->headers->set('Connection', 'keep-alive');
            $response->headers->set('X-Accel-Buffering', 'no');

            return $response;

        } catch (Exception $e) {
            \Log::error('Error initiating DeepSeek stream: ' . $e->getMessage(), ['exception_trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Failed to initiate AI stream due to server error.'], 500);
        }
    }

    /**
     * Handles the request when streaming is DISABLED.
     * Gets the full response and returns a JsonResponse.
     *
     * @param string $userMessage
     * @param array $history
     * @return JsonResponse
     */
    private function executeNonStreamingRequest(string $userMessage, array $history): JsonResponse
    {
        try {
            $aiResponse = $this->chatService->getChatCompletion($userMessage, $history);
            $this->updateHistory($userMessage, data_get($aiResponse, 'reply'));
            $aiResponse['personaName'] = $this->chatPersonaName;

            return response()->json($aiResponse);

        } catch (Exception $e) {
            \Log::error('Error getting DeepSeek completion: ' . $e->getMessage(), ['exception_trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Failed to get AI response due to server error.'], 500);
        }
    }


    /**
     * Helper method to update chat history in the session.
     * Fetches current history from session right before updating.
     *
     * @param string $userMessage The user's message for this turn.
     * @param string|null $aiReply The AI's reply content (or null/empty if none/error).
     * @return void
     */
    protected function updateHistory(string $userMessage, ?string $aiReply): void
    {
        // Only update history if AI provided a non-empty, non-null reply
        if (!empty(trim((string) $aiReply))) {
            $sessionHistory = Session::get('chat_history', []);
            $sessionHistory[] = ['role' => 'user', 'content' => $userMessage];
            $sessionHistory[] = ['role' => 'assistant', 'content' => trim($aiReply)];

            // Optional: Limit history size logic can be added here
            // ...

            Session::put('chat_history', $sessionHistory);
            \Log::debug('Chat history updated successfully in session.', ['history_size' => count($sessionHistory)]);
        } else {
            \Log::warning('AI reply was empty or null, history not updated for this exchange.');
        }
    }

}
