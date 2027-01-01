<?php

namespace App\Services\Document\Controllers;

use App\Services\Document\DocumentRequest;
use App\Services\Document\Repository\DocumentRepository;
use App\Services\Document\Repository\FeeRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class DocumentController
{
    public function __construct(private DocumentRepository $documents, private FeeRepository $fees) {}

    public function mine(Request $request)
    {
        return Inertia::render('Resident/Requests', [
            'requests' => $this->documents->forUser($request->user()->id),
            'types' => DocumentRequest::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->verified_at !== null, 403);
        $this->documents->create($request->user()->id, $request->validate([
            'type' => ['required', Rule::in(DocumentRequest::TYPES)],
            'purpose' => 'required|string|max:255',
        ]));

        return back();
    }

    public function pay(Request $request, int $id)
    {
        $request->validate([
            'gcash_ref' => 'required|digits:13|unique:document_requests,gcash_ref',
            'receipt' => 'required|image|max:2048',
        ]);
        $this->documents->pay($request->user()->id, $id, $request->gcash_ref, $request->file('receipt'));

        return back();
    }

    public function index()
    {
        return Inertia::render('Staff/Documents', ['requests' => $this->documents->all(), 'fees' => $this->fees->all()]);
    }

    public function act(Request $request, int $id, string $action)
    {
        $data = $request->validate([
            'fee' => [Rule::requiredIf($action === 'set_fee'), 'numeric', 'min:0', 'max:100000'],
            'remarks' => [Rule::requiredIf(in_array($action, ['reject', 'bad_receipt'])), 'string', 'max:255'],
        ]);
        $this->documents->act($id, $action, $data);

        return back();
    }

    public function receipt(int $id)
    {
        return Storage::disk('s3')->response($this->documents->find($id)->receipt_path);
    }

    public function gcash()
    {
        return Inertia::render('Staff/Gcash');
    }

    public function saveQr(Request $request)
    {
        $request->validate(['qr' => 'required|image|max:2048']);
        Storage::disk('s3')->putFileAs('gcash', $request->file('qr'), 'qr');

        return back();
    }

    public function qr()
    {
        abort_unless(Storage::disk('s3')->exists('gcash/qr'), 404);

        return Storage::disk('s3')->response('gcash/qr');
    }
}
