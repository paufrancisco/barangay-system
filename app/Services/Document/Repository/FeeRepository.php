<?php

namespace App\Services\Document\Repository;

use App\Services\Document\DocumentFee;

class FeeRepository
{
    public function all()
    {
        return DocumentFee::pluck('amount', 'type');
    }

    public function save(array $fees): void
    {
        foreach ($fees as $type => $amount) {
            if ($amount === null) {
                DocumentFee::where('type', $type)->delete();
                continue;
            }

            DocumentFee::updateOrCreate(['type' => $type], ['amount' => $amount]);
        }
    }
}
