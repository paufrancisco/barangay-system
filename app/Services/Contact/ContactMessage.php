<?php

namespace App\Services\Contact;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'contact', 'message', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];
}
