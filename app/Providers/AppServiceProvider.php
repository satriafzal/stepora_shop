<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Automatically clean up an orphaned public/hot file if Vite dev server is not running,
        // preventing blank white screens and connection timeouts when only `php artisan serve` is active.
        $hotFile = public_path('hot');
        if (is_file($hotFile)) {
            $hotUrl = trim((string) @file_get_contents($hotFile));
            $parsed = parse_url($hotUrl);
            $host = $parsed['host'] ?? '127.0.0.1';
            $port = $parsed['port'] ?? 5173;

            $connection = @fsockopen($host, (int) $port, $errno, $errstr, 0.08);
            if (is_resource($connection)) {
                fclose($connection);
            } elseif (is_file(public_path('build/manifest.json'))) {
                @unlink($hotFile);
            }
        }
    }
}
