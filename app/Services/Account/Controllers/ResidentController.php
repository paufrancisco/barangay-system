<?php

namespace App\Services\Account\Controllers;

use App\Services\Account\Repository\ResidentRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ResidentController
{
    public function __construct(private ResidentRepository $residents) {}

    public function upload(Request $request)
    {
        abort_if($request->user()->verified_at !== null, 403);
        $request->validate(['valid_id' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048']);
        $this->residents->saveId($request->user(), $request->file('valid_id'));

        return back();
    }

    public function index()
    {
        return Inertia::render('Staff/Residents', ['residents' => $this->residents->pending()]);
    }

    public function showId(int $id)
    {
        return Storage::disk('s3')->response($this->residents->find($id)->id_path);
    }

    public function approve(int $id)
    {
        $this->residents->approve($id);

        return back();
    }

    public function reject(int $id)
    {
        $this->residents->reject($id);

        return back();
    }
}
