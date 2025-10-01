<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Omniroute</p>
                <h2 class="text-2xl font-semibold text-white">Threshold padrão por canal</h2>
                <p class="mt-2 max-w-2xl text-sm text-zinc-400">Defina limites globais para balancear carga entre squads. Futuramente alimentará jobs que regulam atribuições automáticas.</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-zinc-400">
                <button class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 font-semibold text-white hover:bg-white/20">Salvar</button>
                <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 font-semibold hover:bg-white/10">Cancelar</button>
            </div>
        </header>

        <div class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach ($channels as $channel)
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-sm">
                    <h3 class="text-white">{{ $channel['label'] }}</h3>
                    <p class="mt-1 text-xs text-zinc-500">Limite padrão por agente</p>
                    <div class="mt-4 flex items-center gap-3 text-zinc-400">
                        <input type="number" class="w-20 rounded-xl border border-white/10 bg-zinc-950/40 px-3 py-2 text-sm text-white focus:border-edp-iceblue-100 focus:outline-none" value="{{ $channel['threshold'] }}" />
                        <span class="text-xs">{{ $channel['unit'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-3xl border border-white/10 bg-zinc-900/50 shadow-inner shadow-black/40">
        <header class="flex items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
            <h2 class="text-base font-semibold text-white">Configuração por agente</h2>
            <div class="flex items-center gap-2 text-xs text-zinc-400">
                <select class="rounded-lg border border-white/10 bg-white/5 px-3 py-2">
                    <option>Todos os grupos</option>
                    <option>Omnichannel</option>
                    <option>Financeiro</option>
                </select>
                <div class="relative">
                    <input type="search" placeholder="Buscar agente" class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 placeholder:text-zinc-600 focus:border-edp-iceblue-100 focus:outline-none" />
                    <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-zinc-500">⌘F</span>
                </div>
            </div>
        </header>
        <div class="divide-y divide-white/5">
            <div class="grid grid-cols-[2fr_repeat(3,_1fr)_auto] items-center gap-4 px-6 py-4 text-[11px] uppercase tracking-wide text-zinc-500">
                <span>Agente</span>
                <span>Tickets</span>
                <span>Chamada</span>
                <span>Chats</span>
                <span>Status</span>
                <span class="sr-only">Ações</span>
            </div>
            @foreach ($agents as $agent)
            <div class="grid grid-cols-[2fr_repeat(3,_1fr)_auto] items-center gap-4 px-6 py-4 text-sm text-zinc-200">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/10 text-sm font-semibold">{{ strtoupper(substr($agent['name'], 0, 2)) }}</span>
                    <div>
                        <p class="font-semibold text-white">{{ $agent['name'] }}</p>
                        <p class="text-xs text-zinc-500">Última atualização há 12m</p>
                    </div>
                </div>
                <input type="number" class="w-16 rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-center text-sm focus:border-edp-iceblue-100 focus:outline-none" value="{{ $agent['tickets'] }}" />
                <input type="number" class="w-16 rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-center text-sm focus:border-edp-iceblue-100 focus:outline-none" value="{{ $agent['calls'] }}" />
                <input type="number" class="w-16 rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-center text-sm focus:border-edp-iceblue-100 focus:outline-none" value="{{ $agent['chats'] }}" />
                <span class="rounded-full border border-white/10 px-2 py-1 text-xs text-center {{ $agent['status'] === 'Excedido' ? 'bg-edp-danger/20 text-edp-danger' : 'bg-edp-verde-70/20 text-edp-verde-70' }}">{{ $agent['status'] }}</span>
                <div class="flex gap-2 text-xs">
                    <button class="rounded-lg border border-white/10 bg-white/10 px-3 py-1 font-semibold hover:bg-white/20">Salvar</button>
                    <button class="rounded-lg border border-white/10 bg-white/5 px-3 py-1 hover:bg-white/10">Reset</button>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>
