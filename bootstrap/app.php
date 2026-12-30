<?php

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Console\Scheduling\Schedule;
use App\Http\Middleware\ApiAccessMiddleware;
use App\Http\Middleware\LockscreenMiddleware;
use App\Http\Middleware\IsUseLandingMiddleware;
use App\Http\Middleware\HandleFailedTransactions;
use App\Http\Middleware\ApiTokenPrivateMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            '2fa'                   => \PragmaRX\Google2FALaravel\Middleware::class,
            'Lockscreen'            => LockscreenMiddleware::class,
            'IsUseLanding'          => IsUseLandingMiddleware::class,
            'role'                  => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'            => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission'    => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'api_key_check'         => ApiTokenPrivateMiddleware::class,
            'api_access'            => ApiAccessMiddleware::class,
            'api.exception'         => \App\Http\Middleware\ApiExceptionMiddleware::class,
            'handle_failed_tx'      => \App\Http\Middleware\HandleFailedTransactions::class, 
        ]);

        $middleware->group('api', [
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\ForceJsonResponse::class
        ]);

        $middleware->redirectGuestsTo(fn (Request $request) => settings('is_aktifkan_landing') == 'aktif' ? route('landing') : route('auth.login'));
        $middleware->trustProxies('*');

        $middleware->append(HandleFailedTransactions::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('optimize:clear')->hourly()->runInBackground()->evenInMaintenanceMode(); 
        $schedule->command('otp:clean')->daily()->runInBackground()->evenInMaintenanceMode();
        $schedule->command('otpLink:clean')->daily()->runInBackground()->evenInMaintenanceMode();
        // $schedule->command('sti:pull')->everyThreeHours($minutes = 0)->runInBackground()->evenInMaintenanceMode();
        $schedule->command('service:push --tahun=2026')->everyThreeHours($minutes = 0)->runInBackground()->evenInMaintenanceMode();
        // $schedule->command('isb:pull')->everyThreeHours($minutes = 0)->runInBackground()->evenInMaintenanceMode();
        $schedule->command('isb3:pull')->everyThreeHours($minutes = 0)->runInBackground()->evenInMaintenanceMode();
        // $schedule->command('epurchasing:tarik-komponen')->everyThreeHours($minutes = 0)->runInBackground()->evenInMaintenanceMode();
        
        $schedule->command('sync:all-packages')->weekdays()->dailyAt('17:00')->runInBackground()->evenInMaintenanceMode();
        // $schedule->command('app:integrated-service')->daily()->runInBackground()->evenInMaintenanceMode();
        // $schedule->command('sync:spse-kontrak --tahun=2026')->everyThreeHours($minutes = 0)->runInBackground()->evenInMaintenanceMode();
        // $schedule->command('sync:pekerjaan-penyelesaian --tahun=2026')->everyThreeHours($minutes = 0)->runInBackground()->evenInMaintenanceMode();
        
        $schedule->command('paket:subkegiatan-summary')->everyFiveMinutes()->withoutOverlapping()->runInBackground()->evenInMaintenanceMode();

    })
    ->create();
