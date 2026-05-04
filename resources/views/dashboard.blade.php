<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.12em;font-weight:700;color:var(--warm-400);margin-bottom:0.25rem;">Visão Geral</p>
                <h1 class="font-display" style="font-size:1.85rem;color:var(--ink);">Painel Financeiro</h1>
            </div>
            <div style="display:flex;gap:0.5rem;">
                <a href="{{ route('transactions.create') }}" class="btn btn-accent">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    Nova Transação
                </a>
                <a href="{{ route('categories.create') }}" class="btn btn-ghost">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    Categoria
                </a>
            </div>
        </div>
    </x-slot>

    <div style="padding:2.5rem 0;">
        <div class="max-w-6xl mx-auto px-6">

            {{-- Financial Summary --}}
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.25rem;margin-bottom:2.5rem;">
                <div class="stat-card balance fade-up stagger-1">
                    <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.1em;font-weight:700;color:var(--warm-400);margin-bottom:0.75rem;">Saldo Total</p>
                    <p class="font-display" style="font-size:2rem;color:{{ $balance >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                        R$ {{ number_format($balance, 2, ',', '.') }}
                    </p>
                </div>

                <div class="stat-card income fade-up stagger-2">
                    <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.1em;font-weight:700;color:var(--warm-400);margin-bottom:0.75rem;">Receitas</p>
                    <p class="font-display" style="font-size:2rem;color:var(--success);">
                        R$ {{ number_format($totalIncome, 2, ',', '.') }}
                    </p>
                    <div style="margin-top:0.5rem;display:flex;align-items:center;gap:4px;">
                        <svg width="14" height="14" fill="var(--success)" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        <span style="font-size:0.72rem;font-weight:600;color:var(--success);">Entradas</span>
                    </div>
                </div>

                <div class="stat-card expense fade-up stagger-3">
                    <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.1em;font-weight:700;color:var(--warm-400);margin-bottom:0.75rem;">Despesas</p>
                    <p class="font-display" style="font-size:2rem;color:var(--danger);">
                        R$ {{ number_format($totalExpense, 2, ',', '.') }}
                    </p>
                    <div style="margin-top:0.5rem;display:flex;align-items:center;gap:4px;">
                        <svg width="14" height="14" fill="var(--danger)" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span style="font-size:0.72rem;font-weight:600;color:var(--danger);">Saídas</span>
                    </div>
                </div>
            </div>

            {{-- Recent Transactions --}}
            <div class="panel fade-up stagger-4">
                <div class="panel-header">
                    <h2 style="font-size:0.95rem;font-weight:700;color:var(--ink);">Movimentações Recentes</h2>
                    <a href="{{ route('transactions.index') }}" style="font-size:0.78rem;font-weight:600;color:var(--accent);text-decoration:none;display:flex;align-items:center;gap:4px;">
                        Ver todas
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th style="text-align:right;">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTransactions as $transaction)
                            <tr>
                                <td style="white-space:nowrap;color:var(--warm-400);">{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</td>
                                <td style="font-weight:600;color:var(--ink);">{{ $transaction->description }}</td>
                                <td>
                                    <span class="badge {{ $transaction->type == 'income' ? 'badge-income' : 'badge-expense' }}">
                                        {{ $transaction->category->name }}
                                    </span>
                                </td>
                                <td style="text-align:right;font-weight:700;white-space:nowrap;color:{{ $transaction->type == 'income' ? 'var(--success)' : 'var(--danger)' }};">
                                    {{ $transaction->type == 'income' ? '+' : '−' }} R$ {{ number_format($transaction->amount, 2, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="text-align:center;padding:4rem 1rem;">
                                    <div style="display:flex;flex-direction:column;align-items:center;gap:1rem;">
                                        <div style="width:56px;height:56px;border-radius:14px;background:var(--warm-100);display:flex;align-items:center;justify-content:center;">
                                            <svg width="24" height="24" fill="none" stroke="var(--warm-300)" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                                        </div>
                                        <p style="color:var(--warm-400);font-weight:600;font-size:0.9rem;">Nenhuma movimentação registrada</p>
                                        <a href="{{ route('transactions.create') }}" class="btn btn-accent" style="margin-top:0.5rem;">Registrar primeira transação</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
