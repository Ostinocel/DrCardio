<?php

namespace App\Services\Contracts;

use App\Models\User;

interface PatientAuthServiceInterface
{
    public function registerPatient(array $data): array;

    public function activateAccount(string $identifiant, string $code): User;

    public function login(array $credentials): array;



    public function requestPasswordReset(string $identifiant): array;

    public function validateResetCode(string $identifiant, string $code): User;

    public function resetPassword(string $identifiant, string $code, string $password): User;
}
