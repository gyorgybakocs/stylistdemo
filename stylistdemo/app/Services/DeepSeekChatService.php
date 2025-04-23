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
     * @var null
     */
    private $userSettings;
    /**
     * @var mixed
     */
    private $personaInstructions;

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
     * @param string $userMessage
     * @param array $history
     * @param User|null $user
     * @return DeepSeekClient|null
     */
    protected function createRequestBuilder(string $userMessage, array $history = [], ?User $user = null): ?DeepSeekClient
    {
        $this->userSettings =null;
        $currentUser = $user ?? Auth::user(); // Get current user
        $this->personaInstructions = Config::get('personas.guest.instructions');
        $personaKey = 'guest';

        if ($currentUser) {
            $this->userSettings = PersonaSetting::where('user_id', $currentUser->id)->first();

            $personaKey = session('chat_persona', 'default');
            $personaConfig = Config::get("personas.{$personaKey}");
            $this->personaInstructions = $personaConfig['instructions'] ?? Config::get('personas.default.instructions');
        }

        // Build system message content
        $systemMessageContent = $this->buildSystemMessage();

        // API Call Setup - Now enabling stream
        try {
            \Log::debug('Building stream request for DeepSeek API', ['persona' => $personaKey]);

            // Build the initial request chain, enabling stream
            $requestBuilder = $this->deepseek
                ->withModel(env('DEEPSEEK_MODEL', $this->defaultModel))
                // ->setTemperature(0.7) // Add other parameters if needed
                ->query($systemMessageContent, 'system');

            // Add history
            foreach ($history as $entry) { /* ... add history queries ... */
                if (isset($entry['role']) && isset($entry['content']) /* ... */) {
                    $requestBuilder = $requestBuilder->query($entry['content'], $entry['role']);
                }
            }
            // Add current user message
            $requestBuilder = $requestBuilder->query($userMessage, 'user');

            return $requestBuilder;
        } catch (Exception $e) {
            // Catch exceptions during the request setup or initiation
            \Log::error('DeepSeek API request initiation exception: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            // Indicate failure
            return null;
        }
    }

    /**
     * Initiates a streaming request to the DeepSeek Chat API and returns the stream handler.
     *
     * @param string $userMessage The current user message.
     * @param array $history The previous conversation history.
     * @param User|null $user The current user (optional).
     */
    public function getChatCompletionStream(string $userMessage, array $history = [], ?User $user = null)
    {
        $requestBuilder = $this->createRequestBuilder($userMessage, $history, $user);

        // API Call Setup - Now enabling stream
        try {
            // --- Enable Streaming ---
            $requestBuilder = $requestBuilder->withStream(true);
            // Optionally add stream options if the client supports it
            // $requestBuilder = $requestBuilder->withStreamOptions(['include_usage' => true]);

            $stream = $requestBuilder->stream();
            \Log::debug('------------------ ', [$stream]);
            // Check if the returned value is actually iterable
            if (!is_iterable($stream)) {
                \Log::error('DeepSeek client did not return an iterable stream.', ['return_type' => gettype($stream)]);
                // Try to log the response if it's a string or array for debugging
                if (is_string($stream) || is_array($stream)) {
                    \Log::error('Non-iterable response received', ['response' => $stream]);
                }
                throw new Exception('Streaming failed: Expected an iterable stream from the client.');
            }

            \Log::debug('DeepSeek stream request initiated successfully.');
            return $stream;

        } catch (Exception $e) {
            // Catch exceptions during the request setup or initiation
            \Log::error('DeepSeek API stream request initiation exception: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            // Indicate failure
            return null;
        }
    }

    /**
     * Sends a message to the DeepSeek Chat API and returns the response.
     *
     * @param string $userMessage The current user message.
     * @param array $history The previous conversation history. Format: [['role' => 'user'|'assistant', 'content' => '...'], ...]
     * @param User|null $user The current user (optional, if using Auth::user() directly).
     * @return array The AI's response or an error message.
     */
    public function getChatCompletion(string $userMessage, array $history = [], ?User $user = null): array
    {
        $requestBuilder = $this->createRequestBuilder($userMessage, $history, $user);

        // API Call using the syntax from your example
        try {
            // Execute the request - Assuming $responseJsonString contains the JSON STRING '{"id":"...", ...}'
            $responseString = $requestBuilder->run();
            \Log::debug('Raw response string from DeepSeek client run()', ['response_string' => $responseString]);

            // Attempt to decode the JSON STRING into a PHP associative array
            $responseDecoded = json_decode($responseString, true);
            $jsonError = json_last_error();

            // Check for JSON decoding errors
            if ($jsonError !== JSON_ERROR_NONE) {
                \Log::error('Failed to decode JSON response from DeepSeek (likely a transport error or non-JSON response).', [
                    'json_last_error_msg' => json_last_error_msg(),
                    'raw_response' => $responseString // Log the actual error string received
                ]);
                return ['error' => 'Failed to communicate with AI service. Please try again later.'];
            }

            // Check for essential structure and extract content using data_get helper
            // `data_get` safely accesses nested array keys, returns null if path not found.
            $aiResponseContent = data_get($responseDecoded, 'choices.0.message.content');

            if ($aiResponseContent === null) {
                \Log::error('DeepSeek API response structure is invalid or missing content.', [
                    'decoded_response_structure' => $responseDecoded,
                    'original_response_string' => $responseString
                ]);
                return ['error' => "Sorry, the AI response format was unexpected (missing content)."];
            }

            // --- Success Path ---
            \Log::debug('Successfully decoded response and extracted content.', ['extracted_content' => $aiResponseContent]);

            return [
                'reply' => trim($aiResponseContent),
            ];
        } catch (Exception $e) {
            \Log::error('DeepSeek API error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString() // More detailed logging on error
            ]);
            // Specific error handling based on API error codes could go here
            return ['error' => "Sorry, there was an error communicating with the AI assistant."];
        }
    }

    /**
     * Builds the system message content based on persona and user settings.
     *
     * @return string
     */
    protected function buildSystemMessage(): string
    {
        $systemMessageContent = $this->personaInstructions;
        if ($this->userSettings) {
            $systemMessageContent .= "\n\n## User Preferences:\n";
            if ($this->userSettings->gender) $systemMessageContent .= "- Gender: " . $this->userSettings->gender . "\n";
            if ($this->userSettings->age) $systemMessageContent .= "- Age: " . $this->userSettings->age . "\n";
            if ($this->userSettings->preferred_style) $systemMessageContent .= "- Preferred Style: " . $this->userSettings->preferred_style . "\n";
            if ($this->userSettings->favorite_colors) $systemMessageContent .= "- Favorite Colors: " . $this->userSettings->favorite_colors . "\n";
            if ($this->userSettings->body_type) $systemMessageContent .= "- Body Type: " . $this->userSettings->body_type . "\n";
            if ($this->userSettings->avoid_things) $systemMessageContent .= "- Avoid These: " . $this->userSettings->avoid_things . "\n";
            // CAUTION: Watch token limits, only include the most necessary!
        } else {
            $systemMessageContent .= "\n\n(User preferences not set yet.)";
        }
        \Log::debug('systemMessageContent ---------------------------> ', [$systemMessageContent]);
        return $systemMessageContent;
    }
}
