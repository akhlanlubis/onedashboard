<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Connection;
use PDO;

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
    // public function boot(): void
    // {
    //     Schema::defaultStringLength(191);
    // }
    public function boot(): void
    {
        DB::extend('firebird', function ($config, $name) {
            $dsn = "firebird:dbname={$config['database']};charset={$config['charset']}";
            $pdo = new PDO(
                $dsn,
                $config['username'],
                $config['password']
            );
            return new Connection($pdo, $config['database'], $config['prefix'] ?? '', $config);
        });
    }

}
