<?php

namespace App\Services\Contact\Controllers;

use App\Services\Contact\Repository\ContactRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController
{
    public function __construct(private ContactRepository $messages) {}

    public function index()
    {
        return Inertia::render('Staff/Messages', ['messages' => $this->messages->latest()]);
    }

    public function store(Request $request)
    {
        $this->messages->create($request->validate([
            'name' => 'required|string|max:100',
            'contact' => ['required', 'string', 'max:100', 'regex:/^([^@\s]+@[^@\s]+\.[^@\s]+|\+?[0-9 \-]{7,20})$/'],
            'message' => 'required|string|max:1000',
        ], ['contact.regex' => 'Enter a valid contact number or email address.']));

        return back();
    }

    public function read(int $id)
    {
        $this->messages->markRead($id);

        return back();
    }
}
