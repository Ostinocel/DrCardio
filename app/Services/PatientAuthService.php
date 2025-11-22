<?php

namespace App\Services;

use App\Mail\PatientActivationCodeMail;
use App\Mail\PatientPasswordResetMail; // ⬅️ IMPORT AJOUTÉ
use App\Models\User;
use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\PatientAuthServiceInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Token;

class PatientAuthService implements PatientAuthServiceInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly OtpRepositoryInterface $otpRepository
    ) {
    }

    public function registerPatient(array $data): array
    {
        $user = $this->userRepository->createPatient($data);

        $code = $this->generateActivationCode();
        $expiresAt = Carbon::now()->addMinutes(15);
        $canal = $data['type_identifiant']; // 'email' ou 'telephone'

        $this->otpRepository->storeActivationCode(
            $user,
            $code,
            $canal,
            $expiresAt,
        );

        Log::info('activation.code.generated', [
            'canal' => $canal,
            'valeur' => $canal === 'email' ? $user->email : $user->telephone,
            'code' => $code,
        ]);

        // Envoyer uniquement par email pour l'instant
        if ($canal === 'email') {
            $this->sendActivationEmail($user, $code, $canal, $expiresAt->toDateTimeString());
        }
        // TODO: Ajouter l'envoi SMS plus tard

        return [
            'user' => $user,
            'expires_at' => $expiresAt->toDateTimeString(),
        ];
    }

    public function activateAccount(string $identifiant, string $code): User
    {
        // $identifiant contient soit email soit telephone
        $user = $this->userRepository->findByIdentifiant($identifiant, false);

        if (!$user) {
            throw ValidationException::withMessages([
                'identifiant' => 'Email ou téléphone introuvable.',
            ]);
        }

        $otp = $this->otpRepository->findValidActivation($user, $code);

        if (!$otp) {
            throw ValidationException::withMessages([
                'code' => 'Code invalide ou expiré.',
            ]);
        }

        $this->userRepository->markAsActive($user);
        $this->otpRepository->markAsUsed($otp);

        return $user;
    }

    public function login(array $credentials): array
    {
        // $credentials['identifiant'] contient soit email soit telephone
        $user = $this->userRepository->findByIdentifiant($credentials['identifiant']);

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identifiant' => ['Email/téléphone ou mot de passe incorrect.'],
            ]);
        }

        $tokenResult = $user->createToken('patient-api-token');
        $token = $tokenResult->getToken();

        $this->userRepository->touchLastConnexion($user);

        return [
            'access_token' => $tokenResult->accessToken,
            'token_type' => 'Bearer',
            'expires_at' => $token?->expires_at?->toDateTimeString(),
            'user' => $user,
        ];
    }

    /**
     * 🔐 MOT DE PASSE OUBLIÉ - Étape 1: Demande de reset
     */
    public function requestPasswordReset(string $identifiant): array
    {
        $user = $this->userRepository->findByIdentifiant($identifiant);

        if (!$user) {
            // Pour la sécurité, on ne révèle pas si l'identifiant existe
            return [
                'message' => 'Si cet identifiant existe, un code de réinitialisation a été envoyé.',
                'expires_at' => Carbon::now()->addMinutes(15)->toDateTimeString(),
            ];
        }

        $code = $this->generateActivationCode();
        $expiresAt = Carbon::now()->addMinutes(15);
        $canal = $user->type_identifiant;

        $this->otpRepository->storeResetCode(
            $user,
            $code,
            $canal,
            $expiresAt,
        );

        Log::info('password.reset.code.generated', [
            'user_id' => $user->id,
            'canal' => $canal,
            'code' => $code,
        ]);

        // Envoyer le code
        if ($canal === 'email') {
            $this->sendResetCodeEmail($user, $code, $expiresAt->toDateTimeString());
        }
        // TODO: Ajouter l'envoi SMS

        return [
            'message' => 'Si cet identifiant existe, un code de réinitialisation a été envoyé.',
            'expires_at' => $expiresAt->toDateTimeString(),
        ];
    }

    /**
     * 🔐 MOT DE PASSE OUBLIÉ - Étape 2: Validation du code
     */
    public function validateResetCode(string $identifiant, string $code): User
    {
        $user = $this->userRepository->findByIdentifiant($identifiant);

        if (!$user) {
            throw ValidationException::withMessages([
                'identifiant' => 'Identifiant introuvable.',
            ]);
        }

        $otp = $this->otpRepository->findValidResetCode($user, $code);

        if (!$otp) {
            throw ValidationException::withMessages([
                'code' => 'Code invalide ou expiré.',
            ]);
        }

        return $user;
    }

    /**
     * 🔐 MOT DE PASSE OUBLIÉ - Étape 3: Réinitialisation du mot de passe
     */
    public function resetPassword(string $identifiant, string $code, string $password): User
    {
        $user = $this->validateResetCode($identifiant, $code);

        // Mettre à jour le mot de passe
        $this->userRepository->updatePassword($user, $password);

        // Marquer le code comme utilisé
        $otp = $this->otpRepository->findValidResetCode($user, $code);
        $this->otpRepository->markAsUsed($otp);

        Log::info('password.reset.successful', [
            'user_id' => $user->id,
        ]);

        return $user;
    }

    private function generateActivationCode(): string
    {
        return (string) Str::upper(Str::random(6));
    }

    private function sendActivationEmail(User $user, string $code, string $canal, string $expiresAt): void
    {
        Mail::to($user->email)
            ->send(new PatientActivationCodeMail(
                $user->name,
                $code,
                $canal,
                $expiresAt,
            ));
    }

    /**
     * 📧 Nouvelle méthode pour l'envoi d'email de reset
     */
    private function sendResetCodeEmail(User $user, string $code, string $expiresAt): void
    {
        Mail::to($user->email)
            ->send(new PatientPasswordResetMail(
                $user->name,
                $code,
                $expiresAt,
            ));
    }
}