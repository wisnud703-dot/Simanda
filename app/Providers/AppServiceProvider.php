<?php

namespace App\Providers;

use App\Models\ProfilDesa;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::useTailwind();

        View::composer('*', function ($view): void {
            static $profilDesa = null;
            if ($profilDesa === null) {
                try {
                    if (Schema::hasTable('profil_desas')) {
                        $profilDesa = ProfilDesa::first();
                    }
                } catch (\Throwable) {
                    $profilDesa = null;
                }
            }
            $view->with('profilDesa', $profilDesa);
        });
    }
}
