<?php

namespace App\Livewire\Pages\Agent;

use Livewire\Component;

class Workspace extends Component
{
    public array $metrics;

    public array $assigned;

    public array $queues;

    public array $quickMacros;

    public array $activity;

    public function mount(): void
    {
        $this->metrics = [
            ['label' => 'Tickets em foco', 'value' => 3, 'detail' => '2 escalados', 'accent' => 'bg-edp-warning/20 text-edp-warning'],
            ['label' => 'Pendentes de resposta', 'value' => 5, 'detail' => 'SLA médio 22m', 'accent' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70'],
            ['label' => 'Tempo médio hoje', 'value' => '17m', 'detail' => '-6m vs ontem', 'accent' => 'bg-edp-verde-70/20 text-edp-verde-70'],
        ];

        $this->assigned = [
            ['code' => 'CXHW-2509-0012', 'title' => 'Erro ao acessar portal do cliente', 'status' => 'Em atendimento', 'priority' => 'Alta', 'sla' => 'vence em 2h', 'channel' => 'Portal', 'last_event' => 'Cliente anexou print', 'tags' => ['Portal', 'Omnichannel']],
            ['code' => 'FNTK-2509-0043', 'title' => 'Integração SICODE: sincronização falha', 'status' => 'Diagnóstico', 'priority' => 'Crítica', 'sla' => 'restam 58m', 'channel' => 'Integração', 'last_event' => 'Gestor concedeu +30min', 'tags' => ['SICODE', 'Fiscal']],
            ['code' => 'SUPP-2509-0081', 'title' => 'Dúvida sobre relatórios', 'status' => 'Aguardando retorno', 'priority' => 'Média', 'sla' => 'pausado', 'channel' => 'Chat', 'last_event' => 'Aguardando confirmação do cliente', 'tags' => ['Reporting']],
        ];

        $this->queues = [
            ['label' => 'Backlog', 'count' => 7, 'description' => 'Tickets ainda não iniciados', 'accent' => 'bg-white/10'],
            ['label' => 'Monitoramento SLA', 'count' => 2, 'description' => 'Risco &lt; 1h', 'accent' => 'bg-edp-warning/20 text-edp-warning'],
            ['label' => 'Follow-up', 'count' => 4, 'description' => 'Esperando cliente', 'accent' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70'],
        ];

        $this->quickMacros = [
            ['name' => 'Solicitar log adicional', 'shortcut' => '⌘+1', 'description' => 'Envia mensagem pedindo log detalhado e link para upload.'],
            ['name' => 'Encaminhar para Fiscal', 'shortcut' => '⌘+2', 'description' => 'Registra transferência e aciona gestor da área.'],
            ['name' => 'Encerrar com solução padrão', 'shortcut' => '⌘+3', 'description' => 'Utiliza template de solução e fecha ticket.'],
        ];

        $this->activity = [
            ['time' => '09:32', 'event' => 'Cliente respondeu ticket CXHW-2509-0012', 'type' => 'comment'],
            ['time' => '09:24', 'event' => 'Transferência aprovada para squad Fiscal', 'type' => 'transfer'],
            ['time' => '09:10', 'event' => 'Job recalculou SLA de FNTK-2509-0043', 'type' => 'sla'],
        ];
    }

    public function triggerMacro(string $macro): void
    {
        $this->dispatch('sweet-alert', [
            'icon' => 'info',
            'title' => 'Mock de macro',
            'text' => "A macro '{$macro}' seria executada nesta etapa.",
            'toast' => true,
            'position' => 'bottom-end',
        ]);
    }

    public function render()
    {
        return view('livewire.pages.agent.workspace')
            ->layout('layouts.app', [
                'title' => 'Desk do Agente',
                'subTitle' => 'Foco em atendimento',
                'sidePanel' => view('livewire.pages.agent.partials.side', [
                    'queues' => $this->queues,
                    'macros' => $this->quickMacros,
                    'activity' => $this->activity,
                ]),
            ]);
    }
}
