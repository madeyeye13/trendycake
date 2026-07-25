<?php

namespace App\Livewire\Storefront\Auth;

use App\Enums\VerificationCodeType;
use App\Models\User;
use App\Services\AuthCodeService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;

class VerifyEmail extends Component
{
    public string $email = '';
    public string $code = '';

    public int $resendCooldown = 0;

    public function mount()
    {
        $this->email = session('pending_verification_email', '');

        if (! $this->email) {
            $this->redirect(route('register'), navigate: true);
        }
    }

    public function verify()
    {
        $this->validate(['code' => ['required', 'digits:6']]);

        $result = app(AuthCodeService::class)->verify($this->email, $this->code, VerificationCodeType::EmailVerification);

        if (! $result['valid']) {
            $this->addError('code', $result['message']);
            return;
        }

        $user = User::where('email', $this->email)->first();
        $user->update(['email_verified_at' => now()]);

        Mail::to($user->email)->queue(new WelcomeEmail($user));

        Auth::login($user);
        session()->forget('pending_verification_email');

        $this->dispatch('toast-now', type: 'success', message: 'Email verified! Welcome to Trendy Cake Affairs.');

        return $this->redirect(url('/'), navigate: true);
    }

    public function resend()
    {
        if ($this->resendCooldown > 0) {
            return;
        }

        $user = User::where('email', $this->email)->first();

        if ($user) {
            app(AuthCodeService::class)->generateAndSend($user->email, $user->name, VerificationCodeType::EmailVerification);
            $this->dispatch('toast-now', type: 'success', message: 'A new code has been sent.');
            $this->resendCooldown = 30;
        }
    }

    public function render()
    {
        return view('livewire.storefront.auth.verify-email')->layout('components.layouts.app', [
            'title' => 'Verify Your Email',
        ]);
    }
}