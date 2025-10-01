<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <div class="flex flex-wrap items-center gap-4">
            <div class="relative inline-flex h-16 w-16 items-center justify-center rounded-full border border-white/10 bg-white/10 text-xl font-semibold text-white">
                @if ($user['avatar'])
                    <img src="{{ $user['avatar'] }}" alt="Avatar" class="h-16 w-16 rounded-full object-cover" />
                @else
                    {{ strtoupper(substr($user['name'], 0, 1) . substr(strstr($user['name'], ' '), 1, 1)) }}
                @endif
                <button class="absolute bottom-0 right-0 inline-flex h-7 w-7 items-center justify-center rounded-full border border-white/10 bg-edp-iceblue-100/80 text-xs text-zinc-800">✎</button>
            </div>
            <div class="space-y-1 text-sm text-zinc-300">
                <h1 class="text-2xl font-semibold text-white">{{ $user['name'] }}</h1>
                <p>{{ $user['email'] }}</p>
                <p class="text-xs text-zinc-500">Perfil: {{ $user['role_label'] }} • Área: {{ $user['area'] }}</p>
                <p class="text-xs text-zinc-500">Gestor direto: <span class="text-zinc-200">{{ $user['manager'] }}</span></p>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <article class="rounded-3xl border border-white/10 bg-zinc-900/50 p-6 shadow-inner shadow-black/40">
            <header class="flex items-center justify-between gap-4">
                <h2 class="text-base font-semibold text-white">Atualizar informações</h2>
                <button wire:click="updateProfile" class="rounded-xl border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-4 py-2 text-xs font-semibold text-edp-iceblue-70 hover:bg-edp-iceblue-100/20">Salvar alterações</button>
            </header>
            <div class="mt-4 grid gap-4 md:grid-cols-2 text-sm text-zinc-300">
                <div>
                    <label class="text-xs text-zinc-500">Nome completo</label>
                    <input type="text" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" value="{{ $user['name'] }}" />
                </div>
                <div>
                    <label class="text-xs text-zinc-500">Email corporativo</label>
                    <input type="email" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" value="{{ $user['email'] }}" />
                </div>
                <div>
                    <label class="text-xs text-zinc-500">Área de atuação</label>
                    <input type="text" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" value="{{ $user['area'] }}" />
                </div>
                <div>
                    <label class="text-xs text-zinc-500">Gestor direto</label>
                    <input type="text" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" value="{{ $user['manager'] }}" />
                </div>
                <div>
                    <label class="text-xs text-zinc-500">Fuso horário</label>
                    <input type="text" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" value="{{ $user['timezone'] }}" />
                </div>
            </div>
        </article>

        <article class="space-y-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-zinc-200">
                <h3 class="text-base font-semibold text-white">Alterar senha</h3>
                <div class="mt-3 space-y-3 text-xs text-zinc-400">
                    <input type="password" placeholder="Senha atual" class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" />
                    <input type="password" placeholder="Nova senha" class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" />
                    <input type="password" placeholder="Confirmar nova senha" class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" />
                    <button wire:click="updatePassword" type="button" class="w-full rounded-xl border border-edp-verde-70/60 bg-edp-verde-70/10 px-3 py-2 text-xs font-semibold text-edp-verde-70 hover:bg-edp-verde-70/20">Atualizar senha</button>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 text-xs text-zinc-300">
                <h3 class="text-sm font-semibold text-white">Preferências de layout</h3>
                <div class="mt-3 space-y-3">
                    <div class="flex items-center justify-between">
                        <span>Tema escuro</span>
                        <span class="rounded-full bg-edp-iceblue-100/20 px-3 py-1 text-[11px] text-edp-iceblue-70">Ativo</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Densidade</span>
                        <span class="rounded-full bg-white/10 px-3 py-1 text-[11px] text-zinc-300">{{ ucfirst($preferences['density']) }}</span>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wide text-zinc-500">Notificações</p>
                        <div class="mt-2 space-y-2">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" class="h-4 w-4 rounded border-white/20 bg-white/5" @checked($preferences['notifications']['email']) />
                                Email
                            </label>
                            <label class="flex items-center gap-3">
                                <input type="checkbox" class="h-4 w-4 rounded border-white/20 bg-white/5" @checked($preferences['notifications']['push']) />
                                Push
                            </label>
                            <label class="flex items-center gap-3">
                                <input type="checkbox" class="h-4 w-4 rounded border-white/20 bg-white/5" @checked($preferences['notifications']['sms']) />
                                SMS
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </section>

    <section class="rounded-3xl border border-dashed border-edp-iceblue-100/40 bg-edp-iceblue-100/10 p-6 text-xs text-zinc-200">
        <p class="font-semibold text-edp-iceblue-70">Resumo de permissões</p>
        <ul class="mt-2 space-y-1">
            <li>• Visualiza dashboards de área e tickets atribuídos.</li>
            <li>• Pode transferir tickets dentro da área Fiscal.</li>
            <li>• Não possui acesso às parametrizações globais.</li>
        </ul>
    </section>
</div>
