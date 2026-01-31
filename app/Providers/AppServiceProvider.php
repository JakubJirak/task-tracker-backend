<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\ProjectTask;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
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
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        // Scoped binding for project tasks
        Route::bind('task', function ($value) {
            $project = request()->route('project');
            if ($project) {
                $projectId = is_object($project) ? $project->id : $project;
                return ProjectTask::where('id', $value)
                    ->where('project_id', $projectId)
                    ->firstOrFail();
            }
            return ProjectTask::findOrFail($value);
        });
    }
}
