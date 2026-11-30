<x-guest-layout>
    <div class="auth-heading">
        <span class="auth-eyebrow">ACCESO DE EQUIPO</span>
        <h1>Bienvenido al equipo.</h1>
        <p>Ingresa para gestionar pedidos, cocina y el menú del restaurante.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="auth-input block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="auth-input block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="auth-form-options">
            <label for="remember_me" class="auth-remember">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300" name="remember" @checked(old('remember'))>
                <span>Recordarme en este equipo</span>
            </label>
            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        <x-primary-button class="auth-submit">Entrar al panel <span aria-hidden="true">→</span></x-primary-button>
    </form>
</x-guest-layout>
