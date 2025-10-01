<div class="space-y-7">
    <section class="grid gap-4 lg:grid-cols-[1.3fr_1fr]"><!-- hero + realtime summary -->
        <article class="rounded-3xl border border-white/10 bg-gradient-to-br from-edp-marineblue-100/60 via-edp-marineblue-70/40 to-edp-iceblue-100/10 p-6 shadow-xl shadow-black/40">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-zinc-400">Pipeline em produção</p>
                    <h2 class="mt-2 text-2xl font-semibold text-white">Command center dos tickets</h2>
                    <p class="mt-3 max-w-xl text-sm text-zinc-300">
                        Experiência em tempo real suportada por Livewire 3 + Reverb. Filas críticas são processadas via Horizon com Redis e Octane mantendo latência mínima.
                    </p>
                </div>
                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-xs text-zinc-300">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-edp-danger/20 text-edp-danger">⏱</div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wide text-zinc-500">SLA Monitor</p>
                        <p class="text-sm font-semibold text-white">3 tickets próximos de vencer</p>
                        <button wire:click="notifySlaDrift" class="mt-1 text-[11px] font-semibold text-edp-iceblue-70 hover:text-edp-iceblue-100">
                            Disparar alerta para squads
                        </button>
                    </div>
                </div>
            </div>
        </article>

        <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-inner shadow-black/30">
            <header class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-white">Tráfego de mensagens</h3>
                <span class="text-xs text-zinc-500">Atualização a cada 30s</span>
            </header>
            <div class="mt-5 space-y-4 text-sm text-zinc-300">
                <p><span class="font-semibold text-white">Webhook SICODE</span> sincronizou <span class="text-edp-iceblue-70">12 usuários</span> às 09h41.</p>
                <p><span class="font-semibold text-white">Fila Redis</span> com <span class="text-edp-warning">2 jobs atrasados</span>. Reprocesso agendado via Horizon.</p>
                <p><span class="font-semibold text-white">Broadcast</span> entregou atualizações de status em <span class="text-edp-verde-70">160ms</span> (P95).</p>
            </div>
        </article>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($metrics as $item)
            @php
                $trendColor = $item['trend'] === 'up' ? 'text-edp-warning' : 'text-edp-verde-70';
                $trendIcon = $item['trend'] === 'up' ? '▲' : '▼';
            @endphp
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 shadow-inner shadow-black/40">
                <p class="text-xs uppercase tracking-widest text-zinc-500">{{ $item['label'] }}</p>
                <p class="mt-3 text-3xl font-semibold text-white">{{ $item['value'] }}</p>
                <p class="mt-2 text-xs text-zinc-500">
                    <span class="font-semibold {{ $trendColor }}">{{ $trendIcon }} {{ $item['delta'] }}</span>
                    vs. período anterior
                </p>
            </div>
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.8fr_1fr]">
        <article class="rounded-3xl border border-white/10 bg-white/5 shadow-inner shadow-black/30">
            <header class="flex flex-wrap items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
                <div>
                    <h3 class="text-base font-semibold text-white">Fila consolidada</h3>
                    <p class="text-xs text-zinc-500">Ordenado por <span class="text-white">Data de criação</span> • Atualização a cada 15s</p>
                </div>
                <div class="flex items-center gap-2 text-xs text-zinc-400">
                    <button class="rounded-xl border border-white/10 bg-white/10 px-3 py-2 font-medium text-white hover:bg-white/20">Card view</button>
                    <button class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 font-medium hover:bg-white/10">Tabela</button>
                </div>
            </header>
            <div class="divide-y divide-white/5">
                @php
                    $statusColors = [
                        'aberto' => 'bg-edp-iceblue-100/15 text-edp-iceblue-50 border-edp-iceblue-100/40',
                        'em_andamento' => 'bg-edp-verde-70/15 text-edp-verde-70 border-edp-verde-70/30',
                        'pendente_retorno' => 'bg-edp-warning/20 text-edp-warning border-edp-warning/40',
                        'finalizado' => 'bg-zinc-800 text-zinc-200 border-white/10',
                    ];
                    $priorityRing = [
                        'critica' => 'border-2 border-edp-danger text-edp-danger',
                        'alta' => 'border border-edp-warning text-edp-warning',
                        'media' => 'border border-edp-iceblue-100 text-edp-iceblue-70',
                        'baixa' => 'border border-zinc-600 text-zinc-400',
                    ];
                @endphp
                @foreach ($tickets as $ticket)
                    <div class="flex flex-col gap-4 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex flex-1 items-start gap-4">
                            <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-black/30 text-xs font-semibold text-white">
                                @if ($ticket['avatar'])
                                    <img src="{{ $ticket['avatar'] }}" alt="Avatar" class="h-10 w-10 rounded-xl object-cover" />
                                @else
                                    {{ strtoupper(substr($ticket['assignee'], 0, 2)) }}
                                @endif
                            </div>
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs">
                                    @foreach ($ticket['badges'] as $badge)
                                        <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">{{ $badge }}</span>
                                    @endforeach
                                    <span class="rounded-full border px-2 py-0.5 text-[10px] uppercase tracking-wide {{ $statusColors[$ticket['status']] ?? 'border-white/10 bg-white/10 text-white' }}">
                                        {{ str_replace('_', ' ', $ticket['status']) }}
                                    </span>
                                </div>
                                <h4 class="text-sm font-semibold text-white">{{ $ticket['title'] }}</h4>
                                <p class="text-xs text-zinc-500">Código <span class="font-medium text-zinc-300">{{ $ticket['code'] }}</span> • {{ $ticket['timeline'] }}</p>
                                <div class="flex flex-wrap gap-4 text-xs text-zinc-400">
                                    <span class="inline-flex items-center gap-1">
                                        <span class="h-2 w-2 rounded-full bg-edp-iceblue-70"></span>
                                        {{ $ticket['opened_at'] }}
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="h-2 w-2 rounded-full bg-edp-warning"></span>
                                        {{ $ticket['due_in'] }}
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="h-2 w-2 rounded-full bg-edp-marineblue-50"></span>
                                        Responsável: <span class="text-zinc-200">{{ $ticket['assignee'] }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 self-start lg:self-center">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-black/30 text-xs font-semibold uppercase {{ $priorityRing[$ticket['priority']] ?? 'border border-white/10 text-white' }}">
                                {{ strtoupper(substr($ticket['priority'], 0, 1)) }}
                            </span>
                            <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold text-white hover:bg-white/10">
                                Abrir ficha
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        <aside class="space-y-6">
            <article class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
                <header class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-white">Capacidade por canal</h3>
                    <span class="text-[11px] uppercase tracking-widest text-zinc-500">Realtime</span>
                </header>
                <div class="mt-4"><canvas id="slaOverviewChart" class="h-56 w-full"></canvas></div>
                <p class="mt-4 text-[11px] leading-relaxed text-zinc-500">
                    Os dados são abastecidos por jobs de projeção e disponibilizados via cache Redis para garantir latência mínima no carregamento dos dashboards.
                </p>
            </article>

            <article class="rounded-3xl border border-dashed border-edp-iceblue-100/40 bg-edp-iceblue-100/5 p-6 text-xs text-zinc-300">
                <h3 class="text-sm font-semibold text-edp-iceblue-50">Próximas integrações</h3>
                <ul class="mt-3 space-y-2">
                    <li>• Single Sign-On simplificado via SICODE</li>
                    <li>• Widgets Chart.js componentizados para múltiplas visões</li>
                    <li>• Alertas push com Reverb + SweetAlert2 em modo toast</li>
                </ul>
            </article>
        </aside>
    </section>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:navigated', renderChart);
        document.addEventListener('DOMContentLoaded', renderChart);

        function renderChart() {
            const ctx = document.getElementById('slaOverviewChart');
            if (!ctx || !window.Chart) {
                return;
            }

            if (ctx._chartInstance) {
                ctx._chartInstance.destroy();
            }

            ctx._chartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Whatsapp', 'Email', 'Portal', 'API'],
                    datasets: [
                        {
                            data: [12, 20, 18, 9],
                            backgroundColor: [
                                'rgba(13, 211, 248, 0.7)',
                                'rgba(109, 229, 251, 0.7)',
                                'rgba(131, 81, 255, 0.65)',
                                'rgba(40, 255, 82, 0.6)',
                            ],
                            borderWidth: 1,
                            borderColor: 'rgba(255, 255, 255, 0.08)',
                            hoverOffset: 8,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            borderColor: 'rgba(148, 163, 184, 0.4)',
                            borderWidth: 1,
                        },
                    },
                    cutout: '62%',
                },
            });
        }
    </script>
@endpush
