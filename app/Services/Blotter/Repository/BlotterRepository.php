<?php

namespace App\Services\Blotter\Repository;

use App\Services\Blotter\Blotter;
use Illuminate\Support\Str;

class BlotterRepository
{
    private const ALLOWED = [
        'Submitted' => ['Under Review', 'Dismissed'],
        'Under Review' => ['Scheduled for Hearing', 'Dismissed'],
        'Scheduled for Hearing' => ['Scheduled for Hearing', 'Settled', 'Escalated', 'Dismissed'],
    ];

    public function forUser(int $userId)
    {
        return Blotter::where('user_id', $userId)->latest()->get();
    }

    public function all()
    {
        return Blotter::with('user:id,name,address,contact_number')->latest()->get();
    }

    public function create(int $userId, array $data): void
    {
        Blotter::create([...$data, 'user_id' => $userId, 'reference' => 'BLT-'.Str::upper(Str::random(8))]);
    }

    public function update(int $id, array $data): void
    {
        $blotter = Blotter::findOrFail($id);
        abort_unless(in_array($data['status'], self::ALLOWED[$blotter->status] ?? []), 422);
        $blotter->update($data);
    }
}
