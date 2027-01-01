<?php

namespace App\Services\Announcement\Controllers;

use App\Services\Announcement\Repository\AnnouncementRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AnnouncementController
{
    public function __construct(private AnnouncementRepository $announcements) {}

    public function landing()
    {
        return Inertia::render('Landing', ['announcements' => $this->announcements->latest(3)]);
    }

    public function index()
    {
        return Inertia::render('Staff/Announcements', ['announcements' => $this->announcements->latest()]);
    }

    public function store(Request $request)
    {
        $this->announcements->create($request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:3000',
        ]));

        return back();
    }

    public function destroy(int $id)
    {
        $this->announcements->delete($id);

        return back();
    }
}
