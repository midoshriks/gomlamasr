<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class SwitchDatabaseConnection
{
    public function handle($request, Closure $next)
    {
        $host = $request->getHost(); // e.g. app1.example.com
        $dbParam = $request->query('db') ?? $request->route('db');

        // --- Switch database ---
        if (str_contains($dbParam, 'uat')) {
            Config::set('database.default', 'mysql_uat');
            Config::set('app.upload_url', config('uploads.staging'));
        } elseif (str_contains($dbParam, 'pro')) {
            Config::set('database.default', 'mysql_pro');
            Config::set('app.upload_url', config('uploads.production'));
        } else {
            Config::set('database.default', 'mysql');
            Config::set('app.upload_url', config('uploads.production'));
        }

        

        // Reconnect to apply new config
        DB::reconnect();

        return $next($request);
    }
}
