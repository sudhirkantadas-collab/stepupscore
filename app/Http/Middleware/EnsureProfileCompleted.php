<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        // getProfileUrl, getLogoutUrl
        // if ($request->routeIs('filament.auth.profile') || $request->routeIs('filament.auth.logout')) {
        //     return $next($request);
        // }

        // /** @var \App\Models\Consumer $consumer */
        // $consumer = Filament::auth()->user();

        // if ($consumer && ! $consumer->isProfileComplete() && Filament::getCurrentPanel()) {
        //     return redirect()->route(Filament::getCurrentPanel()->getProfileUrl());
        // }

        return $next($request);
    }
}
