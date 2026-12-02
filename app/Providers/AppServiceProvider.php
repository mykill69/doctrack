<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\User;
use App\Models\Group;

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
    // ✅ Loaded ONCE per request. This composer runs for every view, including
    //    every @include'd partial, so without the cache a page with many
    //    partials ran "select * from users" hundreds of times.
    $shared = null;

    View::composer('*', function ($view) use (&$shared) {
        if ($shared === null) {
            try {
                $shared = [
                    'groups' => Schema::hasTable('groups') ? Group::all() : collect(),
                    'users'  => Schema::hasTable('users') ? User::all() : collect(),
                ];
            } catch (\Throwable $e) {
                // DB down / bad credentials / table missing:
                // share empty collections so pages still render;
                // real error stays in laravel.log
                report($e);
                $shared = ['groups' => collect(), 'users' => collect()];
            }
        }

        $view->with($shared);
    });
}
}
