<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'user' => $request->user() ? [...$request->user()->only('name', 'role', 'verified_at'), 'id_uploaded' => (bool) $request->user()->id_path] : null,
        ];
    }
}
