 <div class="flex flex-col gap-6">
    <x-auth-header :title="__('Contraseña Olvidada')" :description="__('Ingresa tu dirección de correo electrónico para recibir un enlace de restablecimiento de contraseña')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('Dirección de correo electrónico')"
            type="email"
            required
            autofocus
            placeholder="correo@ejemplo.com"
        />

        <flux:button variant="primary" type="submit" class="w-full">{{ __('Generar enlace de restablecimiento') }}</flux:button>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
        <span>{{ __('O, regresar a') }}</span>
        <flux:link :href="route('login')" wire:navigate>{{ __('ingresar') }}</flux:link>
    </div>
</div>
