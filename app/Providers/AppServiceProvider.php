<?php

namespace App\Providers;

use App\Interfaces\BillingInterface;
use App\Services\BillingService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BillingInterface::class, BillingService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
