<?php

namespace App\Livewire\Admin\Auth;

use App\Enums\VerificationCodeType;
use App\Models\User;
use App\Services\AuthCodeService;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ForgotPassword extends Component
{
    public string $email = '';
    public bool $sent = false;

    public function send()
    {
        $this->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $this->email)->whereHas('roles')->first();

        if ($user) {
            app(AuthCodeService::class)->generateAndSend($user->email, $user->name, VerificationCodeType::PasswordReset);
        }

        session(['admin_password_reset_email' => $this->email]);
        $this->sent = true;
    }

    #[Layout('components.layouts.admin-auth')]
    public function render()
    {
        return view('livewire.admin.auth.forgot-password');
    }
}