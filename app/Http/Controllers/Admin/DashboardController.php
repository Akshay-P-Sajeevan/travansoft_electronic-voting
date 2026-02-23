<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private AdminService $adminService
    ) {}

    /**
     * Display election results.
     */
    public function index(): View
    {
        $results = $this->adminService->getElectionResults();
        $totalVotes = $this->adminService->getTotalVotes();
        $candidatesCount = $results->count();

        return view('admin.dashboard', compact('results', 'totalVotes', 'candidatesCount'));
    }
}
