<?php

namespace App\Http\Middleware;

use App\Services\Log\Repository\LogRepository;
use Closure;
use Illuminate\Http\Request;

class LogActivity
{
    private const LABELS = [
        'POST staff' => 'Added staff account',
        'DELETE staff/{id}' => 'Removed staff account',
        'POST fees' => 'Updated document fees',
        'POST residents/{id}/approve' => 'Approved resident ID',
        'POST residents/{id}/reject' => 'Rejected resident ID',
        'POST documents/{id}/{action}' => 'Updated document request',
        'POST gcash' => 'Updated GCash QR',
        'POST blotter-cases/{id}' => 'Updated blotter case',
        'POST announcements' => 'Posted announcement',
        'DELETE announcements/{id}' => 'Deleted announcement',
        'POST messages/{id}/read' => 'Read contact message',
    ];

    public function __construct(private LogRepository $logs) {}

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $response = $next($request);

        $failed = $response->getStatusCode() >= 400 || in_array('errors', $request->session()->get('_flash.new', []));
        $key = $request->method().' '.$request->route()?->uri();

        if (! $failed && isset(self::LABELS[$key]) && in_array($user?->role, ['admin', 'staff'])) {
            $details = array_filter([
                $request->route('id') ? '#'.$request->route('id') : null,
                $request->route('action') ? '('.$request->route('action').')' : null,
            ]);
            $this->logs->record($user->id, implode(' ', [self::LABELS[$key], ...$details]));
        }

        return $response;
    }
}
