<?php

namespace App\Services\Blotter\Controllers;

use App\Services\Blotter\Repository\BlotterRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlotterController
{
    public function __construct(private BlotterRepository $blotters) {}

    public function mine(Request $request)
    {
        return Inertia::render('Resident/Blotters', ['blotters' => $this->blotters->forUser($request->user()->id)]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->verified_at !== null, 403);
        $this->blotters->create($request->user()->id, $request->validate([
            'respondent' => 'required|string|max:255',
            'incident_date' => 'required|date|before_or_equal:'.now('Asia/Manila')->toDateString(),
            'location' => 'required|string|max:255',
            'details' => 'required|string|max:3000',
        ]));

        return back();
    }

    public function index()
    {
        return Inertia::render('Staff/Blotters', ['blotters' => $this->blotters->all()]);
    }

    public function update(Request $request, int $id)
    {
        $this->blotters->update($id, $request->validate([
            'status' => 'required|string',
            'hearing_at' => 'required_if:status,Scheduled for Hearing|date|after:'.now('Asia/Manila')->toDateTimeString(),
            'remarks' => 'required_if:status,Settled,Escalated,Dismissed|string|max:255',
        ]));

        return back();
    }
}
