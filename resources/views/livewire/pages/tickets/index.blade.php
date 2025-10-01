<div class="space-y-6">
    <section class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Visão de squads</p>
            <h2 class="text-2xl font-semibold text-white">Fila multidisciplinar</h2>
            <p class="mt-2 max-w-2xl text-sm text-zinc-400">Cada coluna é atualizada em tempo real via Reverb. Arraste e solte será implementado na fase interativa, respeitando policies do Spatie Permission.</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-zinc-400">
            <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 font-semibold text-white hover:bg-white/20">Prioridade</button>
            <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 font-semibold hover:bg-white/10">Área</button>
            <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 font-semibold hover:bg-white/10">SLA</button>
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-4">
        @php
            $priorityStyles = [
                'critica' => 'bg-edp-danger/20 text-white border-edp-danger/60',
                'alta' => 'bg-edp-warning/20 text-edp-warning border-edp-warning/60',
                'media' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70 border-edp-iceblue-100/40',
                'baixa' => 'bg-edp-verde-70/20 text-edp-verde-70 border-edp-verde-70/40',
            ];
        @endphp
        @foreach ($board as $column)
            <article class="rounded-3xl border border-white/10 bg-zinc-900/50 shadow-inner shadow-black/40">
                <header class="flex items-center justify-between gap-2 border-b border-white/5 px-4 py-3">
                    <span class="text-sm font-semibold text-white">{{ $column['status'] }}</span>
                    <span class="rounded-full border px-2 py-0.5 text-xs uppercase tracking-wide text-zinc-400 {{ $column['color'] ?? '' }}">
                        {{ count($column['items']) }}
                    </span>
                </header>
                <div class="space-y-3 px-4 py-4">
                    @foreach ($column['items'] as $item)
                        <div class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-4 text-xs text-zinc-300">
                            <div class="flex items-center justify-between text-[11px] uppercase tracking-wide text-zinc-500">
                                <span>{{ $item['code'] }}</span>
                                <span class="rounded-full border border-white/10 px-2 py-0.5 text-[10px] font-semibold text-white">{{ $item['priority'] }}</span>
                            </div>
                            <h3 class="text-sm font-semibold text-white">{{ $item['title'] }}</h3>
                            <p class="text-[11px]">{{ $item['updates'] }}</p>
                            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                @foreach ($item['tags'] as $tag)
                                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-zinc-400">
                                <span>Responsável: <span class="text-zinc-200">{{ $item['owner'] }}</span></span>
                                <span class="text-edp-warning">{{ $item['sla'] }}</span>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('tickets.show', $item['code']) }}" class="flex-1 rounded-lg border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-3 py-2 text-[11px] font-semibold text-edp-iceblue-70 transition hover:bg-edp-iceblue-100/20 text-center">Abrir</a>
                                <button class="rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-[11px] font-semibold hover:bg-white/20">Escalar</button>
                            </div>
                        </div>
                    @endforeach

                    @if (empty($column['items']))
                        <p class="rounded-2xl border border-dashed border-white/10 bg-white/5 px-4 py-6 text-center text-xs text-zinc-500">Sem tickets nesta etapa.</p>
                    @endif
                </div>
            </article>
        @endforeach
    </section>
</div>
