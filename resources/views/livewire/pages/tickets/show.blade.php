<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <div class="flex flex-wrap items-center justify-between gap-4">
            @php
                $showPriorityStyles = [
                    'critica' => 'bg-edp-danger/20 text-white border-edp-danger/60',
                    'alta' => 'bg-edp-warning/20 text-edp-warning border-edp-warning/60',
                    'media' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70 border-edp-iceblue-100/40',
                    'baixa' => 'bg-edp-verde-70/20 text-edp-verde-70 border-edp-verde-70/40',
                ];
            @endphp
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Ficha do ticket</p>
                <h1 class="text-3xl font-semibold text-white">{{ $ticket['title'] }}</h1>
                <p class="mt-2 max-w-3xl text-sm text-zinc-400">Integração crítica proveniente do SICODE. Exibe dados completos para o Gestor agir rapidamente: status, SLA restante, pessoas envolvidas e timeline com eventos chave.</p>
                <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-zinc-400">
                    <span class="rounded-full bg-white/10 px-3 py-1 text-[10px] uppercase tracking-wide text-zinc-200">{{ $ticket['status'] }}</span>
                    <span class="rounded-full px-3 py-1 text-[10px] uppercase tracking-wide border {{ $showPriorityStyles[strtolower($ticket['priority'])] ?? 'border-white/10 bg-white/10 text-white' }}">{{ $ticket['priority'] }}</span>
                    <span>Área: <span class="text-white">{{ $ticket['area'] }}</span></span>
                    <span>Tipo: <span class="text-white">{{ $ticket['type'] }}</span></span>
                    <span>Categoria: <span class="text-white">{{ $ticket['category'] }}</span></span>
                </div>
            </div>
            <div class="flex flex-col gap-3 text-xs text-zinc-400">
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white">
                    <p class="text-[11px] uppercase tracking-widest text-zinc-500">SLA restante</p>
                    <p class="mt-2 text-lg font-semibold text-edp-warning">{{ $ticket['due_at'] }}</p>
                </div>
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Gerar relatório</button>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <article class="rounded-3xl border border-white/10 bg-zinc-900/50 shadow-inner shadow-black/40">
            <header class="flex flex-wrap items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
                <div>
                    <h2 class="text-base font-semibold text-white">{{ $activeTab }}</h2>
                    <p class="text-xs text-zinc-500">Interações capturadas via eventos Reverb e persistidas para auditoria.</p>
                </div>
                <div class="flex items-center gap-2 text-xs text-zinc-400">
                    <button class="rounded-xl border border-white/10 bg-white/10 px-3 py-2 font-semibold text-white hover:bg-white/20">Exportar</button>
                    <button class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 hover:bg-white/10">Ver JSON</button>
                </div>
            </header>

            <div class="px-6 py-6">
                @if ($activeTab === 'Timeline')
                    <div class="space-y-5">
                        @foreach ($timeline as $item)
                            <div class="flex gap-4">
                                <div class="flex w-20 flex-col items-center text-xs text-zinc-500">
                                    <span class="rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-white">{{ $item['time'] }}</span>
                                    <span class="mt-3 h-full w-px bg-gradient-to-b from-white/40 via-white/10 to-transparent"></span>
                                </div>
                                <div class="flex-1 space-y-2 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm text-zinc-300">
                                    <div class="flex items-center justify-between text-xs text-zinc-500">
                                        <span class="font-semibold text-white">{{ $item['actor'] }}</span>
                                        <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">Evento</span>
                                    </div>
                                    <p>{{ $item['event'] }}</p>
                                    <p class="text-xs text-zinc-500">{{ $item['detail'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif ($activeTab === 'Comentários')
                    <div class="space-y-5">
                        @foreach ($comments as $comment)
                            <div class="flex gap-4">
                                <div class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/10 text-sm font-semibold text-white">
                                    @if ($comment['avatar'])
                                        <img src="{{ $comment['avatar'] }}" alt="Avatar" class="h-10 w-10 rounded-xl object-cover" />
                                    @else
                                        {{ strtoupper(substr($comment['author'], 0, 2)) }}
                                    @endif
                                </div>
                                <div class="flex-1 space-y-2 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm text-zinc-300">
                                    <div class="flex items-center justify-between text-xs text-zinc-500">
                                        <span class="font-semibold text-white">{{ $comment['author'] }}</span>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] uppercase tracking-wide {{ $comment['visibility'] === 'internal' ? 'bg-edp-warning/20 text-edp-warning' : 'bg-edp-verde-70/20 text-edp-verde-70' }}">{{ $comment['visibility'] }}</span>
                                    </div>
                                    <p>{{ $comment['content'] }}</p>
                                    <p class="text-xs text-zinc-500">{{ $comment['moment'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif ($activeTab === 'Anexos')
                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4 text-xs text-zinc-400">
                            <p class="font-semibold text-white">sicode_payload.json</p>
                            <p class="mt-1 text-[11px]">Enviado por Juliana • 85 KB</p>
                            <button class="mt-3 w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-[11px] font-semibold text-white hover:bg-white/20">Download</button>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4 text-xs text-zinc-400">
                            <p class="font-semibold text-white">log_processo.txt</p>
                            <p class="mt-1 text-[11px]">Gerado automaticamente • 120 KB</p>
                            <button class="mt-3 w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-[11px] font-semibold text-white hover:bg-white/20">Download</button>
                        </div>
                        <div class="rounded-xl border border-dashed border-white/10 bg-white/5 p-4 text-center text-xs text-zinc-500">
                            Arraste novos anexos
                        </div>
                    </div>
                @else
                    <div class="space-y-4 text-xs text-zinc-400">
                        <p>Registro no audit log:</p>
                        <pre class="overflow-x-auto rounded-xl bg-zinc-950/70 p-4 text-xs text-edp-iceblue-70">{
    "ticket_id": "FNTK-2509-0043",
    "changes": {
        "status": ["aberto", "em_andamento"],
        "assignee_id": [null, 12]
    },
    "actor": "Juliana Martins",
    "timestamp": "2025-09-29T09:05:12Z"
}</pre>
                        <button class="rounded-xl border border-white/10 bg-white/10 px-3 py-2 text-[11px] font-semibold text-white hover:bg-white/20">Ver auditoria completa</button>
                    </div>
                @endif
            </div>
        </article>

        <aside class="space-y-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                <h3 class="text-base font-semibold text-white">Solicitante</h3>
                <p class="mt-2 text-xs text-zinc-400">{{ $ticket['author']['name'] }} • {{ $ticket['author']['email'] }}</p>
                <p class="text-xs text-zinc-500">Origem: {{ $ticket['author']['origin'] }}</p>
                <button class="mt-4 w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-[11px] font-semibold text-white hover:bg-white/20">Enviar atualização</button>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                <h3 class="text-base font-semibold text-white">Responsável atual</h3>
                <div class="mt-3 flex items-center gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/10 text-sm font-semibold">
                        <img src="{{ $ticket['assignee']['avatar'] }}" alt="Avatar" class="h-12 w-12 rounded-full object-cover" />
                    </span>
                    <div>
                        <p class="font-semibold text-white">{{ $ticket['assignee']['name'] }}</p>
                        <p class="text-xs text-zinc-500">Squad Fiscal</p>
                    </div>
                </div>
                <div class="mt-3 space-y-2 text-xs text-zinc-400">
                    <p>Watchers:</p>
                    <ul class="space-y-1">
                        @foreach ($ticket['watchers'] as $watcher)
                            <li class="flex items-center justify-between">
                                <span>{{ $watcher }}</span>
                                <button class="rounded-lg border border-white/10 bg-white/10 px-2 py-1 text-[10px] uppercase tracking-wide text-white hover:bg-white/20">Remover</button>
                            </li>
                        @endforeach
                    </ul>
                    <button class="w-full rounded-lg border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-3 py-2 text-[11px] font-semibold text-edp-iceblue-70 hover:bg-edp-iceblue-100/20">Adicionar watcher</button>
                </div>
            </div>
        </aside>
    </section>
</div>
