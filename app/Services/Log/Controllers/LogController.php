<?php

namespace App\Services\Log\Controllers;

use App\Services\Log\Repository\LogRepository;
use Inertia\Inertia;

class LogController
{
    public function __construct(private LogRepository $logs) {}

    public function index()
    {
        return Inertia::render('Admin/Logs', ['logs' => $this->logs->latest()]);
    }
}
