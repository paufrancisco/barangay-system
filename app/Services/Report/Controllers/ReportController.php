<?php

namespace App\Services\Report\Controllers;

use App\Services\Report\Repository\ReportRepository;
use Inertia\Inertia;

class ReportController
{
    public function __construct(private ReportRepository $reports) {}

    public function index()
    {
        return Inertia::render('Admin/Reports', [
            'documents' => $this->reports->documentsByStatus(),
            'blotters' => $this->reports->blottersByStatus(),
            'collected' => $this->reports->collectedFees(),
        ]);
    }
}
