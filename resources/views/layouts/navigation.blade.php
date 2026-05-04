<nav x-data="{ open: false }" class="app-nav">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex items-center justify-between h-14">
            <div class="flex items-center gap-10">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="font-display text-white text-xl tracking-tight">Caixa</span>
                    <span style="color:var(--accent);font-size:0.55rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;border:1px solid var(--accent);padding:2px 6px;border-radius:4px;line-height:1;">PRO</span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden sm:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">Categorias</a>
                    <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">Transações</a>
                </div>
            </div>

            <!-- User -->
            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 nav-link" style="text-transform:none;letter-spacing:0;">
                            <span style="width:28px;height:28px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.7rem;font-weight:800;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <span>{{ Auth::user()->name }}</span>
                            <svg style="width:14px;height:14px;opacity:0.5;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Perfil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();this.closest('form').submit();">Sair</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="sm:hidden">
                <button @click="open=!open" style="color:rgba(255,255,255,0.6);padding:6px;">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden':open,'inline-flex':!open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden':!open,'inline-flex':open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block':open,'hidden':!open}" class="hidden sm:hidden" style="border-top:1px solid rgba(255,255,255,0.06);padding:0.75rem;">
        <a href="{{ route('dashboard') }}" class="nav-link block mb-1 {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('categories.index') }}" class="nav-link block mb-1 {{ request()->routeIs('categories.*') ? 'active' : '' }}">Categorias</a>
        <a href="{{ route('transactions.index') }}" class="nav-link block mb-1 {{ request()->routeIs('transactions.*') ? 'active' : '' }}">Transações</a>
        <div style="border-top:1px solid rgba(255,255,255,0.06);margin-top:0.5rem;padding-top:0.5rem;">
            <div style="color:rgba(255,255,255,0.8);font-size:0.85rem;font-weight:600;padding:0.4rem 0.85rem;">{{ Auth::user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link block w-full text-left">Sair</button>
            </form>
        </div>
    </div>
</nav>
