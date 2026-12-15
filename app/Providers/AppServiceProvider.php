<?php

namespace App\Providers;

use App\Http\Controllers\AdminController;
use App\Models\Reservasi;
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
        View::composer('admin.layouts.header', function ($view) {
            $locale = session('admin_locale', 'id');
            app()->setLocale($locale);

            $notif = AdminController::buildNotificationsPayload();
            $inboxCount = Reservasi::where('status_cucian', 'menunggu_konfirmasi')->count();

            $view->with([
                'notifItems' => $notif['items'],
                'notifUnreadCount' => $notif['unread_count'],
                'inboxCount' => $inboxCount,
                'activeLocale' => $locale,
            ]);
        });
    }
}
