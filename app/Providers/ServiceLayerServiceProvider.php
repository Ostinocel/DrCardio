<?php

namespace App\Providers;

use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\OtpRepository;
use App\Repositories\UserRepository;
use App\Services\Contracts\PatientAuthServiceInterface;
use App\Services\PatientAuthService;
use Illuminate\Support\ServiceProvider;

class ServiceLayerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(OtpRepositoryInterface::class, OtpRepository::class);
        $this->app->bind(PatientAuthServiceInterface::class, PatientAuthService::class);
    }
}
