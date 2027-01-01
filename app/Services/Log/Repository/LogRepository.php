<?php

namespace App\Services\Log\Repository;

use App\Services\Log\ActivityLog;

class LogRepository
{
    public function record(int $userId, string $action): void
    {
        ActivityLog::create(['user_id' => $userId, 'action' => $action]);
    }

    public function latest()
    {
        return ActivityLog::with('user:id,name')->latest('id')->limit(100)->get();
    }
}
