<?php

namespace App\Services\Blotter;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Blotter extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
