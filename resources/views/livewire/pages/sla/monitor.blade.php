<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-gradient-to-br from-edp-cobaltblue-100/30 via-edp-marineblue-100/40 to-edp-iceblue-100/10 p-6 shadow-xl shadow-black/40">
        <h2 class="text-2xl font-semibold text-white">Monitoramento contínuo</h2>
        <p class="mt-2 max-w-3xl text-sm text-zinc-300">Este painel consolida eventos relevantes de SLA. Jobs programados atualizam projeções a cada 5 minutos, emitindo broadcasts para Livewire sincronizar sem full refresh.</p>
        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($heatmap as $bucket)
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                    <p class="text-xs uppercase tracking-widest text-zinc-500">{{ $bucket['label'] }}</p>
                    <p class="mt-3 text-3xl font-semibold text-white">{{ $bucket['value'] }}</p>
                    <span class="mt-3 inline-flex rounded-full px-3 py-1 text-[11px] font-semibold {{ $bucket['accent'] }}">Tempo útil</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <article class="rounded-3xl border border-white/10 bg-zinc-900/60 shadow-inner shadow-black/40">
            <header class="flex items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
                <div>
                    <h3 class="text-base font-semibold text-white">Linha do tempo de eventos</h3>
                    <p class="text-xs text-zinc-500">Último sync via Horizon às 09:35</p>
                </div>
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Exportar</button>
            </header>
            <div class="space-y-4 px-6 py-6">
                @foreach ($timeline as $item)
                    <div class="flex gap-4">
                        <div class="flex w-16 flex-col items-center text-xs text-zinc-500">
                            <span class="rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-white">{{ $item['time'] }}</span>
                            <span class="mt-3 h-full w-px bg-gradient-to-b from-white/40 via-white/10 to-transparent"></span>
                        </div>
                        <div class="flex-1 space-y-2 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm text-zinc-300">
                            <div class="flex items-center justify-between text-xs text-zinc-400">
                                <span class="font-semibold text-white">{{ $item['area'] }}</span>
                                <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">{{ $item['ticket'] }}</span>
                            </div>
                            <p>{{ $item['event'] }}</p>
                            <div class="flex gap-2 text-[11px] text-zinc-500">
                                <span>Acionamentos: SweetAlert toast enviado</span>
                                <span>Responsável: Gestor Geral</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        <aside class="space-y-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-300">
                <h3 class="text-base font-semibold text-white">Agenda de recalculo</h3>
                <ul class="mt-3 space-y-2 text-xs text-zinc-400">
                    <li>• 09:45 → Reprocessar tickets pausados há &gt; 2h</li>
                    <li>• 10:00 → Atualizar índices de dashboards (Chart.js)</li>
                    <li>• 10:15 → Sincronizar feriados regionais</li>
                </ul>
                <button class="mt-4 w-full rounded-xl border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-3 py-2 text-[11px] font-semibold text-edp-iceblue-70 hover:bg-edp-iceblue-100/20">Agendar override</button>
            </div>
            <div class="rounded-3xl border border-dashed border-edp-danger/40 bg-edp-danger/10 p-5 text-xs text-zinc-200">
                <p class="font-semibold text-edp-danger">Alertas críticos</p>
                <p class="mt-2 leading-relaxed">3 tickets venceram nos últimos 15 minutos. Disparar broadcast para squads e abrir incidente raiz.</p>
            </div>
        </aside>
    </section>
</div>
