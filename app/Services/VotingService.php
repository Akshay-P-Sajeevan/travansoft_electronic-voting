<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class VotingService
{
    /**
     * Get all candidates available for voting.
     */
    public function getCandidates(): Collection
    {
        return Candidate::orderBy('name')->get();
    }

    /**
     * Cast a vote for the given candidate. One vote per user.
     */
    public function castVote(User $user, int $candidateId): Vote
    {
        if ($user->vote()->exists()) {
            throw ValidationException::withMessages([
                'candidate_id' => 'You have already cast your vote.',
            ]);
        }

        return Vote::create([
            'user_id' => $user->id,
            'candidate_id' => $candidateId,
        ]);
    }

    /**
     * Check if the user has already voted.
     */
    public function hasVoted(User $user): bool
    {
        return $user->vote()->exists();
    }
}
