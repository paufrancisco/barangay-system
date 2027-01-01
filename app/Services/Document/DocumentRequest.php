<?php

namespace App\Services\Document;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class DocumentRequest extends Model
{
    public const TYPES = ['Barangay Clearance', 'Certificate of Residency', 'Certificate of Indigency', 'Business Clearance', 'Liquor Permit', 'Signboard Permit'];

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
