<div class="space-y-6">
    <header>
        <p class="text-xs uppercase tracking-widest text-zinc-500">Filtros dinâmicos</p>
        <h2 class="text-lg font-semibold text-white">Refinar visão</h2>
        <p class="mt-2 text-xs leading-relaxed text-zinc-500">
            Componentes Livewire aplicarão filtros sem recarregar a lista. Cada interação pode ser propagada via Reverb.
        </p>
    </header>

    <div class="space-y-5">
        @foreach ($filters as $label => $options)
            <section class="rounded-xl border border-white/10 bg-white/5 p-4 shadow-inner shadow-black/20">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-white">{{ $label }}</h3>
                    <button class="text-xs font-medium text-edp-iceblue-70 hover:text-edp-iceblue-100">Reset</button>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    @foreach ($options as $option)
                        <button type="button" class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-2 text-left text-xs font-medium text-zinc-300 transition hover:border-edp-iceblue-100/60 hover:bg-edp-iceblue-100/10">
                            {{ $option }}
                        </button>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

    <footer class="rounded-xl border border-dashed border-edp-iceblue-100/40 bg-edp-iceblue-100/5 p-4 text-xs text-zinc-400">
        <p class="font-semibold text-edp-iceblue-50">Playbook dinâmico</p>
        <p class="mt-1 leading-relaxed">Use combinações salvas para disparar notificações e projeções de dashboards via Horizon.</p>
    </footer>
</div>
