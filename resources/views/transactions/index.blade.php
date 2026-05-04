<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.12em;font-weight:700;color:var(--warm-400);margin-bottom:0.25rem;">Histórico</p>
                <h1 class="font-display" style="font-size:1.85rem;color:var(--ink);">Transações</h1>
            </div>
            <a href="{{ route('transactions.create') }}" class="btn btn-accent">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Nova Transação
            </a>
        </div>
    </x-slot>

    <div style="padding:2.5rem 0;">
        <div class="max-w-6xl mx-auto px-6">

            @if (session('success'))
                <div class="alert-success">✓ {{ session('success') }}</div>
            @endif

            <div class="panel fade-up">
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th style="text-align:right;">Valor</th>
                                <th style="text-align:right;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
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
                                <td style="text-align:right;">
                                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.25rem;">
                                        <a href="{{ route('transactions.edit', $transaction) }}" style="font-size:0.78rem;font-weight:600;color:var(--accent);padding:0.35rem 0.75rem;border-radius:6px;text-decoration:none;transition:background 0.15s;" onmouseover="this.style.background='rgba(197,87,46,0.06)'" onmouseout="this.style.background='transparent'">Editar</a>
                                        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" style="font-size:0.78rem;font-weight:600;color:var(--danger);padding:0.35rem 0.75rem;border-radius:6px;background:none;border:none;cursor:pointer;transition:background 0.15s;" onmouseover="this.style.background='rgba(155,34,38,0.06)'" onmouseout="this.style.background='transparent'" onclick="return confirm('Excluir esta transação?')">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:4rem 1rem;">
                                    <p style="color:var(--warm-400);font-weight:600;">Nenhuma transação registrada</p>
                                    <a href="{{ route('transactions.create') }}" style="color:var(--accent);font-weight:700;font-size:0.85rem;text-decoration:none;margin-top:0.5rem;display:inline-block;">Registrar primeira transação →</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div style="padding:1rem 1.25rem;border-top:1px solid var(--warm-100);">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
