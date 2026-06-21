<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Services\ContactSubmissionService;
use App\Services\PortfolioSettings;
use App\Services\ProjectImageStorage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PortfolioSettings::class);
        $this->app->singleton(ProjectImageStorage::class);
        $this->app->singleton(ContactSubmissionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('admin.layouts.app', function ($view): void {
            if (auth()->check()) {
                $view->with(
                    'unreadMessagesCount',
                    ContactMessage::query()->where('is_read', false)->count(),
                );
            }
        });
    }
}
