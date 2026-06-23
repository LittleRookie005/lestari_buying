<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Membaca locale dari session dan set ke App.
     * Middleware ini harus didaftarkan di group 'web' pada Kernel.php.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Session::get('locale', config('app.locale', 'en'));

        if (in_array($locale, ['en', 'zh', 'id'])) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
