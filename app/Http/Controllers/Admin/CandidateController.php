<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCandidateRequest;
use App\Http\Requests\UpdateCandidateRequest;
use App\Models\Candidate;
use App\Services\AdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function __construct(
        private AdminService $adminService
    ) {}

    /**
     * List all candidates.
     */
    public function index(): View
    {
        $candidates = Candidate::withCount('votes')->orderBy('name')->get();

        return view('admin.candidates.index', compact('candidates'));
    }

    /**
     * Show the form for creating a new candidate.
     */
    public function create(): View
    {
        return view('admin.candidates.create');
    }

    /**
     * Store a newly created candidate.
     */
    public function store(StoreCandidateRequest $request): RedirectResponse
    {
        $this->adminService->createCandidate($request->validated());

        return redirect()->route('admin.candidates.index')->with('success', 'Candidate added successfully.');
    }

    /**
     * Show the form for editing the specified candidate.
     */
    public function edit(Candidate $candidate): View
    {
        return view('admin.candidates.edit', compact('candidate'));
    }

    /**
     * Update the specified candidate.
     */
    public function update(UpdateCandidateRequest $request, Candidate $candidate): RedirectResponse
    {
        $this->adminService->updateCandidate($candidate, $request->validated());

        return redirect()->route('admin.candidates.index')->with('success', 'Candidate updated successfully.');
    }

    /**
     * Remove the specified candidate.
     */
    public function destroy(Candidate $candidate): RedirectResponse
    {
        $this->adminService->deleteCandidate($candidate);

        return redirect()->route('admin.candidates.index')->with('success', 'Candidate removed.');
    }
}
