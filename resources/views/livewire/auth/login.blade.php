<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Ingresa a tu cuenta')" :description="__('Ingresa tu correo electrónico y contraseña')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="login" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('Dirección de correo electrónico')"
            type="email"
            required
            autofocus
            autocomplete="email"
            placeholder="correo@ejemplo.com"
        />

        <!-- Password -->
        <div class="relative">
            <flux:input
                wire:model="password"
                :label="__('Contraseña')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('Contraseña')"
                viewable
            />

            @if (Route::has('password.request'))
                <flux:link class="absolute end-0 top-0 text-sm" :href="route('password.request')" wire:navigate>
                    {{ __('¿Olvidaste tu contraseña?') }}
                </flux:link>
            @endif
        </div>

        <!-- Remember Me -->
        <flux:checkbox wire:model="remember" :label="__('Recuérdame')" />

        <!-- Google Login Button -->
        <a
            href="{{ route('google.login') }}"
            class="flex items-center justify-center gap-2 w-full bg-red-800 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-200"
        >
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                <path fill="#4285F4" d="M24 9.5c3.54 0 6.71 1.23 9.21 3.59l6.85-6.85C35.44 2.71 30.15 0 24 0 14.62 0 6.51 5.89 2.55 14.22l7.98 6.19C12.48 14.21 17.74 9.5 24 9.5z"/>
                <path fill="#34A853" d="M46.13 24.5c0-1.54-.14-3.02-.41-4.45H24v8.41h12.49c-.54 2.77-2.17 5.12-4.65 6.7l7.25 5.63c4.25-3.92 6.99-9.71 6.99-16.29z"/>
                <path fill="#FBBC05" d="M10.53 28.41a14.5 14.5 0 0 1 0-8.82l-7.98-6.19C.9 16.32 0 20.06 0 24c0 3.94.9 7.68 2.55 10.59l7.98-6.18z"/>
                <path fill="#EA4335" d="M24 48c6.15 0 11.34-2.02 15.12-5.48l-7.25-5.63c-2.02 1.35-4.61 2.14-7.87 2.14-6.26 0-11.52-4.71-13.47-11.09l-7.98 6.18C6.51 42.11 14.62 48 24 48z"/>
            </svg>
            <span>Iniciar sesión con Google</span>
        </a>

        <div class="flex items-center justify-end">
            <flux:button variant="primary" type="submit" class="w-full">{{ __('Ingresar') }}</flux:button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('¿No tienes una cuenta?') }}</span>
            <flux:link :href="route('register')" wire:navigate>{{ __('Regístrate') }}</flux:link>
        </div>
    @endif
</div>
