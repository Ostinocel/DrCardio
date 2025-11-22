<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type_identifiant' => 'required|in:email,telephone',
            'email' => 'required_if:type_identifiant,email|nullable|email|unique:users,email',
            'telephone' => 'required_if:type_identifiant,telephone|nullable|string|unique:users,telephone',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge([
                'email' => strtolower($this->input('email')),
            ]);
        }

      
    }
    public function messages(): array
    {
        return [
            'type_identifiant.required' => 'Le type d\'identifiant est obligatoire.',
            'type_identifiant.in' => 'Le type d\'identifiant doit être "email" ou "telephone".',
            'email.required_if' => 'L\'email est requis quand le type d\'identifiant est email.',
            'telephone.required_if' => 'Le téléphone est requis quand le type d\'identifiant est téléphone.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
        ];
    }
}

