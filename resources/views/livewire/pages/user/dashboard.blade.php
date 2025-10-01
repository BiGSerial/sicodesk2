<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Portal do solicitante</p>
                <h1 class="text-2xl font-semibold text-white">Olá, {{ Str::headline('Leandro Dias') }}</h1>
                <p class="mt-2 max-w-3xl text-sm text-zinc-400">Aqui você acompanha o andamento de cada ticket, responde solicitações e abre novas demandas sem sair do fluxo.</p>
            </div>
            <a href="{{ route('user.tickets.create') }}" class="inline-flex items-center gap-2 rounded-xl border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-4 py-2 text-sm font-semibold text-edp-iceblue-70 transition hover:bg-edp-iceblue-100/20">Abrir novo ticket</a>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-3">
        @foreach ($stats as $stat)
            <div class="rounded-3xl border border-white/10 bg-zinc-900/50 p-5 shadow-inner shadow-black/40">
                <p class="text-xs uppercase tracking-widest text-zinc-500">{{ $stat['label'] }}</p>
                <p class="mt-3 text-3xl font-semibold text-white">{{ $stat['value'] }}</p>
                <span class="mt-3 inline-flex rounded-full px-3 py-1 text-[11px] font-semibold {{ $stat['accent'] }}">{{ $stat['detail'] }}</span>
            </div>
        @endforeach
    </section>

    <section class="rounded-3xl border border-white/10 bg-zinc-900/50 shadow-inner shadow-black/40">
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
            <div>
                <h2 class="text-base font-semibold text-white">Meus tickets</h2>
                <p class="text-xs text-zinc-500">Resposta rápida ajuda a manter o SLA em dia. Notificações chegam por email e via toast.</p>
            </div>
            <div class="flex gap-2 text-xs text-zinc-400">
                <select class="rounded-lg border border-white/10 bg-white/5 px-3 py-2">
                    <option>Todos</option>
                    <option>Abertos</option>
                    <option>Finalizados</option>
                </select>
                <input type="search" placeholder="Buscar pelo título ou código" class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 placeholder:text-zinc-600 focus:border-edp-iceblue-100 focus:outline-none" />
            </div>
        </header>

        @php
            $userPriorityStyles = [
                'crítica' => 'bg-edp-danger/20 text-white border-edp-danger/60',
                'critica' => 'bg-edp-danger/20 text-white border-edp-danger/60',
                'alta' => 'bg-edp-warning/20 text-edp-warning border-edp-warning/60',
                'média' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70 border-edp-iceblue-100/40',
                'media' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70 border-edp-iceblue-100/40',
                'baixa' => 'bg-edp-verde-70/20 text-edp-verde-70 border-edp-verde-70/40',
            ];
        @endphp

        <div class="divide-y divide-white/5">
            @foreach ($tickets as $ticket)
                <article class="flex flex-wrap items-center gap-4 px-6 py-5 text-sm text-zinc-300">
                    <div class="flex-1 space-y-2">
                        <div class="flex items-center gap-2 text-xs text-zinc-500">
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-200">{{ $ticket['code'] }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] uppercase tracking-wide border {{ $userPriorityStyles[strtolower($ticket['priority'])] ?? 'border-white/10 bg-white/10 text-white' }}">{{ $ticket['priority'] }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-white">{{ $ticket['title'] }}</h3>
                        <p class="text-xs text-zinc-400">{{ $ticket['status'] }}</p>
                        <div class="flex flex-wrap gap-3 text-xs text-zinc-500">
                            <span>Atualizado {{ $ticket['updated'] }}</span>
                            <span>SLA: <span class="text-edp-warning">{{ $ticket['sla'] }}</span></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <a href="{{ route('tickets.show', $ticket['code']) }}" class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 font-semibold text-white hover:bg-white/20">Ver detalhes</a>
                        <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-zinc-300 hover:bg-white/10">Enviar atualização</button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rounded-3xl border border-dashed border-edp-iceblue-100/40 bg-edp-iceblue-100/10 p-6 text-xs text-zinc-200">
        <p class="font-semibold text-edp-iceblue-70">Dicas rápidas</p>
        <ul class="mt-2 space-y-1">
            <li>• Responda comentários internos para destravar o fluxo.</li>
            <li>• Se o ticket resolver, finalize com feedback para atualizar a base de conhecimento.</li>
            <li>• Precisa de ajuda? Use o chat interno; agente será avisado em tempo real.</li>
        </ul>
    </section>
</div>
