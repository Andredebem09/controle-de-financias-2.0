<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.12em;font-weight:700;color:var(--warm-400);margin-bottom:0.25rem;">Nova Entrada</p>
                <h1 class="font-display" style="font-size:1.85rem;color:var(--ink);">Criar Categoria</h1>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-ghost">← Voltar</a>
        </div>
    </x-slot>

    <div style="padding:2.5rem 0;">
        <div style="max-width:560px;margin:0 auto;padding:0 1.5rem;">
            <div class="panel fade-up" style="padding:2.5rem;">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf
                    <div style="margin-bottom:1.75rem;">
                        <label for="name" class="form-label">Nome da Categoria</label>
                        <input type="text" name="name" id="name" placeholder="Ex: Salário, Aluguel..." value="{{ old('name') }}" class="form-input" required>
                        @error('name') <span style="color:var(--danger);font-size:0.75rem;margin-top:0.35rem;display:block;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom:2rem;">
                        <label class="form-label">Tipo</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                            <label class="radio-card">
                                <input type="radio" name="type" value="income" {{ old('type','income')=='income'?'checked':'' }} required>
                                <div class="card-face">
                                    <div style="width:40px;height:40px;border-radius:10px;background:var(--success-light);display:flex;align-items:center;justify-content:center;margin:0 auto 0.5rem;">
                                        <svg width="18" height="18" fill="var(--success)" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                                    </div>
                                    <span style="font-weight:700;font-size:0.9rem;color:var(--ink);display:block;">Receita</span>
                                    <span style="font-size:0.72rem;color:var(--warm-400);">Entradas de dinheiro</span>
                                </div>
                            </label>
                            <label class="radio-card">
                                <input type="radio" name="type" value="expense" {{ old('type')=='expense'?'checked':'' }}>
                                <div class="card-face">
                                    <div style="width:40px;height:40px;border-radius:10px;background:var(--danger-light);display:flex;align-items:center;justify-content:center;margin:0 auto 0.5rem;">
                                        <svg width="18" height="18" fill="var(--danger)" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </div>
                                    <span style="font-weight:700;font-size:0.9rem;color:var(--ink);display:block;">Despesa</span>
                                    <span style="font-size:0.72rem;color:var(--warm-400);">Saídas de dinheiro</span>
                                </div>
                            </label>
                        </div>
                        @error('type') <span style="color:var(--danger);font-size:0.75rem;margin-top:0.35rem;display:block;">{{ $message }}</span> @enderror
                    </div>

                    <div style="display:flex;align-items:center;gap:1rem;">
                        <button type="submit" class="btn btn-accent">Salvar Categoria</button>
                        <a href="{{ route('categories.index') }}" style="font-size:0.85rem;font-weight:600;color:var(--warm-400);text-decoration:none;">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
