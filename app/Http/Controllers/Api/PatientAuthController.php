<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ActivatePatientRequest;
use App\Http\Requests\Api\LoginPatientRequest;
use App\Http\Requests\Api\RegisterPatientRequest;
use App\Http\Requests\Api\RequestPasswordResetRequest;
use App\Http\Requests\Api\ResetPasswordRequest;
use App\Http\Requests\Api\ValidateResetCodeRequest;
use App\Services\Contracts\PatientAuthServiceInterface;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class PatientAuthController extends Controller
{
    public function __construct(private PatientAuthServiceInterface $patientAuthService)
    {
    }

    public function register(RegisterPatientRequest $request): JsonResponse
    {
        $payload = $request->validated();
        $result = $this->patientAuthService->registerPatient($payload);

        return response()->json([
            'message' => 'Compte patient cree. Un code d\'activation a ete genere et envoye par le canal selectionne.',
            'expires_at' => $result['expires_at'],
        ], 201);
    }

    public function activate(ActivatePatientRequest $request): JsonResponse
    {
        $this->patientAuthService->activateAccount(
            $request->input('identifiant'),
            $request->input('code'),
        );

        return response()->json([
            'message' => 'Compte active avec succes. Vous pouvez maintenant vous connecter.',
        ]);
    }

    public function login(LoginPatientRequest $request): JsonResponse
    {
        $payload = $this->patientAuthService->login($request->validated());

        return response()->json($payload);
    }

    public function requestPasswordReset(RequestPasswordResetRequest $request)
{
    $result = $this->patientAuthService->requestPasswordReset($request->identifiant);
    
    return response()->json($result);
}

public function validateResetCode(ValidateResetCodeRequest $request)
{
    $user = $this->patientAuthService->validateResetCode(
        $request->identifiant, 
        $request->code
    );
    
    return response()->json([
        'message' => 'Code validé avec succès.',
        'user' => new UserResource($user)
    ]);
}

public function resetPassword(ResetPasswordRequest $request)
{
    $user = $this->patientAuthService->resetPassword(
        $request->identifiant,
        $request->code, 
        $request->password
    );
    
    return response()->json([
        'message' => 'Mot de passe réinitialisé avec succès.',
        'user' => new UserResource($user)
    ]);
}

}
