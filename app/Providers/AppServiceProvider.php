<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\ProjectTask;
use App\Models\Task;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        Route::bind('task', function (string $value): ProjectTask|Task {
            $project = request()->route('project');
            if ($project !== null) {
                // This is a nested route like /projects/{project}/tasks/{task}
                $projectId = is_object($project) ? $project->id : $project;

                return ProjectTask::where('id', $value)
                    ->where('project_id', $projectId)
                    ->firstOrFail();
            }

            // This is a standalone route like /tasks/{task}
            return Task::findOrFail($value);
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(200)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
