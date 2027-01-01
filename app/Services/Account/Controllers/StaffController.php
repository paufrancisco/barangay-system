<?php

namespace App\Services\Account\Controllers;

use App\Services\Account\Repository\AccountRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StaffController
{
    public function __construct(private AccountRepository $accounts) {}

    public function index()
    {
        return Inertia::render('Admin/Staff', ['staff' => $this->accounts->staff()]);
    }

    public function store(Request $request)
    {
        $this->accounts->create($request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8',
        ]), 'staff');

        return back();
    }

    public function destroy(int $id)
    {
        $this->accounts->deleteStaff($id);

        return back();
    }
}
