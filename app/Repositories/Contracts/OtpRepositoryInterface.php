<?php

namespace App\Repositories\Contracts;

use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Carbon;

interface OtpRepositoryInterface
{
    public function storeActivationCode(User $user, string $code, string $canal, Carbon $expireAt): Otp;

    public function storeResetCode(User $user, string $code, string $canal, Carbon $expireAt): Otp;

    public function findValidActivation(User $user, string $code): ?Otp;

    public function findValidResetCode(User $user, string $code): ?Otp;

    public function markAsUsed(Otp $otp): void;
}
