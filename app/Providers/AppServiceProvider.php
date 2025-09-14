<?php

namespace App\Providers;

use App\Services\LineService;
use App\Services\TwseService;
use App\Services\WebhookService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    // 註冊方式是 singleton()，代表：
    // 1.整個 request 中只會有一個實例（效能好、狀態一致）。
    // 2.Controller 或其他 Service 想用這些服務時，只要依賴注入，不用自己 new。
    // 3.程式更符合 依賴反轉原則 (DIP)，讓專案更容易維護。
        $this->app->singleton(TwseService::class);
        $this->app->singleton(LineService::class);
        $this->app->singleton(WebhookService::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
