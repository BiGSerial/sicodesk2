<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Jornadas</p>
                <h2 class="text-2xl font-semibold text-white">Escalas de trabalho</h2>
                <p class="mt-2 max-w-2xl text-sm text-zinc-400">Essas definições alimentam o motor de tempo útil. Modificações disparam jobs para recalcular tickets impactados.</p>
            </div>
            <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Adicionar jornada</button>
        </header>

        <div class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach ($schedules as $schedule)
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                    <h3 class="text-base font-semibold text-white">{{ $schedule['name'] }}</h3>
                    <p class="mt-1 text-xs text-zinc-500">{{ $schedule['timezone'] }}</p>
                    <p class="mt-3 text-xs text-zinc-400">{{ $schedule['hours'] }}</p>
                    <div class="mt-3 flex flex-wrap gap-2 text-[11px] text-zinc-500">
                        @foreach ($schedule['areas'] as $area)
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide text-zinc-300">{{ $area }}</span>
                        @endforeach
                    </div>
                    <div class="mt-4 flex gap-2 text-xs">
                        <button class="rounded-lg border border-white/10 bg-white/10 px-3 py-2 font-semibold hover:bg-white/20">Editar</button>
                        <button class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 hover:bg-white/10">Duplicar</button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <article class="rounded-3xl border border-white/10 bg-zinc-900/50 shadow-inner shadow-black/40">
            <header class="flex items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
                <h3 class="text-base font-semibold text-white">Regras de SLA</h3>
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Nova regra</button>
            </header>
            <div class="divide-y divide-white/5">
                <div class="grid grid-cols-[120px_1fr_1fr_120px] gap-4 px-6 py-4 text-[11px] uppercase tracking-wide text-zinc-500">
                    <span>Escopo</span>
                    <span>Referência</span>
                    <span>Base + Extras</span>
                    <span>Status</span>
                </div>
                @foreach ($rules as $rule)
                    <div class="grid grid-cols-[120px_1fr_1fr_120px] gap-4 px-6 py-4 text-sm text-zinc-200">
                        <span class="font-semibold text-white">{{ $rule['scope'] }}</span>
                        <span>{{ $rule['reference'] }}</span>
                        <span>{{ $rule['sla'] }} • {{ $rule['extra'] }}</span>
                        <span class="text-xs {{ $rule['active'] ? 'text-edp-verde-70' : 'text-zinc-500' }}">{{ $rule['active'] ? 'Ativo' : 'Inativo' }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <aside class="space-y-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                <h3 class="text-base font-semibold text-white">Regiões e feriados</h3>
                <ul class="mt-3 space-y-3 text-xs text-zinc-400">
                    @foreach ($regions as $region)
                        <li class="flex items-center justify-between">
                            <span>{{ $region['name'] }} <span class="text-zinc-500">({{ $region['type'] }})</span></span>
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-white">{{ $region['count'] }}</span>
                        </li>
                    @endforeach
                </ul>
                <button class="mt-4 w-full rounded-lg border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-3 py-2 text-[11px] font-semibold text-edp-iceblue-70 hover:bg-edp-iceblue-100/20">Sincronizar feriados</button>
            </div>
            <div class="rounded-3xl border border-dashed border-edp-warning/40 bg-edp-warning/10 p-5 text-xs text-zinc-800">
                <p class="font-semibold">Atualização programada</p>
                <p class="mt-1">Jobs recalculam due_at a cada 30 min ou ao salvar nova regra.</p>
            </div>
        </aside>
    </section>
</div>
