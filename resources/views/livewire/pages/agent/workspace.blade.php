<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Agente em ação</p>
                <h1 class="text-2xl font-semibold text-white">Painel de trabalho</h1>
                <p class="mt-2 max-w-3xl text-sm text-zinc-400">Concentra tickets atribuídos, métricas em tempo real e atalhos operacionais. Livewire mantém a interação instantânea; Reverb notifica atualizações.</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-zinc-400">
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 font-semibold text-white hover:bg-white/20">Entrar em modo foco</button>
                <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 hover:bg-white/10">Status: Disponível</button>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-3">
        @foreach ($metrics as $metric)
            <div class="rounded-3xl border border-white/10 bg-zinc-900/50 p-5 shadow-inner shadow-black/40">
                <p class="text-xs uppercase tracking-widest text-zinc-500">{{ $metric['label'] }}</p>
                <p class="mt-3 text-3xl font-semibold text-white">{{ $metric['value'] }}</p>
                <span class="mt-3 inline-flex rounded-full px-3 py-1 text-[11px] font-semibold {{ $metric['accent'] }}">{{ $metric['detail'] }}</span>
            </div>
        @endforeach
    </section>

    <section class="rounded-3xl border border-white/10 bg-zinc-900/50 shadow-inner shadow-black/40">
        @php
            $agentPriorityStyles = [
                'critica' => 'bg-edp-danger/20 text-white border-edp-danger/60',
                'alta' => 'bg-edp-warning/20 text-edp-warning border-edp-warning/60',
                'media' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70 border-edp-iceblue-100/40',
                'baixa' => 'bg-edp-verde-70/20 text-edp-verde-70 border-edp-verde-70/40',
            ];
        @endphp
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
            <div>
                <h2 class="text-base font-semibold text-white">Tickets atribuídos</h2>
                <p class="text-xs text-zinc-500">Organize por prioridade e SLA. Arrastar e soltar será habilitado posteriormente.</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-zinc-400">
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 font-semibold text-white hover:bg-white/20">Ordenar por SLA</button>
                <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 hover:bg-white/10">Filtrar tags</button>
            </div>
        </header>
        <div class="divide-y divide-white/5">
            @foreach ($assigned as $ticket)
                <article class="flex flex-wrap items-start justify-between gap-4 px-6 py-5 text-sm text-zinc-300">
                    <div class="flex-1 space-y-2">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-200">{{ $ticket['code'] }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] uppercase tracking-wide border {{ $agentPriorityStyles[strtolower($ticket['priority'])] ?? 'border-white/10 bg-white/10 text-white' }}">{{ $ticket['priority'] }}</span>
                            <span class="rounded-full border border-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-edp-iceblue-70">{{ $ticket['channel'] }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-white">{{ $ticket['title'] }}</h3>
                        <p class="text-xs text-zinc-400">{{ $ticket['last_event'] }}</p>
                        <div class="flex flex-wrap gap-2 text-[11px] text-zinc-500">
                            <span>Status: <span class="text-zinc-200">{{ $ticket['status'] }}</span></span>
                            <span>SLA: <span class="text-edp-warning">{{ $ticket['sla'] }}</span></span>
                            @foreach ($ticket['tags'] as $tag)
                                <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex flex-col gap-2 text-xs">
                        <a href="{{ route('tickets.show', $ticket['code']) }}" class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 font-semibold text-white hover:bg-white/20 text-center">Abrir ficha</a>
                        <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 hover:bg-white/10">Marcar como resolvido</button>
                        <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 hover:bg-white/10">Transferir</button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <article class="rounded-3xl border border-white/10 bg-zinc-900/50 p-6 shadow-inner shadow-black/40">
            <header class="flex items-center justify-between gap-4">
                <h3 class="text-base font-semibold text-white">Painel de resposta rápida</h3>
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Abrir editor completo</button>
            </header>
            <div class="mt-4 space-y-3 text-sm text-zinc-200">
                <input type="text" placeholder="Selecionar ticket..." class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white focus:border-edp-iceblue-100 focus:outline-none" value="FNTK-2509-0043" />
                <textarea rows="5" class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" placeholder="Escreva a resposta para o cliente"></textarea>
                <div class="flex flex-wrap gap-2 text-xs text-zinc-400">
                    <button class="rounded-lg border border-white/10 bg-white/10 px-3 py-2 hover:bg-white/20">Anexar arquivo</button>
                    <button class="rounded-lg border border-white/10 bg-white/10 px-3 py-2 hover:bg-white/20">Inserir macro</button>
                    <button class="rounded-lg border border-edp-verde-70/60 bg-edp-verde-70/10 px-3 py-2 font-semibold text-edp-verde-70 hover:bg-edp-verde-70/20">Enviar resposta</button>
                </div>
            </div>
        </article>

        <article class="rounded-3xl border border-white/10 bg-zinc-900/50 p-6 shadow-inner shadow-black/40">
            <header class="flex items-center justify-between gap-4">
                <h3 class="text-base font-semibold text-white">Checklists & tarefas</h3>
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Nova tarefa</button>
            </header>
            <div class="mt-4 space-y-3 text-xs text-zinc-400">
                <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                    <input type="checkbox" class="h-4 w-4 rounded border-white/20 bg-white/5" checked />
                    Validar credenciais SICODE no ambiente de teste
                </label>
                <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                    <input type="checkbox" class="h-4 w-4 rounded border-white/20 bg-white/5" />
                    Atualizar timeline com call das 10h
                </label>
                <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                    <input type="checkbox" class="h-4 w-4 rounded border-white/20 bg-white/5" />
                    Preparar resposta padrão para dúvidas de relatório
                </label>
                <p class="rounded-xl border border-dashed border-white/10 bg-white/5 px-3 py-2 text-[11px] text-zinc-500">Planejamento sincronizado com Horizon para distribuir atividades agendadas.</p>
            </div>
        </article>
    </section>
</div>
