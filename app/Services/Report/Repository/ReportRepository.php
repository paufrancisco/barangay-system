<?php

namespace App\Services\Report\Repository;

use App\Services\Blotter\Blotter;
use App\Services\Document\DocumentRequest;

class ReportRepository
{
    private const PAID = ['Processing', 'Ready for Pickup', 'Released'];

    public function documentsByStatus()
    {
        return DocumentRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    }

    public function blottersByStatus()
    {
        return Blotter::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    }

    public function collectedFees(): float
    {
        return (float) DocumentRequest::whereIn('status', self::PAID)->sum('fee');
    }
}
