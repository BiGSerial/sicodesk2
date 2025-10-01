<div class="space-y-6">
    <section class="rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
        <h3 class="text-base font-semibold text-white">Minhas filas</h3>
        <div class="mt-4 space-y-3 text-xs text-zinc-400">
            @foreach ($queues as $queue)
                <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/10 px-3 py-2">
                    <div>
                        <p class="text-sm font-semibold text-white">{{ $queue['label'] }}</p>
                        <p class="text-[11px] text-zinc-500">{{ $queue['description'] }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $queue['accent'] }}">{{ $queue['count'] }}</span>
                </div>
            @endforeach
        </div>
        <button class="mt-4 w-full rounded-lg border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-3 py-2 text-[11px] font-semibold text-edp-iceblue-70 hover:bg-edp-iceblue-100/20">Ver fila completa</button>
    </section>

    <section class="rounded-2xl border border-white/10 bg-white/5 p-5 text-xs text-zinc-300">
        <h3 class="text-sm font-semibold text-white">Macros rápidas</h3>
        <div class="mt-3 space-y-3">
            @foreach ($macros as $macro)
                <button wire:click="triggerMacro('{{ $macro['name'] }}')" class="w-full rounded-lg border border-white/10 bg-white/10 px-3 py-3 text-left transition hover:bg-white/20">
                    <div class="flex items-center justify-between text-[11px] text-zinc-500">
                        <span>{{ $macro['shortcut'] }}</span>
                        <span>Executar</span>
                    </div>
                    <p class="mt-1 text-sm font-semibold text-white">{{ $macro['name'] }}</p>
                    <p class="text-[11px] text-zinc-500">{{ $macro['description'] }}</p>
                </button>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-white/10 bg-white/5 p-5 text-xs text-zinc-400">
        <h3 class="text-sm font-semibold text-white">Atividade recente</h3>
        <div class="mt-3 space-y-3">
            @foreach ($activity as $event)
                <div class="flex gap-3">
                    <span class="rounded-lg border border-white/10 bg-white/10 px-2 py-1 text-[11px] text-white">{{ $event['time'] }}</span>
                    <p class="flex-1 text-[11px] text-zinc-300">{{ $event['event'] }}</p>
                </div>
            @endforeach
        </div>
        <button class="mt-4 w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-[11px] font-semibold text-white hover:bg-white/20">Ver timeline</button>
    </section>
</div>
