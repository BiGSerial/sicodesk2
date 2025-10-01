<?php

namespace App\Livewire\Pages\User;

use Livewire\Component;

class Dashboard extends Component
{
    public array $stats;

    public array $tickets;

    public function mount(): void
    {
        $this->stats = [
            ['label' => 'Meus tickets abertos', 'value' => 4, 'accent' => 'bg-edp-iceblue-100/20 text-edp-iceblue-70', 'detail' => '2 aguardando resposta'],
            ['label' => 'Pendentes de retorno', 'value' => 1, 'accent' => 'bg-edp-warning/20 text-edp-warning', 'detail' => 'Responder até 18h'],
            ['label' => 'Resolvidos este mês', 'value' => 9, 'accent' => 'bg-edp-verde-70/20 text-edp-verde-70', 'detail' => '+3 vs mês passado'],
        ];

        $this->tickets = [
            ['code' => 'CXHW-2509-0012', 'title' => 'Erro ao acessar portal do cliente', 'status' => 'Aguardando equipe Fiscal', 'updated' => 'há 6 minutos', 'sla' => 'vence em 3h', 'priority' => 'Alta'],
            ['code' => 'FNTK-2509-0043', 'title' => 'Integração SICODE: sincronização falha', 'status' => 'Em tratamento técnico', 'updated' => 'há 12 minutos', 'sla' => 'restam 1h', 'priority' => 'Crítica'],
            ['code' => 'SUPP-2509-0081', 'title' => 'Dúvida sobre relatórios', 'status' => 'Aguardando seu retorno', 'updated' => 'há 2 horas', 'sla' => 'pausado', 'priority' => 'Média'],
        ];
    }

    public function render()
    {
        return view('livewire.pages.user.dashboard')
            ->layout('layouts.app', [
                'title' => 'Área do Usuário',
                'subTitle' => 'Acompanhe seus tickets',
            ]);
    }
}
