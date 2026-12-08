<?php

namespace NetworkRailBusinessSystems\ActivityLog;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use NetworkRailBusinessSystems\ActivityLog\Interfaces\Actioned;
use NetworkRailBusinessSystems\ActivityLog\Interfaces\Actioner;

class ActivityLogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/govuk-activity-log.php',
            'govuk-activity-log',
        );
    }

    public function boot(): void
    {
        $this->bootPublishes();
        $this->bootRoutes();
        $this->bootViews();
    }

    protected function bootPublishes(): void
    {
        $template = config('govuk-activity-log.template') ?? 'govuk';

        $this->publishes([
            __DIR__ . '/govuk-activity-log.php' => config_path('govuk-activity-log.php'),
        ], 'govuk-activity-log');

        $this->publishes([
            __DIR__ . '/Views/' . $template => resource_path('views/vendor/govuk-activity-log'),
        ], 'govuk-activity-log-views');
    }

    protected function bootRoutes(): void
    {
        /** @param class-string<Actioner> $model */
        Route::macro('activityLogActioner', function (string $model) {
            Route::get('/{id}/actions', [
                'as' => 'actions',
                'uses' => ActivityController::class . '@actions',
            ])
                ->defaults('class', $model);
        });

        /** @param class-string<Actioned> $model */
        Route::macro('activityLogActioned', function (string $model) {
            Route::get('/{id}/activities', [
                'as' => 'activities',
                'uses' => ActivityController::class . '@activities',
            ])
                ->defaults('class', $model);
        });
    }

    protected function bootViews(): void
    {
        $template = config('govuk-activity-log.template') ?? 'govuk';
        $path = __DIR__ . '/Views/' . $template;

        $this->loadViewsFrom(
            $path,
            'govuk-activity-log',
        );
    }
}
