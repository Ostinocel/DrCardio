<?php

namespace App\Repositories;

use App\Models\Otp;
use App\Models\User;
use App\Repositories\Contracts\OtpRepositoryInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class OtpRepository implements OtpRepositoryInterface
{
    public function storeActivationCode(User $user, string $code, string $canal, Carbon $expireAt): Otp
    {
        return Otp::create([
            'id' => Str::uuid()->toString(),
            'user_id' => $user->id,
            'code' => $code,
            'type' => 'activation',
            'canal' => $canal,
            'expire_at' => $expireAt,
        ]);
    }

    /**
     * 🔐 NOUVEAU: Stocker un code pour la réinitialisation de mot de passe
     */
    public function storeResetCode(User $user, string $code, string $canal, Carbon $expireAt): Otp
    {
        return Otp::create([
            'id' => Str::uuid()->toString(),
            'user_id' => $user->id,
            'code' => $code,
            'type' => 'reset_mot_de_passe', 
            'canal' => $canal,
            'expire_at' => $expireAt,
        ]);
    }

    public function findValidActivation(User $user, string $code): ?Otp
    {
        return Otp::query()
            ->where('user_id', $user->id)
            ->where('code', $code)
            ->where('type', 'activation')
            ->where('used', false)
            ->where('expire_at', '>=', Carbon::now())
            ->first();
    }

    /**
     * 🔐 NOUVEAU: Trouver un code de reset valide
     */
    public function findValidResetCode(User $user, string $code): ?Otp
    {
        return Otp::query()
            ->where('user_id', $user->id)
            ->where('code', $code)
            ->where('type', 'reset_mot_de_passe') 
            ->where('used', false)
            ->where('expire_at', '>=', Carbon::now())
            ->first();
    }

    public function markAsUsed(Otp $otp): void
    {
        $otp->update([
            'used' => true,
            'used_at' => Carbon::now(),
        ]);
    }
}