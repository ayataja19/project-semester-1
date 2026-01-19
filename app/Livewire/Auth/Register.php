<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

#[Layout('layouts.auth')]
class Register extends Component
{
    public $name = 'ayataja';
    public $email = 'bolehaja883@gmail.com';
    public $password = '12345678';
    public $passwordConfirmation = '12345678';
    public $whatsapp = '089521114803'; 

    // VALIDATION
    protected $rules = [
        'name'      => 'required|min:3',
        'email'     => 'required|email|unique:users,email',
        'whatsapp'  => 'required|min:8',
        'password'  => 'required|min:6|same:passwordConfirmation',
    ];

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name'      => $this->name,
            'email'     => $this->email,
            'whatsapp'  => $this->whatsapp, 
            'password'  => Hash::make($this->password),
        ]);

        event(new Registered($user));

        auth()->login($user);

        return redirect('/dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->layout('layouts.auth');
    }
}
