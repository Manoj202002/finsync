<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class HandleFinancialYear
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Client module
        if ($request->routeIs('client.*')) {
			
            if (!Session::has('fin_year')) {

                // Calculate current financial year
                $year  = now()->year;
                $month = now()->month;

                if ($month >= 4) {
                    $financialYear = $year . ' - ' . substr(($year + 1), -2);
                } else {
                    $financialYear = ($year - 1) . ' - ' . substr($year, -2);;
                }

                Session::put('fin_year', $financialYear);
			}

        } else {
            // Not client module → clear session if exists
            if (Session::has('fin_year')) {
                Session::forget('fin_year');
            }
        }

        return $next($request);
    }
}
