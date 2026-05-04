<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Caixa') }} — Acesso</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --ink: #0f0f0f;
                --paper: #f7f5f2;
                --warm-100: #f0ece5;
                --warm-200: #e3ddd3;
                --warm-300: #c9c0b1;
                --warm-400: #a69d8e;
                --warm-500: #7a7267;
                --warm-600: #5c564d;
                --accent: #c5572e;
                --accent-dark: #9e3f1c;
                --nav-bg: #1a1814;
            }

            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                -webkit-font-smoothing: antialiased;
                margin: 0;
                min-height: 100vh;
                display: flex;
            }

            .font-display { font-family: 'DM Serif Display', serif; }

            /* ---- Split Layout ---- */
            .auth-brand {
                background: var(--nav-bg);
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                padding: 3rem;
                position: relative;
                overflow: hidden;
            }
            .auth-brand::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(ellipse at 20% 80%, rgba(197,87,46,0.12) 0%, transparent 60%),
                    radial-gradient(ellipse at 80% 20%, rgba(197,87,46,0.06) 0%, transparent 50%);
            }
            .auth-brand > * { position: relative; z-index: 1; }

            .auth-form-side {
                width: 100%;
                max-width: 520px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 3rem;
                background: var(--paper);
            }

            @media (max-width: 768px) {
                body { flex-direction: column; }
                .auth-brand { display: none; }
                .auth-form-side { max-width: 100%; min-height: 100vh; }
            }

            /* ---- Form Styles ---- */
            .auth-input {
                width: 100%;
                padding: 0.85rem 1rem;
                border: 1.5px solid var(--warm-200);
                border-radius: 10px;
                font-size: 0.9rem;
                font-family: inherit;
                background: #fff;
                color: var(--ink);
                transition: border-color 0.2s, box-shadow 0.2s;
                outline: none;
            }
            .auth-input:focus {
                border-color: var(--accent);
                box-shadow: 0 0 0 3px rgba(197,87,46,0.1);
            }
            .auth-input::placeholder { color: var(--warm-300); }

            .auth-label {
                display: block;
                font-size: 0.72rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: var(--warm-500);
                margin-bottom: 0.5rem;
            }

            .auth-btn {
                width: 100%;
                padding: 0.85rem;
                background: var(--accent);
                color: #fff;
                border: none;
                border-radius: 10px;
                font-size: 0.88rem;
                font-weight: 700;
                font-family: inherit;
                cursor: pointer;
                transition: all 0.2s;
                letter-spacing: 0.02em;
            }
            .auth-btn:hover {
                background: var(--accent-dark);
                transform: translateY(-1px);
                box-shadow: 0 6px 20px -4px rgba(197,87,46,0.35);
            }

            /* ---- Decorative lines ---- */
            .deco-line {
                width: 40px;
                height: 3px;
                background: var(--accent);
                border-radius: 2px;
                margin-bottom: 1.5rem;
            }

            /* ---- Feature list ---- */
            .feature-item {
                display: flex;
                align-items: flex-start;
                gap: 0.85rem;
                margin-bottom: 1.5rem;
            }
            .feature-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                background: rgba(197,87,46,0.15);
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .feature-icon svg { width: 18px; height: 18px; color: var(--accent); }

            /* ---- Fade in ---- */
            .fade-in {
                animation: fadeIn 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(12px); }
                to   { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body>
        {{-- Brand Side --}}
        <div class="auth-brand">
            <div>
                <a href="/" style="text-decoration:none;display:flex;align-items:center;gap:0.6rem;">
                    <span class="font-display" style="color:#fff;font-size:1.6rem;">Caixa</span>
                    <span style="color:var(--accent);font-size:0.5rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;border:1px solid var(--accent);padding:2px 6px;border-radius:4px;line-height:1;">PRO</span>
                </a>
            </div>

            <div style="max-width:340px;">
                <div class="deco-line"></div>
                <h2 class="font-display" style="color:#fff;font-size:2rem;line-height:1.2;margin-bottom:1rem;">
                    Controle total sobre suas finanças
                </h2>
                <p style="color:rgba(255,255,255,0.45);font-size:0.88rem;line-height:1.7;margin-bottom:2.5rem;">
                    Gerencie receitas, despesas e categorias com precisão. Tudo o que você precisa em um só lugar.
                </p>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div>
                        <p style="color:#fff;font-weight:700;font-size:0.85rem;margin-bottom:0.15rem;">Painel em tempo real</p>
                        <p style="color:rgba(255,255,255,0.35);font-size:0.78rem;line-height:1.5;">Saldo, receitas e despesas sempre visíveis</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div>
                        <p style="color:#fff;font-weight:700;font-size:0.85rem;margin-bottom:0.15rem;">Categorias personalizadas</p>
                        <p style="color:rgba(255,255,255,0.35);font-size:0.78rem;line-height:1.5;">Organize por tipo: receita ou despesa</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <p style="color:#fff;font-weight:700;font-size:0.85rem;margin-bottom:0.15rem;">Seguro e privado</p>
                        <p style="color:rgba(255,255,255,0.35);font-size:0.78rem;line-height:1.5;">Seus dados protegidos por conta</p>
                    </div>
                </div>
            </div>

            <p style="color:rgba(255,255,255,0.2);font-size:0.72rem;letter-spacing:0.05em;">
                © {{ date('Y') }} Caixa Pro — Controle Financeiro
            </p>
        </div>

        {{-- Form Side --}}
        <div class="auth-form-side">
            <div class="fade-in" style="width:100%;max-width:380px;margin:0 auto;">
                {{-- Mobile logo --}}
                <div style="margin-bottom:2.5rem;" class="sm:hidden">
                    <span class="font-display" style="color:var(--ink);font-size:1.4rem;">Caixa</span>
                    <span style="color:var(--accent);font-size:0.5rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;border:1px solid var(--accent);padding:2px 6px;border-radius:4px;line-height:1;margin-left:0.4rem;">PRO</span>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
