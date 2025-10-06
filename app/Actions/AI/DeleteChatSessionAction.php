<?php

namespace App\Actions\AI;

use App\Models\ChatSession;

class DeleteChatSessionAction
{
    /**
     * Execute the delete chat session action.
     *
     * @param ChatSession $session
     * @return bool
     */
    public function execute(ChatSession $session): bool
    {
        return $session->delete();
    }
}
