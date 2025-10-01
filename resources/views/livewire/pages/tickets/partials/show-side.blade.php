<div class="space-y-6">
    <section class="rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
        <h3 class="text-base font-semibold text-white">Ações rápidas</h3>
        <div class="mt-4 space-y-3">
            @foreach ($actions as $action)
                <button wire:click="triggerAction('{{ $action['event'] }}')" class="flex w-full items-center justify-between rounded-xl border border-white/10 bg-white/10 px-3 py-2 text-xs font-semibold text-zinc-200 transition hover:bg-white/20">
                    <span class="flex items-center gap-3">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-black/30 text-sm">{{ $action['icon'] }}</span>
                        {{ $action['label'] }}
                    </span>
                    <span class="text-zinc-500">⌘</span>
                </button>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-white/10 bg-white/5 p-5 text-xs text-zinc-400">
        <h3 class="text-sm font-semibold text-white">Abas</h3>
        <div class="mt-3 space-y-2">
            @foreach ($tabs as $tab)
                <button wire:click="setTab('{{ $tab }}')" class="w-full rounded-lg border px-3 py-2 text-left font-semibold transition {{ $activeTab === $tab ? 'border-edp-iceblue-100/60 bg-edp-iceblue-100/10 text-edp-iceblue-70' : 'border-white/10 bg-white/5 text-zinc-300 hover:bg-white/10' }}">
                    {{ $tab }}
                </button>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-white/10 bg-white/5 p-5 text-xs text-zinc-300">
        <h3 class="text-sm font-semibold text-white">SLA Snapshot</h3>
        <ul class="mt-3 space-y-2">
            <li>Base: <span class="text-zinc-100">{{ $ticket['sla_snapshot']['base'] }}</span></li>
            <li>Extras: <span class="text-zinc-100">{{ $ticket['sla_snapshot']['extra'] }}</span></li>
            <li>Timezone: <span class="text-zinc-100">{{ $ticket['sla_snapshot']['timezone'] }}</span></li>
            <li>Calendário: <span class="text-zinc-100">{{ $ticket['sla_snapshot']['calendar'] }}</span></li>
        </ul>
        <button class="mt-4 w-full rounded-lg border border-edp-warning/40 bg-edp-warning/10 px-3 py-2 text-[11px] font-semibold text-edp-warning hover:bg-edp-warning/20">
            Recalcular SLA
        </button>
    </section>
</div>
