<?php

namespace App\Actions\AI;

use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class SendChatMessageAction
{
    /**
     * Execute the send chat message action.
     *
     * @param User $user
     * @param ChatSession|null $session
     * @param string $message
     * @param string|null $apiKey
     * @return array ['session' => ChatSession, 'reply' => string]
     */
    public function execute(User $user, ?ChatSession $session, string $message, ?string $apiKey = null): array
    {
        // Create new session if not exists
        if (!$session) {
            $session = ChatSession::create([
                'user_id' => $user->id,
                'title' => substr($message, 0, 50) . (strlen($message) > 50 ? '...' : ''),
                'messages' => [],
            ]);
        }

        // Get current messages
        $messages = $session->messages ?? [];

        // Add user message
        $messages[] = [
            'role' => 'user',
            'content' => $message,
        ];

        // Get AI reply
        $reply = $this->getAIReply($messages, $apiKey);

        // Add assistant message
        $messages[] = [
            'role' => 'assistant',
            'content' => $reply,
        ];

        // Update session
        $session->update([
            'messages' => $messages,
        ]);

        return [
            'session' => $session->fresh(),
            'reply' => $reply,
        ];
    }

    /**
     * Get AI reply using Gemini API.
     *
     * @param array $messages
     * @param string|null $apiKey
     * @return string
     */
    private function getAIReply(array $messages, ?string $apiKey): string
    {
        // If no API key, return dummy response
        if (!$apiKey) {
            return $this->getDummyResponse(end($messages)['content']);
        }

        try {
            // Call Gemini API
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key={$apiKey}", [
                'contents' => array_map(function ($msg) {
                    return [
                        'role' => $msg['role'] === 'user' ? 'user' : 'model',
                        'parts' => [['text' => $msg['content']]],
                    ];
                }, $messages),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, tidak ada respons dari AI.';
            }

            return 'Maaf, terjadi kesalahan saat menghubungi AI.';
        } catch (\Exception $e) {
            return 'Maaf, terjadi kesalahan: ' . $e->getMessage();
        }
    }

    /**
     * Get dummy response for demo purposes.
     *
     * @param string $message
     * @return string
     */
    private function getDummyResponse(string $message): string
    {
        $lowerMsg = strtolower($message);

        if (str_contains($lowerMsg, 'pengeluaran')) {
            return 'Saya dapat membantu Anda menganalisis pengeluaran. Untuk analisis yang lebih detail, silakan lengkapi API key Gemini di pengaturan profil.';
        }

        if (str_contains($lowerMsg, 'pemasukan')) {
            return 'Saya dapat membantu Anda melacak pemasukan. Untuk fitur AI yang lebih canggih, silakan tambahkan API key Gemini.';
        }

        if (str_contains($lowerMsg, 'hutang')) {
            return 'Saya dapat membantu mengelola hutang Anda. Namun, untuk analisis mendalam, diperlukan API key Gemini.';
        }

        return 'Halo! Saya adalah asisten AI untuk membantu mengelola keuangan Anda. Untuk menggunakan fitur AI yang lebih canggih, silakan tambahkan API key Gemini di halaman profil.';
    }
}
