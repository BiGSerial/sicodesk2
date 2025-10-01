<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Observabilidade</p>
                <h2 class="text-2xl font-semibold text-white">Destinos configurados</h2>
                <p class="mt-2 max-w-2xl text-sm text-zinc-400">Notificações disparam via filas Redis com fallback por e-mail. Configurações futuras permitirão priorização dinâmica baseada em KPIs.</p>
            </div>
            <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Adicionar canal</button>
        </header>

        <div class="mt-6 grid gap-4 lg:grid-cols-2">
            @foreach ($channels as $channel)
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-base font-semibold text-white">{{ $channel['name'] }}</p>
                            <p class="text-xs text-zinc-500">Tipo: {{ $channel['type'] }}</p>
                        </div>
                        <span class="rounded-full border border-white/10 px-3 py-1 text-xs {{ $channel['status'] ? 'bg-edp-verde-70/20 text-edp-verde-70' : 'bg-zinc-800 text-zinc-400' }}">{{ $channel['status'] ? 'Ativo' : 'Desativado' }}</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs text-zinc-500">
                        <span>Latência média</span>
                        <span class="text-edp-iceblue-70">{{ $channel['latency'] }}</span>
                    </div>
                    <div class="mt-4 flex gap-2 text-xs">
                        <button class="rounded-lg border border-white/10 bg-white/10 px-3 py-2 font-semibold hover:bg-white/20">Editar</button>
                        <button class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 hover:bg-white/10">Logs</button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <article class="rounded-3xl border border-white/10 bg-zinc-900/50 shadow-inner shadow-black/40">
            <header class="flex items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
                <h3 class="text-base font-semibold text-white">Playbooks automáticos</h3>
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Criar playbook</button>
            </header>
            <div class="space-y-4 px-6 py-6">
                @foreach ($playbooks as $playbook)
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                        <div class="flex items-center justify-between text-xs text-zinc-500">
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">{{ $playbook['last_run'] }}</span>
                            <button class="text-edp-iceblue-70 hover:text-edp-iceblue-100">Executar agora</button>
                        </div>
                        <h4 class="mt-3 text-base font-semibold text-white">{{ $playbook['title'] }}</h4>
                        <p class="mt-2 text-xs text-zinc-400">{{ $playbook['description'] }}</p>
                        <div class="mt-3 flex gap-2 text-[11px] text-zinc-500">
                            <span>Notificar: Slack, Email, Toast</span>
                            <span>Workflow: Redis job + Queue listener</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        <aside class="space-y-4">
            <div class="rounded-3xl border border-edp-warning/40 bg-edp-warning/10 p-5 text-xs text-zinc-800">
                <p class="font-semibold">Janela silenciosa</p>
                <p class="mt-1">24h/7 dias • 22h às 07h. Alerts críticos ignoram janela.</p>
                <button class="mt-3 w-full rounded-lg border border-zinc-500/40 bg-white/20 px-3 py-2 text-[11px] font-semibold text-zinc-900 hover:bg-white/40">Editar regras</button>
            </div>
            <div class="rounded-3xl border border-dashed border-white/20 bg-white/5 p-5 text-xs text-zinc-300">
                <p class="font-semibold text-white">Integrações futuras</p>
                <ul class="mt-2 space-y-1">
                    <li>• PagerDuty</li>
                    <li>• Teams</li>
                    <li>• Webhooks externos autenticados</li>
                </ul>
            </div>
        </aside>
    </section>
</div>
