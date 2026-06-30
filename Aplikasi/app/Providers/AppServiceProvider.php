<?php

namespace App\Providers;

use App\Services\MenuBuilder;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view) {
            $user = $view->getData()['ticketUser'] ?? null;
            if (! $user) {
                return;
            }

            $menuData = app(MenuBuilder::class)->buildForUser($user, request());
            $view->with('sidebarMenu', $menuData['items']);
            $view->with('ticketQuickLinks', $menuData['quick_links']);
        });
    }
}
