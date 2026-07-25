<?php

namespace App\Livewire\Storefront\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function login()
    {
        $this->validate();

        $throttleKey = Str::lower($this->email) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('email', "Too many attempts. Please try again in {$seconds} seconds.");
            return;
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('email', 'Incorrect email or password. Please try again.');
            return;
        }

        $user = Auth::user();

        if (! $user->email_verified_at) {
            Auth::logout();
            session(['pending_verification_email' => $user->email]);
            $this->dispatch('toast-now', type: 'info', message: 'Please verify your email to continue.');
            return $this->redirect(route('verify-email'), navigate: true);
        }

        RateLimiter::clear($throttleKey);
        request()->session()->regenerate();

        $this->dispatch('toast-now', type: 'success', message: "Welcome back, {$user->name}!");

        return $this->redirect(url('/'), navigate: true);
    }

    public function render()
    {
        return view('livewire.storefront.auth.login')->layout('components.layouts.app', [
            'title' => 'Sign In',
        ]);
    }
}