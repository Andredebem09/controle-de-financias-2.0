<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Caixa') }} — Controle Financeiro</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --ink: #0f0f0f;
                --paper: #f7f5f2;
                --warm-50: #faf8f5;
                --warm-100: #f0ece5;
                --warm-200: #e3ddd3;
                --warm-300: #c9c0b1;
                --warm-400: #a69d8e;
                --warm-500: #7a7267;
                --warm-600: #5c564d;
                --warm-700: #3d3a34;
                --accent: #c5572e;
                --accent-light: #e8734a;
                --accent-dark: #9e3f1c;
                --success: #2d6a4f;
                --success-light: #d8f3dc;
                --danger: #9b2226;
                --danger-light: #fde8e8;
                --nav-bg: #1a1814;
            }

            * { box-sizing: border-box; }

            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background: var(--paper);
                color: var(--ink);
                -webkit-font-smoothing: antialiased;
            }

            .font-display {
                font-family: 'DM Serif Display', serif;
            }

            /* ---- Navigation ---- */
            .app-nav {
                background: var(--nav-bg);
                border-bottom: 1px solid rgba(255,255,255,0.06);
            }
            .nav-link {
                color: rgba(255,255,255,0.5);
                font-size: 0.8rem;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                font-weight: 600;
                padding: 0.5rem 0.85rem;
                border-radius: 6px;
                transition: all 0.2s;
            }
            .nav-link:hover { color: rgba(255,255,255,0.85); background: rgba(255,255,255,0.05); }
            .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); }

            /* ---- Cards ---- */
            .stat-card {
                background: #fff;
                border: 1px solid var(--warm-200);
                border-radius: 16px;
                padding: 1.75rem;
                position: relative;
                overflow: hidden;
                transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s;
            }
            .stat-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 40px -12px rgba(0,0,0,0.08);
            }
            .stat-card::after {
                content: '';
                position: absolute;
                top: 0; left: 0; right: 0;
                height: 3px;
            }
            .stat-card.balance::after { background: var(--ink); }
            .stat-card.income::after { background: var(--success); }
            .stat-card.expense::after { background: var(--danger); }

            /* ---- Buttons ---- */
            .btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                font-weight: 600;
                font-size: 0.82rem;
                letter-spacing: 0.02em;
                padding: 0.65rem 1.4rem;
                border-radius: 10px;
                transition: all 0.2s;
                cursor: pointer;
                border: none;
                text-decoration: none;
            }
            .btn-accent {
                background: var(--accent);
                color: #fff;
            }
            .btn-accent:hover {
                background: var(--accent-dark);
                transform: translateY(-1px);
                box-shadow: 0 6px 20px -4px rgba(197,87,46,0.35);
            }
            .btn-ghost {
                background: transparent;
                color: var(--warm-600);
                border: 1.5px solid var(--warm-200);
            }
            .btn-ghost:hover {
                border-color: var(--warm-400);
                background: var(--warm-50);
            }

            /* ---- Table ---- */
            .data-table { width: 100%; border-collapse: separate; border-spacing: 0; }
            .data-table thead th {
                font-size: 0.68rem;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                font-weight: 700;
                color: var(--warm-400);
                padding: 0.75rem 1.25rem;
                text-align: left;
                border-bottom: 1px solid var(--warm-100);
            }
            .data-table tbody tr {
                transition: background 0.15s;
            }
            .data-table tbody tr:hover { background: var(--warm-50); }
            .data-table tbody td {
                padding: 1rem 1.25rem;
                border-bottom: 1px solid var(--warm-100);
                font-size: 0.875rem;
            }
            .data-table tbody tr:last-child td { border-bottom: none; }

            /* ---- Forms ---- */
            .form-input {
                width: 100%;
                padding: 0.8rem 1rem;
                border: 1.5px solid var(--warm-200);
                border-radius: 10px;
                font-size: 0.9rem;
                font-family: inherit;
                background: #fff;
                color: var(--ink);
                transition: border-color 0.2s, box-shadow 0.2s;
                outline: none;
            }
            .form-input:focus {
                border-color: var(--accent);
                box-shadow: 0 0 0 3px rgba(197,87,46,0.1);
            }
            .form-input::placeholder { color: var(--warm-300); }

            .form-label {
                display: block;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: var(--warm-500);
                margin-bottom: 0.5rem;
            }

            /* ---- Radio Cards ---- */
            .radio-card input { position: absolute; opacity: 0; pointer-events: none; }
            .radio-card .card-face {
                border: 2px solid var(--warm-200);
                border-radius: 12px;
                padding: 1.25rem;
                text-align: center;
                cursor: pointer;
                transition: all 0.2s;
            }
            .radio-card .card-face:hover { border-color: var(--warm-300); }
            .radio-card input:checked + .card-face {
                border-color: var(--accent);
                background: rgba(197,87,46,0.04);
                box-shadow: 0 0 0 3px rgba(197,87,46,0.08);
            }

            /* ---- Badges ---- */
            .badge {
                display: inline-flex; align-items: center; gap: 5px;
                font-size: 0.72rem; font-weight: 700; letter-spacing: 0.04em;
                padding: 0.3rem 0.7rem; border-radius: 99px;
                text-transform: uppercase;
            }
            .badge-income { background: var(--success-light); color: var(--success); }
            .badge-expense { background: var(--danger-light); color: var(--danger); }

            /* ---- Panels ---- */
            .panel {
                background: #fff;
                border: 1px solid var(--warm-200);
                border-radius: 16px;
                overflow: hidden;
            }
            .panel-header {
                padding: 1.25rem 1.5rem;
                border-bottom: 1px solid var(--warm-100);
                display: flex; align-items: center; justify-content: space-between;
            }

            /* ---- Alert ---- */
            .alert-success {
                background: var(--success-light);
                border: 1px solid #b7e4c7;
                color: var(--success);
                padding: 0.85rem 1.25rem;
                border-radius: 10px;
                font-size: 0.85rem;
                font-weight: 600;
                margin-bottom: 1.5rem;
            }

            /* ---- Header ---- */
            .page-header {
                background: #fff;
                border-bottom: 1px solid var(--warm-200);
                padding: 1.5rem 0;
            }

            /* ---- Animations ---- */
            .fade-up {
                animation: fadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
            }
            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(16px); }
                to   { opacity: 1; transform: translateY(0); }
            }
            .stagger-1 { animation-delay: 0.05s; }
            .stagger-2 { animation-delay: 0.1s; }
            .stagger-3 { animation-delay: 0.15s; }
            .stagger-4 { animation-delay: 0.2s; }
        </style>
    </head>
    <body>
        @include('layouts.navigation')

        @isset($header)
            <div class="page-header">
                <div class="max-w-6xl mx-auto px-6">
                    {{ $header }}
                </div>
            </div>
        @endisset

        <main class="fade-up" style="padding-bottom:4rem;">
            {{ $slot }}
        </main>
    </body>
</html>
