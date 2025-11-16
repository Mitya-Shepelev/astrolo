<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/website.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware stack
        $middleware->use([
            \App\Http\Middleware\TrustProxies::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
            \App\Http\Middleware\TrimStrings::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);

        // Web middleware group
        $middleware->web(append: [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
        ]);

        // API middleware group
        $middleware->api(prepend: [
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // Middleware aliases
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'signed' => \App\Http\Middleware\ValidateSignature::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withSchedule(function ($schedule) {
        // Migrated from Console\Kernel schedule() method
        $schedule->command('puja:send-reminders');

        // Daily horoscope generation every day at 12:10 AM
        $schedule->call(function () {
            $controller = new \App\Http\Controllers\Admin\HoroscopeController();
            $controller->generateDailyHorscope();
        })->name('generate-daily-horoscope')->dailyAt('00:10')->withoutOverlapping();

        // Weekly horoscope generation every Monday at 12:30 AM
        $schedule->call(function () {
            $controller = new \App\Http\Controllers\Admin\HoroscopeController();
            $controller->generateWeeklyHorscope();
        })->name('generate-weekly-horoscope')->weeklyOn(1, '00:30')->withoutOverlapping();

        // Yearly horoscope generation every January 1st at 1:00 AM
        $schedule->call(function () {
            $controller = new \App\Http\Controllers\Admin\HoroscopeController();
            $controller->generateYearlyHorscope();
        })->name('generate-yearly-horoscope')->yearlyOn(1, 1, '01:00')->withoutOverlapping();

        // Scheduled notifications cron
        $schedule->command('notifications:send-scheduled')->everyMinute()->withoutOverlapping();
        $schedule->command('call-chat:delete')->everyFiveMinutes()->withoutOverlapping();
        $schedule->command('reset:astro-free-paid')->daily()->withoutOverlapping();
    })
    ->create();
