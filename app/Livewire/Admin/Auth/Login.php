<?php

namespace App\Livewire\Admin\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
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
        $this->addError('email', "Too many login attempts. Please try again in {$seconds} seconds.");
        return;
    }

    if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
        RateLimiter::hit($throttleKey, 60);
        $this->addError('email', 'These credentials do not match our records.');
        return;
    }

    if (! Auth::user()->hasAnyRole(['super-admin', 'admin', 'staff'])) {
        Auth::logout();
        $this->addError('email', 'This account does not have admin access.');
        return;
    }

    RateLimiter::clear($throttleKey);
    request()->session()->regenerate();

    session()->flash('toast', [
        'type' => 'success',
        'message' => 'Welcome back, ' . Auth::user()->name . '!',
    ]);

    return redirect()->route('admin.dashboard');
}

    #[Layout('components.layouts.admin-auth')]
    public function render()
    {
        return view('livewire.admin.auth.login');
    }
}