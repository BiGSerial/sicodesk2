<?php

namespace App\Livewire\Pages\Tickets;

use Livewire\Component;

class Index extends Component
{
    public array $board;

    public array $teamLoad;

    public function mount(): void
    {
        $this->board = [
            [
                'status' => 'Aberto',
                'color' => 'bg-edp-iceblue-100/15 text-edp-iceblue-50 border-edp-iceblue-100/40',
                'items' => [
                    [
                        'code' => 'FINC-2509-0201',
                        'title' => 'Solicitação de adiantamento - filial Recife',
                        'owner' => 'Squad Financeiro',
                        'tags' => ['Financeiro', 'SLA 8h'],
                        'sla' => 'vence em 5h',
                        'priority' => 'Alta',
                        'updates' => 'Atualizado há 6 min • aguardando documentação.',
                    ],
                    [
                        'code' => 'LOGB-2509-0133',
                        'title' => 'Integração transportadora BRX falhou',
                        'owner' => 'Time Warehouse',
                        'tags' => ['Logística', 'Integração'],
                        'sla' => 'vence em 3h',
                        'priority' => 'Crítica',
                        'updates' => 'Reverb emitiu alerta de repetição (x4).',
                    ],
                ],
            ],
            [
                'status' => 'Em andamento',
                'color' => 'bg-edp-verde-70/15 text-edp-verde-70 border-edp-verde-70/30',
                'items' => [
                    [
                        'code' => 'CXHW-2509-0020',
                        'title' => 'Erro 504 no portal do parceiro',
                        'owner' => 'NOC Omnichannel',
                        'tags' => ['Omnichannel'],
                        'sla' => 'restam 2h úteis',
                        'priority' => 'Alta',
                        'updates' => 'Agente Juliana M. em call com fornecedor.',
                    ],
                    [
                        'code' => 'SERV-2509-0044',
                        'title' => 'Implantação novo agente SICODE',
                        'owner' => 'Squad Enablement',
                        'tags' => ['Onboarding'],
                        'sla' => 'pausado (restam 6h)',
                        'priority' => 'Média',
                        'updates' => 'Dependência aguardando aprovação Gestor Geral.',
                    ],
                ],
            ],
            [
                'status' => 'Pausado',
                'color' => 'bg-edp-warning/15 text-edp-warning border-edp-warning/40',
                'items' => [
                    [
                        'code' => 'AUDT-2509-0007',
                        'title' => 'Auditoria SLA - lote varejo Sul',
                        'owner' => 'Analista SLA',
                        'tags' => ['Auditoria', 'SLA'],
                        'sla' => 'retorna 10h10',
                        'priority' => 'Média',
                        'updates' => 'Pendência de resposta do gestor de área.',
                    ],
                ],
            ],
            [
                'status' => 'Finalizado',
                'color' => 'bg-zinc-800 text-zinc-200 border-white/10',
                'items' => [
                    [
                        'code' => 'REQ-2509-0321',
                        'title' => 'Acesso temporário concedido via SweetAlert confirmações',
                        'owner' => 'SecOps',
                        'tags' => ['Acesso'],
                        'sla' => 'resolvido em 1h12',
                        'priority' => 'Baixa',
                        'updates' => 'Knowledge base atualizada automaticamente.',
                    ],
                ],
            ],
        ];

        $this->teamLoad = [
            ['label' => 'Squad Financeiro', 'tickets' => 12, 'sla' => '92% dentro do prazo', 'trend' => '+4%'],
            ['label' => 'Time Warehouse', 'tickets' => 9, 'sla' => '85% dentro', 'trend' => '-3%'],
            ['label' => 'NOC Omnichannel', 'tickets' => 7, 'sla' => '96% dentro', 'trend' => '+2%'],
            ['label' => 'Enablement', 'tickets' => 5, 'sla' => '89% dentro', 'trend' => '+1%'],
        ];
    }

    public function render()
    {
        return view('livewire.pages.tickets.index')
            ->layout('layouts.app', [
                'title' => 'Operação de Tickets',
                'subTitle' => 'Painel consolidado das filas',
                'sidePanel' => view('livewire.pages.tickets.partials.summary', [
                    'teamLoad' => $this->teamLoad,
                ]),
            ]);
    }
}
