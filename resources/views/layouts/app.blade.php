<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>{{ $title ?? config('app.name', 'sicoDESK') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        @stack('styles')
    </head>
    <body x-data="{ userMenuOpen: false, notificationOpen: false }" class="antialiased bg-edp-background text-zinc-100 min-h-screen">
        <div class="flex h-screen w-full overflow-x-hidden">
            <aside class="hidden md:flex md:w-64 lg:w-72 flex-col gap-4 border-r border-white/5 bg-zinc-950/60 backdrop-blur-xl p-6">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-edp-iceblue-100/20 text-lg font-semibold text-edp-iceblue-100 shadow-inner shadow-black/40">SD</span>
                    <div class="leading-tight">
                        <p class="text-sm font-medium uppercase tracking-wide text-zinc-400">sicoDESK</p>
                        <p class="text-base font-semibold text-white">Ticket Intelligence</p>
                    </div>
                </div>

                @php
                    $navigation = [
                        'Visão Geral' => [
                            [
                                'label' => 'Dashboard',
                                'route' => 'dashboard',
                                'color' => 'bg-edp-iceblue-100',
                            ],
                            [
                                'label' => 'Minhas Filas',
                                'route' => 'tickets.queues',
                                'color' => 'bg-edp-violeta-70',
                            ],
                            [
                                'label' => 'Área do Usuário',
                                'route' => 'user.dashboard',
                                'color' => 'bg-edp-iceblue-70',
                            ],
                            [
                                'label' => 'Desk do Agente',
                                'route' => 'agent.workspace',
                                'color' => 'bg-edp-verde-50',
                            ],
                        ],
                        'Operações' => [
                            [
                                'label' => 'Tickets',
                                'route' => 'tickets.index',
                                'color' => 'bg-edp-success',
                                'badge' => '416',
                            ],
                            [
                                'label' => 'SLA Monitor',
                                'route' => 'sla.monitor',
                                'color' => 'bg-edp-warning',
                            ],
                            [
                                'label' => 'Alertas',
                                'route' => 'alerts.center',
                                'color' => 'bg-edp-danger',
                            ],
                            [
                                'label' => 'Abrir Ticket',
                                'route' => 'user.tickets.create',
                                'color' => 'bg-edp-verde-70',
                            ],
                        ],
                        'Administração' => [
                            [
                                'label' => 'Parâmetros SLA',
                                'route' => 'sla.parameters',
                                'color' => 'bg-edp-verde-70',
                            ],
                            [
                                'label' => 'Usuários & Acessos',
                                'route' => 'admin.users',
                                'color' => 'bg-edp-cobaltblue-50',
                            ],
                            [
                                'label' => 'Auditoria',
                                'route' => 'admin.audits',
                                'color' => 'bg-edp-marineblue-50',
                            ],
                        ],
                    ];
                @endphp

                <nav class="flex-1 space-y-6 overflow-y-auto pr-2">
                    @foreach ($navigation as $section => $items)
                        <section>
                            <h2 class="px-2 text-xs font-semibold uppercase tracking-wider text-zinc-500">{{ $section }}</h2>
                            <ul class="mt-3 space-y-1">
                                @foreach ($items as $item)
                                    @php
                                        $isActive = request()->routeIs($item['route']) || (isset($item['routeIs']) && request()->routeIs($item['routeIs']));
                                    @endphp
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            class="group flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $isActive ? 'border border-white/10 bg-white/10 text-white' : 'border border-transparent text-zinc-400 hover:bg-white/5 hover:text-white' }}">
                                            <span class="flex items-center gap-3">
                                                <span class="h-2 w-2 rounded-full {{ $item['color'] ?? 'bg-white/40' }}"></span>
                                                {{ $item['label'] }}
                                            </span>
                                            @if (!empty($item['badge']))
                                                <span class="rounded-full bg-white/10 px-2 py-0.5 text-xs text-white">{{ $item['badge'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </nav>

                <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-xs text-zinc-400">
                    <p class="font-medium text-white">SLA Engine</p>
                    <p class="mt-1 leading-relaxed text-zinc-400">Monitoramento contínuo das janelas úteis e redistribuição automática com Octane.</p>
                </div>
            </aside>

            <div class="flex flex-1 flex-col overflow-hidden">
                <header class="relative z-40 border-b border-white/5 bg-zinc-900/60 backdrop-blur-xl">
                    <div class="flex items-center justify-between gap-4 px-6 py-4">
                        <div class="flex items-center gap-3">
                            <button type="button" class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white">
                                <span class="sr-only">Abrir menu</span>
                                ☰
                            </button>
                            <div>
                                <p class="text-xs uppercase tracking-widest text-zinc-500">{{ $subTitle ?? 'Painel principal' }}</p>
                                <h1 class="text-lg font-semibold text-white">{{ $title ?? 'Visão Geral' }}</h1>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="relative hidden lg:block">
                                <input type="search" placeholder="Buscar tickets, agentes, SLA..." class="w-72 rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-white placeholder:text-zinc-500 focus:border-edp-iceblue-100 focus:outline-none focus:ring-2 focus:ring-edp-iceblue-100/40" />
                                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-zinc-500">⌘K</span>
                            </div>

                            <button class="inline-flex h-10 items-center gap-2 rounded-xl bg-edp-iceblue-100/10 px-4 text-sm font-semibold text-edp-iceblue-70 transition hover:bg-edp-iceblue-100/20">
                                Novo Ticket
                            </button>

                            <div class="relative">
                                <button @click="notificationOpen = !notificationOpen; userMenuOpen = false" class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-white transition hover:bg-white/10">
                                    🔔
                                    <span class="absolute -top-1 -right-1 inline-flex h-4 w-4 items-center justify-center rounded-full bg-edp-danger text-[10px] font-semibold">3</span>
                                </button>

                                <div x-cloak x-show="notificationOpen" @click.away="notificationOpen = false" class="absolute right-0 z-50 mt-3 w-72 rounded-2xl border border-white/10 bg-zinc-950/90 p-4 text-xs text-zinc-300 shadow-2xl shadow-black/50 backdrop-blur-xl">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-semibold text-white">Mensagens</h3>
                                        <button class="text-[11px] uppercase tracking-wide text-edp-iceblue-70">Ver todas</button>
                                    </div>
                                    <div class="mt-3 space-y-3">
                                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                            <p class="text-[11px] uppercase tracking-wide text-zinc-500">SLA</p>
                                            <p class="text-sm text-zinc-200">3 tickets em risco vencerão em 40 minutos.</p>
                                        </div>
                                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                            <p class="text-[11px] uppercase tracking-wide text-zinc-500">Comentários</p>
                                            <p class="text-sm text-zinc-200">Juliana respondeu CXHW-2509-0012.</p>
                                        </div>
                                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                            <p class="text-[11px] uppercase tracking-wide text-zinc-500">Alertas</p>
                                            <p class="text-sm text-zinc-200">Integração SICODE sincronizada às 09h50.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="relative">
                                <button @click="userMenuOpen = !userMenuOpen; notificationOpen = false" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/10 text-sm font-semibold text-white">A</button>
                                <div x-cloak x-show="userMenuOpen" @click.away="userMenuOpen = false" class="absolute right-0 z-50 mt-3 w-72 rounded-2xl border border-white/10 bg-zinc-950/90 p-4 text-xs text-zinc-300 shadow-2xl shadow-black/50 backdrop-blur-xl">
                                    <div class="flex items-center gap-3">
                                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/10 text-sm font-semibold text-white">AD</div>
                                        <div class="text-sm text-white">
                                            <p class="font-semibold">Ana Duarte</p>
                                            <p class="text-[11px] text-zinc-500">Gestora Fiscal • Perfil Gestor</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 space-y-2 text-sm text-zinc-300">
                                        <a href="{{ route('control.panel') }}" class="flex items-center justify-between rounded-lg border border-white/10 bg-white/5 px-3 py-2 transition hover:bg-white/10">
                                            <span>Painel de Controle</span>
                                            <span class="text-[11px] text-zinc-500">⌘,</span>
                                        </a>
                                        <button class="w-full rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-left transition hover:bg-white/10">Preferências de layout</button>
                                        <button class="w-full rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-left transition hover:bg-white/10">Sair</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex flex-1 overflow-hidden">
                    <div class="flex-1 overflow-y-auto px-6 py-6">
                        {{ $slot }}
                    </div>

                    @isset($sidePanel)
                        <aside class="hidden w-80 shrink-0 border-l border-white/5 bg-zinc-950/70 backdrop-blur-xl lg:block">
                            <div class="h-full overflow-y-auto p-6">
                                {!! $sidePanel !!}
                            </div>
                        </aside>
                    @endisset
                </main>
            </div>
        </div>

        @livewireScripts
        @stack('scripts')
    </body>
</html>
