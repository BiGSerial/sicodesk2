<?php

namespace App\Livewire\Pages\Dashboard;

use Livewire\Component;

class Overview extends Component
{
    public array $metrics;

    public array $tickets;

    public array $filters;

    public function mount(): void
    {
        $this->metrics = [
            ['label' => 'Tickets hoje', 'value' => 28, 'delta' => '+12%', 'trend' => 'up', 'accent' => 'edp-iceblue-100'],
            ['label' => 'Em SLA', 'value' => '82%', 'delta' => '-3%', 'trend' => 'down', 'accent' => 'edp-verde-70'],
            ['label' => 'Pendentes críticos', 'value' => 9, 'delta' => '+2', 'trend' => 'up', 'accent' => 'edp-danger'],
            ['label' => 'Tempo médio 1ª resposta', 'value' => '42m', 'delta' => '-7m', 'trend' => 'down', 'accent' => 'edp-warning'],
        ];

        $this->tickets = [
            [
                'code' => 'CXHW-2509-0012',
                'title' => 'Erro ao acessar portal do cliente',
                'badges' => ['Novo', 'Customer'],
                'status' => 'aberto',
                'priority' => 'alta',
                'assignee' => 'Paulo S.',
                'avatar' => null,
                'opened_at' => 'há 6 minutos',
                'due_in' => 'vence em 3h',
                'timeline' => 'Esperando equipe Fiscal',
            ],
            [
                'code' => 'FNTK-2509-0043',
                'title' => 'Integração SICODE: sincronização falha',
                'badges' => ['Escalado', 'TI'],
                'status' => 'em_andamento',
                'priority' => 'critica',
                'assignee' => 'Juliana M.',
                'avatar' => 'https://i.pravatar.cc/100?img=12',
                'opened_at' => 'há 24 minutos',
                'due_in' => 'vence em 1h',
                'timeline' => 'Livewire broadcast acionado',
            ],
            [
                'code' => 'LOGB-2509-0128',
                'title' => 'Rastreio logística externa - lote 89',
                'badges' => ['Customer respondeu'],
                'status' => 'pendente_retorno',
                'priority' => 'media',
                'assignee' => 'Time Warehouse',
                'avatar' => null,
                'opened_at' => 'há 2h',
                'due_in' => 'pausado (restam 5h úteis)',
                'timeline' => 'Aguardando informações do fornecedor',
            ],
            [
                'code' => 'FINC-2509-0199',
                'title' => 'Requerimento de nota complementar',
                'badges' => ['Financeiro'],
                'status' => 'aberto',
                'priority' => 'baixa',
                'assignee' => 'Camila R.',
                'avatar' => 'https://i.pravatar.cc/100?img=32',
                'opened_at' => 'há 1 dia',
                'due_in' => 'vence amanhã',
                'timeline' => 'Retornado ao solicitante com checklist',
            ],
        ];

        $this->filters = [
            'Agentes' => ['Todos', 'Disponíveis', 'Minha equipe'],
            'Grupos' => ['Omnichannel', 'Fiscal', 'Financeiro', 'Logística'],
            'Criados' => ['Últimas 24h', 'Últimos 7 dias', 'Últimos 30 dias'],
            'SLA' => ['Dentro do prazo', 'Até 2h', 'Vencidos'],
            'Status' => ['Aberto', 'Em andamento', 'Pausado', 'Finalizado'],
            'Prioridade' => ['Crítica', 'Alta', 'Média', 'Baixa'],
            'Tipo' => ['Incidente', 'Requisição', 'Alerta'],
            'Tags' => ['Integração', 'Financeiro', 'Omnichannel', 'SLA'],
        ];
    }

    public function notifySlaDrift(): void
    {
        $this->dispatch('sweet-alert', [
            'icon' => 'info',
            'title' => 'Monitoramento SLA',
            'text' => 'Jobs do Horizon recalcularam 3 tickets com risco de estouro.',
            'toast' => true,
            'position' => 'bottom-end',
        ]);
    }

    public function render()
    {
        return view('livewire.pages.dashboard.overview')
            ->layout('layouts.app', [
                'title' => 'Visão geral operacional',
                'subTitle' => 'Monitoramento em tempo real',
                'sidePanel' => view('livewire.pages.dashboard.partials.filters', [
                    'filters' => $this->filters,
                ]),
            ]);
    }
}
