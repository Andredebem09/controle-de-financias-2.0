<x-guest-layout>
    <div style="margin-bottom:2rem;">
        <h1 class="font-display" style="font-size:1.75rem;color:var(--ink);margin-bottom:0.35rem;">Criar conta</h1>
        <p style="color:var(--warm-400);font-size:0.88rem;">Comece a controlar suas finanças agora</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div style="margin-bottom:1.25rem;">
            <label for="name" class="auth-label">Nome</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="auth-input" placeholder="Seu nome completo" required autofocus autocomplete="name">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div style="margin-bottom:1.25rem;">
            <label for="email" class="auth-label">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="auth-input" placeholder="seu@email.com" required autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div style="margin-bottom:1.25rem;">
            <label for="password" class="auth-label">Senha</label>
            <input id="password" type="password" name="password" class="auth-input" placeholder="Mínimo 8 caracteres" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div style="margin-bottom:1.75rem;">
            <label for="password_confirmation" class="auth-label">Confirmar Senha</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="auth-input" placeholder="Repita a senha" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit -->
        <button type="submit" class="auth-btn">Criar minha conta</button>

        <!-- Login link -->
        <p style="text-align:center;margin-top:1.5rem;font-size:0.85rem;color:var(--warm-400);">
            Já tem conta?
            <a href="{{ route('login') }}" style="color:var(--accent);font-weight:700;text-decoration:none;">Fazer login</a>
        </p>
    </form>
</x-guest-layout>
