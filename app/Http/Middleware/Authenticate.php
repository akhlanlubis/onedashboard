<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            session()->flash('expired', 'Sesi kamu sudah berakhir, silakan login kembali.');
            return route('login');
        }
    }
}
