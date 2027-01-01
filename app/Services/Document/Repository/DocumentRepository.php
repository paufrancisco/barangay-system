<?php

namespace App\Services\Document\Repository;

use App\Services\Document\DocumentRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class DocumentRepository
{
    private const ALLOWED = [
        'set_fee' => ['Pending'],
        'reject' => ['Pending'],
        'paid' => ['For Payment', 'Payment Verification'],
        'bad_receipt' => ['Payment Verification'],
        'ready' => ['Processing'],
        'release' => ['Ready for Pickup'],
    ];

    public function forUser(int $userId)
    {
        return DocumentRequest::where('user_id', $userId)->latest()->get();
    }

    public function all()
    {
        return DocumentRequest::with('user:id,name,address')->latest()->get();
    }

    public function find(int $id): DocumentRequest
    {
        return DocumentRequest::findOrFail($id);
    }

    public function create(int $userId, array $data): void
    {
        DocumentRequest::create([...$data, 'user_id' => $userId, 'reference' => 'SAL-'.Str::upper(Str::random(8))]);
    }

    public function pay(int $userId, int $id, string $gcashRef, UploadedFile $receipt): void
    {
        $document = DocumentRequest::where('user_id', $userId)->where('status', 'For Payment')->findOrFail($id);
        $document->update([
            'gcash_ref' => $gcashRef,
            'receipt_path' => $receipt->store('receipts', 's3'),
            'status' => 'Payment Verification',
            'remarks' => null,
        ]);
    }

    public function act(int $id, string $action, array $data): void
    {
        $document = $this->find($id);
        abort_unless(in_array($document->status, self::ALLOWED[$action] ?? []), 422);

        $document->update(match ($action) {
            'set_fee' => ['fee' => $data['fee'], 'status' => $data['fee'] > 0 ? 'For Payment' : 'Processing'],
            'reject' => ['status' => 'Rejected', 'remarks' => $data['remarks']],
            'paid' => ['status' => 'Processing'],
            'bad_receipt' => ['status' => 'For Payment', 'remarks' => $data['remarks'], 'gcash_ref' => null],
            'ready' => ['status' => 'Ready for Pickup'],
            'release' => ['status' => 'Released'],
        });
    }
}
