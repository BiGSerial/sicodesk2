<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Auditoria central</p>
                <h2 class="text-2xl font-semibold text-white">Linha do tempo</h2>
                <p class="mt-2 max-w-3xl text-sm text-zinc-400">Todos os eventos relevantes são armazenados em audit log (Postgres JSONB + índices). Consultas rápidas abastecem esta visão.</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-zinc-400">
                <input type="date" class="rounded-lg border border-white/10 bg-white/5 px-3 py-2" />
                <select class="rounded-lg border border-white/10 bg-white/5 px-3 py-2">
                    <option>Todos os atores</option>
                    <option>Gestores</option>
                    <option>Admin</option>
                </select>
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Exportar CSV</button>
            </div>
        </header>

        <div class="mt-6 space-y-4">
            @foreach ($records as $record)
                <div class="flex gap-4">
                    <div class="flex w-20 flex-col items-center text-xs text-zinc-500">
                        <span class="rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-white">{{ $record['time'] }}</span>
                        <span class="mt-3 h-full w-px bg-gradient-to-b from-white/40 via-white/10 to-transparent"></span>
                    </div>
                    <div class="flex-1 space-y-2 rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                        <div class="flex items-center justify-between text-xs text-zinc-500">
                            <span class="font-semibold text-white">{{ $record['actor'] }}</span>
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">{{ $record['entity'] }}</span>
                        </div>
                        <p>{{ $record['action'] }}</p>
                        <pre class="overflow-x-auto rounded-xl bg-zinc-950/70 p-3 text-xs text-edp-iceblue-70">{{ $record['payload'] }}</pre>
                        <div class="flex gap-3 text-[11px] text-zinc-500">
                            <span>Origem: Horizon job</span>
                            <span>Assinatura: OK</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
            <h3 class="text-base font-semibold text-white">Retenção</h3>
            <p class="mt-2 text-xs text-zinc-400">Logs armazenados por 24 meses. Tarefas automáticas fazem purge com zero downtime.</p>
            <button class="mt-4 rounded-lg border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Configurar política</button>
        </div>
        <div class="rounded-3xl border border-dashed border-edp-iceblue-100/40 bg-edp-iceblue-100/10 p-5 text-xs text-zinc-200">
            <p class="font-semibold text-edp-iceblue-50">Próximas integrações</p>
            <ul class="mt-2 space-y-1">
                <li>• Envio para SIEM corporativo</li>
                <li>• Webhook para compliance</li>
                <li>• Dashboard analítico com Chart.js</li>
            </ul>
        </div>
    </section>
</div>
