<?php

namespace App\Livewire\Pages\Tickets;

use Livewire\Component;

class Show extends Component
{
    public array $ticket = [];

    public string $ticketCode;

    public array $timeline;

    public array $comments;

    public array $actions;

    public array $tabs = ['Timeline', 'Comentários', 'Anexos', 'Auditoria'];

    public string $activeTab = 'Timeline';

    public function mount(string $ticketCode): void
    {
        $this->ticketCode = $ticketCode;

        $this->ticket = [
            'code' => 'FNTK-2509-0043',
            'title' => 'Integração SICODE: sincronização falha',
            'status' => 'em_andamento',
            'priority' => 'Crítica',
            'area' => 'Fiscal',
            'type' => 'Incidente',
            'category' => 'Integrações > SICODE',
            'opened_at' => '29/09/2025 08:42',
            'due_at' => '29/09/2025 10:05 (restam 1h23 úteis)',
            'author' => ['name' => 'Leandro Dias', 'origin' => 'SICODE', 'email' => 'leandro@sicode.com'],
            'assignee' => ['name' => 'Juliana Martins', 'avatar' => 'https://i.pravatar.cc/100?img=12'],
            'watchers' => ['Camila Ribeiro', 'Bruno Azevedo'],
            'sla_snapshot' => [
                'base' => '4h úteis (Incidente)',
                'extra' => '+1h categoria',
                'timezone' => 'America/Sao_Paulo',
                'calendar' => 'Jornada padrão corporativa',
            ],
        ];

        $this->timeline = [
            ['time' => '08:42', 'actor' => 'Leandro Dias', 'event' => 'Ticket criado via integração SICODE.', 'detail' => 'Payload validado por Jobs de ingestão.'],
            ['time' => '08:44', 'actor' => 'Juliana Martins', 'event' => 'Assumiu ticket e iniciou troubleshooting.', 'detail' => 'Reverb notificou squad fiscal.'],
            ['time' => '08:55', 'actor' => 'Sistema SLA', 'event' => 'Detectado risco (restam 90min).', 'detail' => 'SweetAlert toast enviado ao gestor.'],
            ['time' => '09:05', 'actor' => 'Camila Ribeiro', 'event' => 'Override parcial: +30min.', 'detail' => 'Registrado para auditoria.'],
        ];

        $this->comments = [
            [
                'author' => 'Juliana Martins',
                'avatar' => 'https://i.pravatar.cc/100?img=12',
                'visibility' => 'public',
                'moment' => 'há 10 minutos',
                'content' => 'Realizei teste no endpoint de provisionamento, retorno 500 com stack trace de autenticação. Acionei equipe SICODE.',
            ],
            [
                'author' => 'Bruno Azevedo',
                'avatar' => null,
                'visibility' => 'internal',
                'moment' => 'há 4 minutos',
                'content' => 'Verificar se a fila de sincronização está com backlog. Horizon aponta pico às 08:30.',
            ],
        ];

        $this->actions = [
            ['label' => 'Mover para outra área', 'icon' => '⇄', 'event' => 'open-transfer-modal'],
            ['label' => 'Pausar ticket', 'icon' => '⏸', 'event' => 'open-pause-modal'],
            ['label' => 'Encerrar com solução', 'icon' => '✔', 'event' => 'open-close-modal'],
            ['label' => 'Adicionar observador', 'icon' => '➕', 'event' => 'open-watcher-modal'],
        ];
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function triggerAction(string $event): void
    {
        $this->dispatch('sweet-alert', [
            'icon' => 'info',
            'title' => 'Mock quando clicar',
            'text' => "Evento '$event' será tratado pelo componente real.",
            'toast' => true,
            'position' => 'bottom-end',
        ]);
    }

    public function render()
    {
        return view('livewire.pages.tickets.show')
            ->layout('layouts.app', [
                'title' => $this->ticket['code'],
                'subTitle' => 'Ficha completa do ticket',
                'sidePanel' => view('livewire.pages.tickets.partials.show-side', [
                    'ticket' => $this->ticket,
                    'actions' => $this->actions,
                    'tabs' => $this->tabs,
                    'activeTab' => $this->activeTab,
                ]),
            ]);
    }
}
