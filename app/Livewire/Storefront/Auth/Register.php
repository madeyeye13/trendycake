<?php

namespace App\Livewire\Storefront\Auth;

use App\Enums\VerificationCodeType;
use App\Models\User;
use App\Services\AuthCodeService;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $agreeToTerms = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'agreeToTerms' => ['accepted'],
        ];
    }

    protected function messages(): array
    {
        return [
            'agreeToTerms.accepted' => 'You must agree to the Terms & Conditions to create an account.',
            'email.unique' => 'An account with this email already exists.',
        ];
    }

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        app(AuthCodeService::class)->generateAndSend($user->email, $user->name, VerificationCodeType::EmailVerification);

        session(['pending_verification_email' => $user->email]);

        $this->dispatch('toast-now', type: 'success', message: 'Account created! Check your email for a verification code.');

        return $this->redirect(route('verify-email'), navigate: true);
    }

    public function render()
    {
        return view('livewire.storefront.auth.register')->layout('components.layouts.app', [
            'title' => 'Create Account',
        ]);
    }
}