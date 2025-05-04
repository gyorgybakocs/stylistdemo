<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessDeepSeekJob;
use App\Models\ChatResponse;
use App\Models\Conversation;
use App\Models\PersonaSetting;
use App\Services\DeepSeekChatService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Inject the service via the constructor.
     * @param DeepSeekChatService $chatService
     */
    public function __construct(DeepSeekChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    public function startAsyncChat(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'question' => 'required|string|max:4096',
        ]);

        $user = Auth::user();
        $userId = null;
        $guestToken = null;
        $conversationId = null;
        $personaKey = 'guest';
        $channelIdentifier = null;
        $userGender= null;
        if (!$user) {
            $guestToken = session()->get('guest_token');
            if (!$guestToken) {
                $guestToken = Str::uuid()->toString();
                session()->put('guest_token', $guestToken);
            }
            $channelIdentifier = $guestToken;
            Log::debug('[startAsyncChat] Guest user detected', ['guest_token' => $guestToken]);

        } else {
            $personaKey = session('chat_persona', 'default');
            $userId = $user->id;
            $channelIdentifier = $userId;
            Log::debug('[startAsyncChat] Authenticated user detected', ['user_id' => $userId, 'session_persona_key' => $personaKey]);

            $conversationId = $this->getActiveConversationId();
            if ($conversationId === null) {
                Log::error("[startAsyncChat] Could not get or create an active conversation.", ['user_id' => $userId]);
                return response()->json(['error' => 'Failed to manage conversation state.'], 500);
            }

            $userSettings = PersonaSetting::where('user_id', $user->id)->first();
            $userGender = optional($userSettings)->gender;
        }

        $messageId = Str::uuid()->toString();

        $isStreamingEnabled = Config::get('deepseek.streaming_enabled', false);
        Log::debug('[startAsyncChat] Streaming enabled status', ['is_streaming' => $isStreamingEnabled]);

        try {
            ChatResponse::create([
                'message_id' => $messageId,
                'user_id' => $userId,
                'guest_token' => $guestToken,
                'conversation_id' => $conversationId,
                'question' => $validatedData['question'],
                'persona' => $personaKey,
                'status' => 'pending',
                'response' => null,
                'error_message' => null
            ]);

            Log::info("[startAsyncChat] ChatResponse record created", ['message_id' => $messageId]);

            ProcessDeepSeekJob::dispatch(
                $messageId,
                $validatedData['question'],
                $isStreamingEnabled,
                $personaKey,
                $userId,
                $guestToken,
                $channelIdentifier,
                $userGender
            );

            Log::info("[startAsyncChat] ProcessDeepSeekJob dispatched", ['message_id' => $messageId, 'channel_identifier' => $channelIdentifier]);

            return response()->json(['message_id' => $messageId, 'channel_identifier' => $channelIdentifier], 202);

        } catch (Exception $e) {
            Log::error('[startAsyncChat] Failed to start async chat process', [
                'message_id' => $messageId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Failed to initiate asynchronous chat request.'], 500);
        }
    }

    /**
     * Get the active conversation ID for the current authenticated user.
     * Creates a new conversation if none exists in the session.
     * Returns null if the user is not authenticated.
     */
    private function getActiveConversationId(): ?int
    {
        if (!Auth::check()) {
            return null;
        }

        $userId = Auth::id();
        $conversationId = Session::get('active_conversation_id_' . $userId);

        if ($conversationId) {
            $conversationExists = Conversation::where('id', $conversationId)
                ->where('user_id', $userId)
                ->exists();
            if ($conversationExists) {
                Log::debug("[getActiveConversationId] Found active conversation in session.", ['conversation_id' => $conversationId, 'user_id' => $userId]);
                return $conversationId;
            } else {
                Log::warning("[getActiveConversationId] Conversation ID from session not found or mismatch. Forgetting session.", ['session_conversation_id' => $conversationId, 'user_id' => $userId]);
                Session::forget('active_conversation_id_' . $userId);
            }
        }

        Log::info("[getActiveConversationId] No active conversation in session. Creating new one.", ['user_id' => $userId]);
        try {
            $newConversation = Conversation::create([
                'user_id' => $userId,
                'title' => null,
            ]);
            Session::put('active_conversation_id_' . $userId, $newConversation->id);
            Log::info("[getActiveConversationId] New conversation created and set in session.", ['conversation_id' => $newConversation->id, 'user_id' => $userId]);
            return $newConversation->id;
        } catch (\Exception $e) {
            Log::error("[getActiveConversationId] Failed to create new conversation.", ['user_id' => $userId, 'error' => $e->getMessage()]);
            return null;
        }
    }

    public function clearChat(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $activeConversationId = 'active_conversation_id_' . $userId;
        Session::remove($activeConversationId);
        Log::debug("[clearChat] active_conversation_id removed.", ['active_conversation_id' => $activeConversationId]);

        return response()->json(['removed_conversation_id' => $activeConversationId], 200);
    }

    public function getAllUserChats(): JsonResponse
    {
        $userId = Auth::id();
        Log::debug("Fetching conversations for user.", ['user_id' => $userId]);

        try {
            $conversations = Conversation::where('user_id', $userId)
                ->orderBy('updated_at', 'desc')
                ->select(['id', 'uuid', 'title', 'updated_at'])
                ->get();

            $conversations->transform(function ($conversation) {
                if (empty($conversation->title)) {
                    $firstMessage = $conversation->chatResponses()->orderBy('created_at', 'asc')->first();
                    $conversation->display_title = $firstMessage
                        ? Str::limit($firstMessage->question, 35)
                        : 'Chat from ' . $conversation->updated_at->diffForHumans();
                } else {
                    $conversation->display_title = $conversation->title;
                }
                unset($conversation->title);
                return $conversation;
            });

            Log::info("Returning conversations for user.", ['user_id' => $userId, 'count' => $conversations->count()]);
            return response()->json($conversations);

        } catch (\Exception $e) {
            Log::error("Error fetching conversations for user.", ['user_id' => $userId, 'error' => $e->getMessage()]);
            return response()->json(['error' => 'Could not load conversation list.'], 500);
        }
    }

    /**
     * Load messages for a specific conversation.
     * Uses Route Model Binding with UUID by default (based on Conversation model).
     *
     * @param Conversation $conversation The Conversation model instance resolved from the route parameter.
     * @return JsonResponse
     */
    public function loadConversation(Conversation $conversation): JsonResponse
    {
        if ($conversation->user_id !== Auth::id()) {
            Log::warning("Unauthorized attempt to load conversation.", [
                'conversation_uuid' => $conversation->uuid,
                'conversation_id' => $conversation->id,
                'requested_by_user_id' => Auth::id()
            ]);
            return response()->json(['error' => 'Access denied.'], 403);
        }

        Log::info("Loading conversation for user.", ['conversation_uuid' => $conversation->uuid, 'user_id' => Auth::id()]);

        try {
            $messages = $conversation->chatResponses()
            ->orderBy('created_at', 'asc')
                ->get();
        } catch(\Exception $e) {
            Log::error("Database error loading messages for conversation.", [
                'conversation_uuid' => $conversation->uuid,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Could not load messages.'], 500);
        }

        $formattedMessages = [];
        foreach ($messages as $msg) {
            $personaName = Config::get("personas.{$msg->persona}.name", 'Assistant');

            if (!empty($msg->question)) {
                $formattedMessages[] = [
                    'role' => 'user',
                    'text' => $msg->question,
                    'personaName' => Auth::user()->name ?? 'You',
                    'timestamp' => $msg->created_at->toIso8601String(),
                ];
            }

            if ($msg->status === 'completed' && !empty($msg->response)) {
                $formattedMessages[] = [
                    'role' => 'assistant',
                    'text' => $msg->response,
                    'personaName' => $personaName,
                    'timestamp' => $msg->updated_at->toIso8601String(),
                ];
            }
            elseif ($msg->status === 'error') {
                $formattedMessages[] = [
                    'role' => 'error',
                    'text' => $msg->error_message ?? 'An error occurred processing this message.',
                    'personaName' => 'System',
                    'timestamp' => $msg->updated_at->toIso8601String(),
                ];
            }
        }

        $sessionKey = 'active_conversation_id_' . Auth::id();
        Session::put($sessionKey, $conversation->id);
        Log::info("Active conversation set in session.", ['conversation_id' => $conversation->id, 'user_id' => Auth::id()]);

        return response()->json($formattedMessages);
    }
}
