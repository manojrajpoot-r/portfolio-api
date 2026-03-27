<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Repositories\ProjectRepository;
use App\Repositories\Interfaces\SkillRepositoryInterface;
use App\Repositories\SkillRepository;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\Repositories\ExperienceRepository;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProjectRepositoryInterface::class,
            ProjectRepository::class,
        );

        $this->app->bind(
            SkillRepositoryInterface::class,
            SkillRepository::class
        );

        $this->app->bind(
            ExperienceRepositoryInterface::class,
            ExperienceRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}