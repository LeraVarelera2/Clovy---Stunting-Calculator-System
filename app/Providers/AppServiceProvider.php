<?php

namespace App\Providers;

use App\Repositories\PemeriksaanRepository;
use App\Repositories\PemeriksaanRepositoryInterface;
use App\Repositories\BalitaRepository;
use App\Repositories\BalitaRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            BalitaRepositoryInterface::class,
            BalitaRepository::class
        );

        $this->app->bind(
            PemeriksaanRepositoryInterface::class,
            PemeriksaanRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
