<?php

namespace App\Actions\AI;

use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetChatSessionsAction
{
    /**
     * Execute the get chat sessions action.
     *
     * @param User $user
     * @return Collection
     */
    public function execute(User $user): Collection
    {
        return ChatSession::where('user_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->get();
    }
}
