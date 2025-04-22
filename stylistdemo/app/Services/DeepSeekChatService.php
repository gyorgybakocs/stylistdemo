<?php

namespace App\Services;


use App\Models\PersonaSetting;
use App\Models\User;
use DeepSeek\DeepSeekClient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Exception;

class DeepSeekChatService
{
    protected DeepSeekClient $deepseek;
    protected string $defaultModel = 'deepseek-chat';

    /**
     * DeepSeekChatService constructor.
     *
     * @param DeepSeekClient $deepseek The injected DeepSeek client instance.
     */
    public function __construct(DeepSeekClient $deepseek) // Dependency Injection
    {
        $this->deepseek = $deepseek;
        // You could set default models or other client configs here if the client supports it
        // e.g., $this->deepseek->setModel($this->defaultModel); (This is just an example!)
    }

    /**
     * Sends a message to the DeepSeek Chat API and returns the response.
     *
     * @param string $userMessage The current user message.
     * @param array $history The previous conversation history. Format: [['role' => 'user'|'assistant', 'content' => '...'], ...]
     * @param User|null $user The current user (optional, if using Auth::user() directly).
     * @return string The AI's response or an error message.
     */
    public function getChatCompletion(string $userMessage, array $history = [], ?User $user = null): string
    {
        $currentUser = $user ?? Auth::user(); // Get current user

        if (!$currentUser) {
            Log::warning('DeepSeekChatService called without authenticated user.');
            return "Authentication required.";
        }

        // Get context data
        $personaKey = session('chat_persona', 'default');
        $userSettings = PersonaSetting::where('user_id', $currentUser->id)->first();
        $personaInstructions = Config::get("personas.{$personaKey}.instructions", Config::get('personas.default.instructions'));

        // Build system message content
        $systemMessageContent = $this->buildSystemMessage($personaInstructions, $userSettings);

        // API Call using the syntax from your example
        try {
            Log::debug('Building request for DeepSeek API');

            // Build request using chained calls based on your example
            $requestBuilder = $this->deepseek
                ->withModel(env('DEEPSEEK_MODEL', $this->defaultModel))
                // ->setTemperature(0.7) // Example for other parameters
                // ->setMaxTokens(1024) // Example for other parameters
                ->query($systemMessageContent, 'system');

            // Add history
            foreach ($history as $entry) {
                if (isset($entry['role']) && isset($entry['content']) && in_array($entry['role'], ['user', 'assistant'])) {
                    $requestBuilder = $requestBuilder->query($entry['content'], $entry['role']);
                } else {
                    Log::warning('Invalid history entry skipped:', ['entry' => $entry]);
                }
            }

            // Add current user message
            $requestBuilder = $requestBuilder->query($userMessage, 'user');

            // Execute the request - Assuming $responseJsonString contains the JSON STRING '{"id":"...", ...}'
            $responseJsonString = $requestBuilder->run();
            Log::debug('Raw response string from DeepSeek client run()', ['response_string' => $responseJsonString]);

            // Attempt to decode the JSON STRING into a PHP associative array
            $responseDecoded = json_decode($responseJsonString, true);

            // Check for JSON decoding errors
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to decode JSON response from DeepSeek.', [
                    'json_last_error' => json_last_error_msg(),
                    'response_string' => $responseJsonString
                ]);
                return "Sorry, the AI response format was invalid (JSON decode failed).";
            }

            // Check for essential structure and extract content using data_get helper
            // `data_get` safely accesses nested array keys, returns null if path not found.
            $aiResponseContent = data_get($responseDecoded, 'choices.0.message.content');

            if ($aiResponseContent === null) {
                Log::error('DeepSeek API response structure is invalid or missing content.', [
                    'decoded_response_structure' => $responseDecoded,
                    'original_response_string' => $responseJsonString
                ]);
                return "Sorry, the AI response format was unexpected (missing content).";
            }

            // --- Success Path ---
            Log::debug('Successfully decoded response and extracted content.', ['extracted_content' => $aiResponseContent]);
            return trim($aiResponseContent); // RETURN ONLY THE PURE TEXT CONTENT!
        } catch (Exception $e) {
            Log::error('DeepSeek API error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString() // More detailed logging on error
            ]);
            // Specific error handling based on API error codes could go here
            return "Sorry, there was an error communicating with the AI assistant.";
        }
    }

    /**
     * Builds the system message content based on persona and user settings.
     * (This method remains unchanged functionally)
     * @param string $personaInstructions
     * @param PersonaSetting|null $userSettings
     * @return string
     */
    protected function buildSystemMessage(string $personaInstructions, ?PersonaSetting $userSettings): string
    {
        $systemMessageContent = $personaInstructions;
        if ($userSettings) {
            $systemMessageContent .= "\n\n## User Preferences:\n";
            if ($userSettings->gender) $systemMessageContent .= "- Gender: " . $userSettings->gender . "\n";
            if ($userSettings->age) $systemMessageContent .= "- Age: " . $userSettings->age . "\n";
            if ($userSettings->preferred_style) $systemMessageContent .= "- Preferred Style: " . $userSettings->preferred_style . "\n";
            if ($userSettings->favorite_colors) $systemMessageContent .= "- Favorite Colors: " . $userSettings->favorite_colors . "\n";
            if ($userSettings->body_type) $systemMessageContent .= "- Body Type: " . $userSettings->body_type . "\n";
            if ($userSettings->avoid_things) $systemMessageContent .= "- Avoid These: " . $userSettings->avoid_things . "\n";
            // CAUTION: Watch token limits, only include the most necessary!
        } else {
            $systemMessageContent .= "\n\n(User preferences not set yet.)";
        }
        return $systemMessageContent;
    }

    // The buildMessages method is no longer needed as we build the message list via chained query() calls.
    // protected function buildMessages(...) { ... }
}
