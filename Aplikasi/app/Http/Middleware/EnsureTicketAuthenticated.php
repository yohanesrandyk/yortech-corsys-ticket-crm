<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTicketAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('ticket_user_id')) {
            return redirect()->route('ticket.login')->with('ticket_error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
