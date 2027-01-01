<?php

namespace App\Services\Contact\Repository;

use App\Services\Contact\ContactMessage;

class ContactRepository
{
    public function latest(int $limit = 100)
    {
        return ContactMessage::latest()->orderByDesc('id')->limit($limit)->get();
    }

    public function create(array $data): void
    {
        ContactMessage::create($data);
    }

    public function markRead(int $id): void
    {
        ContactMessage::findOrFail($id)->update(['read_at' => now()]);
    }
}
