<x-guest-layout>
    <div style="margin-bottom:2rem;">
        <h1 class="font-display" style="font-size:1.75rem;color:var(--ink);margin-bottom:0.35rem;">Bem-vindo de volta</h1>
        <p style="color:var(--warm-400);font-size:0.88rem;">Entre na sua conta para continuar</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div style="margin-bottom:1.25rem;">
            <label for="email" class="auth-label">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="auth-input" placeholder="seu@email.com" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div style="margin-bottom:1.25rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <label for="password" class="auth-label">Senha</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size:0.72rem;font-weight:600;color:var(--accent);text-decoration:none;">Esqueceu?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" class="auth-input" placeholder="••••••••" required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div style="margin-bottom:1.75rem;">
            <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                <input id="remember_me" type="checkbox" name="remember" style="width:16px;height:16px;border-radius:4px;border:1.5px solid var(--warm-200);accent-color:var(--accent);">
                <span style="font-size:0.82rem;color:var(--warm-500);font-weight:500;">Manter conectado</span>
            </label>
        </div>

        <!-- Submit -->
        <button type="submit" class="auth-btn">Entrar</button>

        <!-- Register link -->
        @if (Route::has('register'))
            <p style="text-align:center;margin-top:1.5rem;font-size:0.85rem;color:var(--warm-400);">
                Não tem conta?
                <a href="{{ route('register') }}" style="color:var(--accent);font-weight:700;text-decoration:none;">Criar conta</a>
            </p>
        @endif
    </form>
</x-guest-layout>
