<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.12em;font-weight:700;color:var(--warm-400);margin-bottom:0.25rem;">Nova Movimentação</p>
                <h1 class="font-display" style="font-size:1.85rem;color:var(--ink);">Registrar Transação</h1>
            </div>
            <a href="{{ route('transactions.index') }}" class="btn btn-ghost">← Voltar</a>
        </div>
    </x-slot>

    <div style="padding:2.5rem 0;">
        <div style="max-width:560px;margin:0 auto;padding:0 1.5rem;">
            <div class="panel fade-up" style="padding:2.5rem;">
                <form method="POST" action="{{ route('transactions.store') }}">
                    @csrf
                    <div style="margin-bottom:1.75rem;">
                        <label for="description" class="form-label">Descrição</label>
                        <input type="text" name="description" id="description" placeholder="Ex: Conta de luz, Freelance..." value="{{ old('description') }}" class="form-input" required>
                        @error('description') <span style="color:var(--danger);font-size:0.75rem;margin-top:0.35rem;display:block;">{{ $message }}</span> @enderror
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.75rem;">
                        <div>
                            <label for="amount" class="form-label">Valor</label>
                            <div style="position:relative;">
                                <span style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:var(--warm-300);font-weight:700;font-size:0.85rem;">R$</span>
                                <input type="number" step="0.01" name="amount" id="amount" placeholder="0,00" value="{{ old('amount') }}" class="form-input" style="padding-left:2.8rem;" required>
                            </div>
                            @error('amount') <span style="color:var(--danger);font-size:0.75rem;margin-top:0.35rem;display:block;">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="date" class="form-label">Data</label>
                            <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" class="form-input" required>
                            @error('date') <span style="color:var(--danger);font-size:0.75rem;margin-top:0.35rem;display:block;">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div style="margin-bottom:2rem;">
                        <label class="form-label">Categoria</label>
                        @if($categories->count() > 0)
                            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:0.6rem;">
                                @foreach($categories as $category)
                                    <label class="radio-card">
                                        <input type="radio" name="category_id" value="{{ $category->id }}" {{ old('category_id')==$category->id?'checked':'' }} required>
                                        <div class="card-face" style="padding:1rem;">
                                            <span style="font-weight:700;font-size:0.82rem;color:var(--ink);display:block;margin-bottom:0.2rem;">{{ $category->name }}</span>
                                            <span class="badge {{ $category->type=='income'?'badge-income':'badge-expense' }}" style="font-size:0.6rem;">{{ $category->type=='income'?'Receita':'Despesa' }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div style="border:2px dashed var(--warm-200);border-radius:12px;padding:2rem;text-align:center;">
                                <p style="color:var(--warm-400);font-size:0.85rem;font-weight:600;">Nenhuma categoria disponível</p>
                                <a href="{{ route('categories.create') }}" style="color:var(--accent);font-weight:700;font-size:0.82rem;text-decoration:none;">Criar categoria →</a>
                            </div>
                        @endif
                        @error('category_id') <span style="color:var(--danger);font-size:0.75rem;margin-top:0.35rem;display:block;">{{ $message }}</span> @enderror
                    </div>

                    <div style="display:flex;align-items:center;gap:1rem;">
                        <button type="submit" class="btn btn-accent">Salvar Transação</button>
                        <a href="{{ route('transactions.index') }}" style="font-size:0.85rem;font-weight:600;color:var(--warm-400);text-decoration:none;">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
