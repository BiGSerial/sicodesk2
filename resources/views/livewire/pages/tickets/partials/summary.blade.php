<div class="space-y-6">
    <header>
        <p class="text-xs uppercase tracking-widest text-zinc-500">Cargas por squad</p>
        <h2 class="text-lg font-semibold text-white">Equilíbrio operacional</h2>
        <p class="mt-2 text-xs leading-relaxed text-zinc-500">Dados alimentados por jobs do Horizon. Redis mantém cache fresco para a navegação instantânea do gestor.</p>
    </header>

    <div class="space-y-3">
        @foreach ($teamLoad as $row)
            <div class="rounded-xl border border-white/10 bg-white/5 p-4 text-xs text-zinc-400">
                <div class="flex items-center justify-between text-sm text-white">
                    <span>{{ $row['label'] }}</span>
                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-xs text-white">{{ $row['tickets'] }} tickets</span>
                </div>
                <div class="mt-2 flex items-center justify-between text-[11px]">
                    <span>SLA: <span class="font-semibold text-edp-iceblue-70">{{ $row['sla'] }}</span></span>
                    <span>Tendência: <span class="font-semibold text-edp-verde-70">{{ $row['trend'] }}</span></span>
                </div>
                <button class="mt-3 w-full rounded-lg border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-3 py-2 text-[11px] font-semibold text-edp-iceblue-70 transition hover:bg-edp-iceblue-100/20">
                    Redistribuir tickets
                </button>
            </div>
        @endforeach
    </div>

    <footer class="rounded-xl border border-dashed border-edp-warning/40 bg-edp-warning/10 p-4 text-xs text-zinc-300">
        <p class="font-semibold text-edp-warning">Sugestão automática</p>
        <p class="mt-1 leading-relaxed">Octane sugere mover 2 tickets críticos de Warehouse para Omnichannel (carga 42% menor).</p>
    </footer>
</div>
