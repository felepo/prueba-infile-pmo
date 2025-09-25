<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.auth')]
class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => [
                'required',                 // requerido
                'string',                   // cadena de texto
                'confirmed',                // que sea confirmada
                'max:16',                   // maximo 16 caracteres
                Password::min(8)            // minimo 8 caracteres
                    ->letters()             // debe contener al menos una letra
                    ->mixedCase()           // debe contener mayúsculas y minúsculas
                    ->numbers()             // debe contener al menos un número
                    ->symbols()             // requiere al menos un símbolo especial
            ],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Debes ingresar un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'password.max' => 'La contraseña no puede superar los :max caracteres.',
            'password.letters' => 'La contraseña no puede superar los :max caracteres.',
            'password.mixed' => 'La contraseña debe contener mayúsculas y minúsculas.',
            'password.numbers' => 'La contraseña debe contener al menos un número.',
            'password.symbols' => 'La contraseña requiere al menos un símbolo especial.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('home', absolute: false), navigate: false);
    }

    public function generatePassword()
    {
        $length = 16;

        // Defining the characters pools
        $uppers = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowers = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $specials = '!@#$%^&*()_+-=[]{}|;:,.<>?';
        $pool = $uppers . $lowers . $numbers . $specials;

        // Ensure to use at least one character of each pool
        $temporaryPassword = $uppers[random_int(0, strlen($uppers)-1)]
                            . $lowers[random_int(0, strlen($lowers)-1)]
                            . $numbers[random_int(0, strlen($numbers)-1)]
                            . $specials[random_int(0, strlen($specials)-1)];

        // Fill the other characters with more random characters from the general pool
        for ($i = strlen($temporaryPassword); $i < $length; $i++ ) {
            $temporaryPassword .= $pool[random_int(0, strlen($pool)-1)];
        }

        // Mix the password generated and asign it to the password attribute and the confirmation
        $this->password = $this->password_confirmation = str_shuffle($temporaryPassword);
    }
}
