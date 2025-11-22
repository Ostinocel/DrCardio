<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function createPatient(array $data): User;

    public function findByIdentifiant(string $identifiant, bool $onlyActive = true): ?User;

    public function markAsActive(User $user): bool;

    public function touchLastConnexion(User $user): void;

    public function updatePassword(User $user, string $password): bool;
}
