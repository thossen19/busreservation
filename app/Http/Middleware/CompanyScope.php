<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CompanyScope
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->company_id) {
            $request->merge(['company_id' => auth()->user()->company_id]);
        }

        return $next($request);
    }
}
