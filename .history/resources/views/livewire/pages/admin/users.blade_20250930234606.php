<div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 shadow-inner shadow-black/40">
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-white/5 px-6 py-4">
            <div>
                <h2 class="text-base font-semibold text-white">Controle de usuários</h2>
                <p class="text-xs text-zinc-500">Defina o nível de acesso, gestor responsável e permissões finas. Tudo é
                    aplicado em tempo real via Livewire 3.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs text-zinc-400">
                <input type="search" wire:model.live="search" placeholder="Buscar por nome ou email"
                    class="w-48 rounded-xl border border-white/10 bg-white/5 px-3 py-2 placeholder:text-zinc-600 focus:border-edp-iceblue-100 focus:outline-none" />
                <select wire:model.live="accessLevelFilter"
                    class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                    <option value="all">Todos os perfis</option>
                    @foreach (\App\Livewire\Pages\Admin\Users::ACCESS_LEVELS as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </header>
        <div class="divide-y divide-white/5">

            <table class="grid-cols-12 w-full table-auto ">
                <thead>
                    <tr class="bg-zinc-950/60">
                        <th class="">Usuário</th>
                        <th class="">Email</th>
                        <th class="">Gestor</th>
                        <th class="">Perfil</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        @php
                            $profile = $user->profile;
                            $isSelected = $selectedUserId === $user->id;
                        @endphp
                        @php
                            $initials = collect(explode(' ', $user->name))
                                ->filter()
                                ->map(fn($part) => mb_substr($part, 0, 1))
                                ->take(2)
                                ->implode('');
                            $badgeClass = match ($profile?->access_level) {
                                'admin' => 'border-edp-iceblue-100/40 bg-edp-iceblue-100/15 text-edp-iceblue-70',
                                'gestor_geral' => 'border-edp-verde-70/40 bg-edp-verde-70/15 text-edp-verde-70',
                                'gestor' => 'border-edp-warning/40 bg-edp-warning/15 text-edp-warning',
                                'atendente' => 'border-edp-iceblue-100/40 bg-edp-iceblue-100/10 text-edp-iceblue-70',
                                default => 'border-white/10 bg-white/10 text-white',
                            };
                        @endphp
                        <tr wire:click="selectUser({{ $user->id }})"
                            class="cursor-pointer {{ $isSelected ? 'bg-white/10 ring-1 ring-white/10' : 'hover:bg-white/5' }} text-center">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/10 text-xs font-semibold text-white">{{ strtoupper($initials) }}</span>
                                    <div class="min-w-0 leading-tight">
                                        <p class="text-sm font-semibold text-white">{{ $user->name }}</p>
                                        <p class="text-[11px] text-zinc-500">Criado
                                            {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="truncate text-xs text-zinc-400">{{ $user->email }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="truncate text-xs text-zinc-500">{{ $profile?->manager?->name ?? '—' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex min-w-[96px] justify-center rounded-full border px-3 py-0.5 text-[10px] uppercase tracking-wide {{ $badgeClass }}">{{ \App\Livewire\Pages\Admin\Users::ACCESS_LEVELS[$profile->access_level ?? 'usuario'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-zinc-500">Nenhum usuário
                                encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>


            {{-- <div
                class="grid grid-cols-[minmax(240px,2fr)_minmax(220px,1.4fr)_minmax(200px,1fr)_minmax(120px,auto)] items-center gap-4 px-6 py-3 text-[11px] uppercase tracking-[0.32em] text-zinc-500">
                <span>Usuário</span>
                <span>Email</span>
                <span>Gestor</span>
                <span class="text-right">Perfil</span>
            </div>
            @forelse ($users as $user)
                @php
                    $profile = $user->profile;
                    $isSelected = $selectedUserId === $user->id;
                @endphp
                @php
                    $initials = collect(explode(' ', $user->name))
                        ->filter()
                        ->map(fn($part) => mb_substr($part, 0, 1))
                        ->take(2)
                        ->implode('');
                    $badgeClass = match ($profile?->access_level) {
                        'admin' => 'border-edp-iceblue-100/40 bg-edp-iceblue-100/15 text-edp-iceblue-70',
                        'gestor_geral' => 'border-edp-verde-70/40 bg-edp-verde-70/15 text-edp-verde-70',
                        'gestor' => 'border-edp-warning/40 bg-edp-warning/15 text-edp-warning',
                        'atendente' => 'border-edp-iceblue-100/40 bg-edp-iceblue-100/10 text-edp-iceblue-70',
                        default => 'border-white/10 bg-white/10 text-white',
                    };
                @endphp
                <button type="button" wire:click="selectUser({{ $user->id }})"
                    class="grid grid-cols-[minmax(240px,2fr)_minmax(220px,1.4fr)_minmax(200px,1fr)_minmax(120px,auto)] items-center gap-4 px-6 py-4 text-left text-sm transition {{ $isSelected ? 'bg-white/10 ring-1 ring-white/10' : 'hover:bg-white/5' }}">
                    <div class="flex items-center gap-3">
                        <span
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/10 text-xs font-semibold text-white">{{ strtoupper($initials) }}</span>
                        <div class="min-w-0 leading-tight">
                            <p class="text-sm font-semibold text-white">{{ $user->name }}</p>
                            <p class="text-[11px] text-zinc-500">Criado {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                            </p>
                        </div>
                    </div>
                    <span class="truncate text-xs text-zinc-400">{{ $user->email }}</span>
                    <span class="truncate text-xs text-zinc-500">{{ $profile?->manager?->name ?? '—' }}</span>
                    <span
                        class="inline-flex min-w-[96px] justify-center rounded-full border px-3 py-0.5 text-[10px] uppercase tracking-wide {{ $badgeClass }}">{{ \App\Livewire\Pages\Admin\Users::ACCESS_LEVELS[$profile->access_level ?? 'usuario'] }}</span>
                </button>
            @empty
                <p class="px-6 py-6 text-sm text-zinc-500">Nenhum usuário encontrado com os filtros aplicados.</p>
            @endforelse
        </div> --}}
    </section>

    <section class="space-y-6">
        @if ($selectedUserId && $form)
            <article class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
                <header class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-white">Detalhes do usuário</h3>
                        <p class="text-xs text-zinc-500">Atualize dados básicos e defina o gestor responsável.</p>
                    </div>
                    <button wire:click="saveProfile"
                        class="rounded-xl border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-4 py-2 text-xs font-semibold text-edp-iceblue-70 hover:bg-edp-iceblue-100/20">Salvar
                        alterações</button>
                </header>
                <div class="mt-4 space-y-4 text-sm text-zinc-300">
                    <div>
                        <label class="text-xs text-zinc-500">Nome</label>
                        <input type="text" wire:model="form.name"
                            class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" />
                    </div>
                    <div>
                        <label class="text-xs text-zinc-500">Email</label>
                        <input type="email" wire:model="form.email"
                            class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" />
                    </div>
                    <div class="grid gap-3 md:grid-cols-2">
                        <div>
                            <label class="text-xs text-zinc-500">Perfil de acesso</label>
                            <select wire:model="form.access_level"
                                class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                                @foreach (\App\Livewire\Pages\Admin\Users::ACCESS_LEVELS as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-zinc-500">Gestor responsável</label>
                            <select wire:model="form.manager_id"
                                class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                                <option value="">Sem gestor</option>
                                @foreach ($managerOptions as $option)
                                    <option value="{{ $option['id'] }}">{{ $option['name'] }}
                                        ({{ \App\Livewire\Pages\Admin\Users::ACCESS_LEVELS[$option['access_level']] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-zinc-400">
                        <input type="checkbox" wire:model="form.active"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        <span>Usuário ativo na plataforma</span>
                    </div>
                </div>
            </article>

            <article class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
                <h3 class="text-base font-semibold text-white">Sub permissões</h3>
                <p class="mt-1 text-xs text-zinc-500">Configure o que este usuário pode executar no fluxo de tickets.
                </p>
                <div class="mt-4 grid gap-3 md:grid-cols-2 text-xs text-zinc-300">
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                        <input type="checkbox" wire:model.live="form.can_create_ticket"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        Pode criar ticket
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                        <input type="checkbox" wire:model.live="form.can_triage"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        Pode triar demandas
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                        <input type="checkbox" wire:model.live="form.can_transfer"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        Pode transferir tickets
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                        <input type="checkbox" wire:model.live="form.can_update_ticket"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        Pode alterar dados do ticket
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                        <input type="checkbox" wire:model.live="form.can_change_priority"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        Pode mudar prioridade / reescalonar
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                        <input type="checkbox" wire:model.live="form.can_reassign"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        Pode definir substitutos / reassinar
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                        <input type="checkbox" wire:model.live="form.can_approve"
                            class="h-4 w-4 rounded border-white/20 bg-white/5" />
                        Pode aprovar tickets
                    </label>
                </div>
            </article>

            <article class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-white">Substituições</h3>
                        <p class="text-xs text-zinc-500">Controle férias e ausências: demandas abertas serão assumidas
                            pelo substituto com SLAs recalculados.</p>
                    </div>
                </div>
                <div class="mt-4 space-y-4">
                    <div class="rounded-2xl border border-dashed border-white/10 bg-white/5 p-4 text-xs text-zinc-300">
                        <div class="grid gap-3 md:grid-cols-3">
                            <div>
                                <label class="text-[11px] uppercase tracking-wide text-zinc-500">Substituto</label>
                                <select wire:model="delegationForm.substitute_user_id"
                                    class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                                    <option value="">Selecione</option>
                                    @foreach ($users as $candidate)
                                        @if ($candidate->id !== $selectedUserId)
                                            <option value="{{ $candidate->id }}">{{ $candidate->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-[11px] uppercase tracking-wide text-zinc-500">Início</label>
                                <input type="datetime-local" wire:model="delegationForm.starts_at"
                                    class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" />
                            </div>
                            <div>
                                <label class="text-[11px] uppercase tracking-wide text-zinc-500">Fim (opcional)</label>
                                <input type="datetime-local" wire:model="delegationForm.ends_at"
                                    class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" />
                            </div>
                        </div>
                        <button wire:click="createDelegation" type="button"
                            class="mt-4 w-full rounded-xl border border-edp-verde-70/60 bg-edp-verde-70/10 px-3 py-2 text-xs font-semibold text-edp-verde-70 hover:bg-edp-verde-70/20">Registrar
                            substituição</button>
                    </div>

                    <div class="space-y-3">
                        @forelse ($delegations as $delegation)
                            <div
                                class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-xs text-zinc-300">
                                <div>
                                    <p class="text-sm font-semibold text-white">{{ $delegation['substitute'] }}</p>
                                    <p class="text-[11px] text-zinc-500">{{ $delegation['starts_at'] }} →
                                        {{ $delegation['ends_at'] }}</p>
                                </div>
                                <button wire:click="toggleDelegation({{ $delegation['id'] }})"
                                    class="rounded-xl border border-white/10 bg-white/10 px-3 py-1 text-[11px] font-semibold {{ $delegation['active'] ? 'text-edp-verde-70' : 'text-zinc-400' }}">
                                    {{ $delegation['active'] ? 'Ativa' : 'Inativa' }}
                                </button>
                            </div>
                        @empty
                            <p
                                class="rounded-2xl border border-dashed border-white/10 bg-white/5 px-4 py-6 text-center text-xs text-zinc-500">
                                Nenhuma substituição cadastrada.</p>
                        @endforelse
                    </div>
                </div>
            </article>
        @else
            <article class="rounded-3xl border border-dashed border-white/20 bg-white/5 p-6 text-sm text-zinc-400">
                <p>Selecione um usuário na lista ao lado para visualizar e editar as permissões.</p>
            </article>
        @endif
    </section>
</div>
