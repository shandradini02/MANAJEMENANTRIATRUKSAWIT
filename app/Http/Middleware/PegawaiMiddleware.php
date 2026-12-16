<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PegawaiMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (!$request->user()) {

            return redirect()
                ->route('login');
        }


        if ($request->user()->role !== 'pegawai') {

            abort(403);
        }


        return $next($request);
    }
}
