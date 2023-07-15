<?php

namespace App\Providers;

use Faker\Core\Color;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Nette\Utils\Paginator as UtilsPaginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrapFour();
        // Paginator::useBootstrapFive();
        // UtilsPaginator::__callStatic("fisrt",);
    }
}
