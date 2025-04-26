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
    public function __construct(DeepSeekClient $deepseek)
    {
        $this->deepseek = $deepseek;
    }

    /**
     * @param string $userMessage
     * @param array $history
     * @param string $personaKey
     * @param User|null $user
     * @return DeepSeekClient|null
     */
    protected function createRequestBuilderAsync(string $userMessage, array $history, string $personaKey, ?User $user = null): ?DeepSeekClient
    {
        $this->userSettings = $user ? PersonaSetting::where('user_id', $user->id)->first() : null;
        $personaConfig = Config::get("personas.{$personaKey}");
        $this->personaInstructions = $personaConfig['instructions'] ?? Config::get('personas.default.instructions');

        $systemMessageContent = $this->buildSystemMessage();

        try {
            Log::debug('[DeepSeekChatService] Building request', ['personaKey' => $personaKey, 'userId' => $user?->id]);

            $requestBuilder = $this->deepseek
                ->withModel(env('DEEPSEEK_MODEL', $this->defaultModel))
                // ->setTemperature(0.7) // Add other parameters if needed
                ->query($systemMessageContent, 'system');

            foreach ($history as $entry) {
                if (isset($entry['role']) && isset($entry['content'])) {
                    $requestBuilder = $requestBuilder->query($entry['content'], $entry['role']);
                }
            }

            $requestBuilder = $requestBuilder->query($userMessage, 'user');

            return $requestBuilder;

        } catch (Exception $e) {
            Log::error('[DeepSeekChatService] Request builder exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * @param string $userMessage The current user message.
     * @param array $history The previous conversation history.
     * @param User|null $user The current user (optional).
     * @throws Exception
     */
    public function getChatCompletionStreamAsync(string $userMessage, array $history, string $personaKey, ?User $user = null): \Generator
    {
        $requestBuilder = $this->createRequestBuilderAsync($userMessage, $history, $personaKey, $user);

        if (!$requestBuilder) {
            Log::error('[DeepSeekChatService] Failed to create request builder for stream.', ['personaKey' => $personaKey, 'userId' => $user?->id]);
            throw new Exception("Failed to create request builder in DeepSeekChatService.");
        }

        try {
            $requestBuilder = $requestBuilder->withStream(true);
            // $requestBuilder = $requestBuilder->withStreamOptions(['include_usage' => true]);

            $stream = $requestBuilder->stream();

            if (!is_iterable($stream)) {
                Log::error('[DeepSeekChatService] Stream response is not iterable.', ['return_type' => gettype($stream)]);
                if (is_string($stream) || is_array($stream)) {
                    Log::error('Non-iterable response content', ['response' => $stream]);
                }

                throw new Exception('Streaming failed: Expected an iterable stream from the client.');
            }

            Log::debug('[DeepSeekChatService] Stream request initiated successfully.');

            return $stream;

        } catch (Exception $e) {
            Log::error('[DeepSeekChatService] Stream request initiation exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString() // Dev only
            ]);

            return null;
        }
    }

    /**
     * @param string $userMessage The current user message.
     * @param array $history The previous conversation history. Format: [['role' => 'user'|'assistant', 'content' => '...'], ...]
     * @param User|null $user The current user (optional, if using Auth::user() directly).
     * @return array The AI's response or an error message.
     * @throws Exception
     */
    public function getChatCompletionAsync(string $userMessage, array $history, string $personaKey, ?User $user = null): array
    {
        $requestBuilder = $this->createRequestBuilderAsync($userMessage, $history, $personaKey, $user);

        if (!$requestBuilder) {
            Log::error('[DeepSeekChatService] Failed to create request builder for non-stream.', ['personaKey' => $personaKey, 'userId' => $user?->id]);
            return ['error' => 'Failed to create request builder.'];
        }

        try {
            $responseString = $requestBuilder->run();

            $responseDecoded = json_decode($responseString, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to decode JSON response from DeepSeek (likely a transport error or non-JSON response).', [
                    'json_last_error_msg' => json_last_error_msg(),
                    'raw_response' => $responseString
                ]);

                return ['error' => 'Failed to communicate with AI service. Please try again later.'];
            }

            $aiResponseContent = data_get($responseDecoded, 'choices.0.message.content');

            if ($aiResponseContent === null) {
                Log::error('DeepSeek API response structure is invalid or missing content.', [
                    'decoded_response_structure' => $responseDecoded,
                    'original_response_string' => $responseString
                ]);
                return ['error' => "Sorry, the AI response format was unexpected (missing content)."];
            }

            Log::debug('Successfully decoded response and extracted content.', ['extracted_content' => $aiResponseContent]);

            return [
                'reply' => trim($aiResponseContent),
            ];
        } catch (Exception $e) {
            Log::error('DeepSeek API error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);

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
        } else {
            $systemMessageContent .= "\n\n(User preferences not set yet.)";
        }

        return $systemMessageContent;
    }
}
