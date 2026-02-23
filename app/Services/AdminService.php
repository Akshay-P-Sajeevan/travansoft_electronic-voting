<?php

namespace App\Services;

use App\Models\Candidate;
use Illuminate\Support\Collection;

class AdminService
{
    /**
     * Get election results: candidates with vote counts, sorted by votes descending.
     */
    public function getElectionResults(): Collection
    {
        return Candidate::withCount('votes')
            ->orderByDesc('votes_count')
            ->get();
    }

    /**
     * Get total number of votes cast.
     */
    public function getTotalVotes(): int
    {
        return \App\Models\Vote::count();
    }

    /**
     * Create a new candidate.
     */
    public function createCandidate(array $data): Candidate
    {
        return Candidate::create($data);
    }

    /**
     * Update an existing candidate.
     */
    public function updateCandidate(Candidate $candidate, array $data): Candidate
    {
        $candidate->update($data);

        return $candidate->fresh();
    }

    /**
     * Delete a candidate.
     */
    public function deleteCandidate(Candidate $candidate): bool
    {
        return $candidate->delete();
    }
}
