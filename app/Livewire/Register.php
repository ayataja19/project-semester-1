<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Register extends Component
{

    #[layout('component.layouts.app')]

    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    public function register()
    {
        // 🔹 Validasi input
        $this->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // 🔹 Simpan user baru
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        // 🔹 Login otomatis setelah register
        Auth::login($user);

        // 🔹 Redirect ke dashboard
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.register');
    }
}
