<?php

namespace App\Services\Document\Controllers;

use App\Services\Document\DocumentRequest;
use App\Services\Document\Repository\FeeRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FeeController
{
    public function __construct(private FeeRepository $fees) {}

    public function index()
    {
        return Inertia::render('Admin/Fees', [
            'types' => DocumentRequest::TYPES,
            'fees' => $this->fees->all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fees' => ['required', 'array:'.implode(',', DocumentRequest::TYPES)],
            'fees.*' => 'nullable|numeric|min:0|max:100000',
        ]);
        $this->fees->save($data['fees']);

        return back();
    }
}
