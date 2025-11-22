<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    public function createPatient(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'telephone' => $data['telephone'] ?? null,
            'password' => Hash::make($data['password']),
            'type_utilisateur' => 'patient',
            'type_identifiant' => $data['type_identifiant'],
            'is_active' => false,
        ]);
    }

        public function findByIdentifiant(string $identifiant, bool $onlyActive = true): ?User
    {
        $query = User::where('type_utilisateur', 'patient') 
            ->where(function ($query) use ($identifiant) {
                $query->where('email', $identifiant)
                      ->orWhere('telephone', $identifiant);
            });

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        return $query->first();
    }

    public function markAsActive(User $user): bool
    {
        return $user->update([
            'is_active' => true,
            'activated_at' => Carbon::now(),
        ]);
    }

    public function touchLastConnexion(User $user): void
    {
        $user->update([
            'last_connexion_at' => Carbon::now(),
            'tentatives_connexion' => 0,
        ]);
    }

    public function updatePassword(User $user, string $password): bool
{
    return $user->update([
        'password' => Hash::make($password),
    ]);
}
}
