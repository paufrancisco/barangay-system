<?php

namespace App\Services\Announcement\Repository;

use App\Services\Announcement\Announcement;

class AnnouncementRepository
{
    public function latest(int $limit = 50)
    {
        return Announcement::latest()->limit($limit)->get(['id', 'title', 'body', 'created_at']);
    }

    public function create(array $data): void
    {
        Announcement::create($data);
    }

    public function delete(int $id): void
    {
        Announcement::findOrFail($id)->delete();
    }
}
