<div class="space-y-6">
    <header>
        <p class="text-xs uppercase tracking-widest text-zinc-500">Playbook do Gestor</p>
        <h2 class="text-lg font-semibold text-white">Regras contextuais</h2>
        <p class="mt-2 text-xs leading-relaxed text-zinc-500">Fase posterior conectará esses presets a automações Livewire emitindo eventos para filas Redis.</p>
    </header>

    <div class="space-y-3">
        @foreach ($tabs as $tab)
            <button wire:click="setTab('{{ $tab }}')" class="w-full rounded-lg border px-3 py-2 text-left text-xs font-semibold transition {{ $activeTab === $tab ? 'border-edp-iceblue-100/60 bg-edp-iceblue-100/10 text-edp-iceblue-70' : 'border-white/10 bg-white/5 text-zinc-300 hover:bg-white/10' }}">
                {{ $tab }}
            </button>
        @endforeach
    </div>

    <footer class="rounded-xl border border-edp-verde-70/40 bg-edp-verde-70/10 p-4 text-xs text-zinc-200">
        <p class="font-semibold text-edp-verde-50">Monitoramento</p>
        <p class="mt-1 leading-relaxed">Reverb sinaliza automaticamente quando um squad exceder 120% do limite configurado. SweetAlert2 apresenta call-to-action para redistribuir.</p>
    </footer>
</div>
