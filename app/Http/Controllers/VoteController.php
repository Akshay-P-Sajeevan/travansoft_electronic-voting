<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVoteRequest;
use App\Services\VotingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VoteController extends Controller
{
    public function __construct(
        private VotingService $votingService
    ) {}

    /**
     * Display the voting ballot (list of candidates).
     */
    public function index(): View|RedirectResponse
    {
        $user = request()->user();
        if ($this->votingService->hasVoted($user)) {
            return redirect()->route('vote.thanks')->with('info', 'You have already voted.');
        }

        $candidates = $this->votingService->getCandidates();

        return view('voter.vote', compact('candidates'));
    }

    /**
     * Store a new vote.
     */
    public function store(StoreVoteRequest $request): RedirectResponse
    {
        $this->votingService->castVote($request->user(), (int) $request->validated('candidate_id'));

        return redirect()->route('vote.thanks')->with('success', 'Your vote has been recorded. Thank you!');
    }

    /**
     * Thank you page after voting.
     */
    public function thanks(): View
    {
        return view('voter.thanks');
    }
}
