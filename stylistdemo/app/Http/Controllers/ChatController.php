<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DeepSeekChatService;

class ChatController extends Controller
{
    protected DeepSeekChatService $chatService;

    // Inject the service via the constructor
    public function __construct(DeepSeekChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000', // Max hossz limit is hasznos
        ]);
        $userMessage = $validated['message'];

        $history = session('chat_history', []);

        // Call your service method
        $aiResponse = $this->chatService->getChatCompletion($userMessage, $history);

        // TODO: Update history in session
        // TODO: Return response to the view

        return response()->json(['reply' => $aiResponse]);
    }
}
