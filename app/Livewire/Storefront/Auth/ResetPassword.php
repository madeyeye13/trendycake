<?php

namespace App\Livewire\Storefront\Auth;

use App\Enums\VerificationCodeType;
use App\Models\User;
use App\Services\AuthCodeService;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ResetPassword extends Component
{
    public string $email = '';
    public string $code = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount()
    {
        $this->email = session('password_reset_email', '');
    }

    protected function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function resetPassword()
    {
        $this->validate();

        $result = app(AuthCodeService::class)->verify($this->email, $this->code, VerificationCodeType::PasswordReset);

        if (! $result['valid']) {
            $this->addError('code', $result['message']);
            return;
        }

        $user = User::where('email', $this->email)->first();

        if (! $user) {
            $this->addError('email', 'No account found for this email.');
            return;
        }

        $user->update(['password' => Hash::make($this->password)]);
        session()->forget('password_reset_email');

        $this->dispatch('toast-now', type: 'success', message: 'Password reset successfully. You can now sign in.');

        return $this->redirect(route('login'), navigate: true);
    }

    public function render()
    {
        return view('livewire.storefront.auth.reset-password')->layout('components.layouts.app', [
            'title' => 'Reset Password',
        ]);
    }
}