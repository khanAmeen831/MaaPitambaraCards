<?php

namespace App\Providers;

use App\Repositories\AboutPageRepository;
use App\Repositories\ContactPageRepository;
use App\Repositories\Customer\CatalogRepository;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer('components.layouts.customer', function (ViewInstance $view): void {
            $view->with([
                'footerContact' => app(ContactPageRepository::class)->get(),
                'footerCategories' => app(CatalogRepository::class)->categories(),
                'footerMissionDescription' => app(AboutPageRepository::class)->get()->content['mission_description'],
            ]);
        });
    }
}
