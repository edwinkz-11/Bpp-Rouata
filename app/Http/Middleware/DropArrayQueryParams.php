<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Semua filter dan pencarian di situs ini bernilai tunggal. Parameter berbentuk array
 * (mis. ?q[]=a) hanya datang dari URL yang dimanipulasi dan membuat halaman error 500.
 */
class DropArrayQueryParams
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach ($request->query->all() as $key => $value) {
            if (is_array($value)) {
                $request->query->remove($key);
            }
        }

        return $next($request);
    }
}
