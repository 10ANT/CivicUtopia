<?php

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(RouteServiceProvider::HOME, navigate: true);
    }
};
?>

<div style="max-width: 400px; margin: 3rem auto; padding: 2rem; border: 1px solid #ccc; border-radius: 8px; background-color: #fefefe;">
    <h2 style="text-align: center; margin-bottom: 1.5rem;">Register</h2>
    <form wire:submit="register" style="display: flex; flex-direction: column; gap: 1rem;">
        
        <!-- Name -->
        <div>
            <label for="name" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Name</label>
            <input wire:model="name" id="name" type="text" name="name" required autofocus autocomplete="name"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" />
            <div style="color: red; font-size: 0.875rem;">{{ $errors->first('name') }}</div>
        </div>

        <!-- Email -->
        <div>
            <label for="email" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Email</label>
            <input wire:model="email" id="email" type="email" name="email" required autocomplete="username"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" />
            <div style="color: red; font-size: 0.875rem;">{{ $errors->first('email') }}</div>
        </div>

        <!-- Password -->
        <div>
            <label for="password" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Password</label>
            <input wire:model="password" id="password" type="password" name="password" required autocomplete="new-password"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" />
            <div style="color: red; font-size: 0.875rem;">{{ $errors->first('password') }}</div>
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Confirm Password</label>
            <input wire:model="password_confirmation" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;" />
            <div style="color: red; font-size: 0.875rem;">{{ $errors->first('password_confirmation') }}</div>
        </div>

        <!-- Footer -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
            <a href="{{ route('login') }}" wire:navigate
               style="font-size: 0.875rem; color: #555; text-decoration: underline;">Already registered?</a>

            <button type="submit"
                style="padding: 0.5rem 1rem; background-color: #4f46e5; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Register
            </button>
        </div>
    </form>
</div>
