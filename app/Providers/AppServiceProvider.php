<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use NotificationChannels\WebPush\Events\NotificationFailed;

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
        View::composer(['partials.sidebar', 'partials.header'], function ($view): void {
            $view->with('chatUnreadTotal', Auth::check()
                ? Auth::user()->unreadMessagesCount()
                : 0);
        });

        // Helpful diagnostics when web-push delivery fails (invalid VAPID, expired subscription, etc).
        Event::listen(NotificationFailed::class, function (NotificationFailed $event): void {
            $report = $event->report;

            Log::warning('WebPush notification failed.', [
                'endpoint' => $event->subscription->endpoint,
                'reason' => $report->getReason(),
                'status_code' => $report->getResponse()?->getStatusCode(),
            ]);
        });
    }
}
