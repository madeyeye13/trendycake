<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class ThemeToggle extends Component
{
    public string $theme;

    public function mount()
    {
        $this->theme = request()->cookie('admin_theme', 'dark');
    }

    public function setTheme(string $theme)
    {
        $this->theme = $theme;
        Cookie::queue('admin_theme', $theme, 60 * 24 * 365);
    }

    public function render()
    {
        return view('livewire.admin.theme-toggle');
    }
}