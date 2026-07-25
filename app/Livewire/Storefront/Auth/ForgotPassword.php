<?php

namespace App\Livewire\Storefront\Auth;

use App\Enums\VerificationCodeType;
use App\Models\User;
use App\Services\AuthCodeService;
use Livewire\Component;

class ForgotPassword extends Component
{
    public string $email = '';
    public bool $sent = false;

    public function send()
    {
        $this->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $this->email)->first();

        // Always show the same message whether or not the account exists —
        // prevents leaking which emails have accounts (a real security practice)
        if ($user) {
            app(AuthCodeService::class)->generateAndSend($user->email, $user->name, VerificationCodeType::PasswordReset);
        }

        session(['password_reset_email' => $this->email]);
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.storefront.auth.forgot-password')->layout('components.layouts.app', [
            'title' => 'Forgot Password',
        ]);
    }
}