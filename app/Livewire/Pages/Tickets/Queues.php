<?php

namespace App\Livewire\Pages\Tickets;

use Livewire\Component;

class Queues extends Component
{
    public array $channels;

    public array $agents;

    public array $tabs = ['Canais', 'Distribuição', 'Condições'];

    public string $activeTab = 'Distribuição';

    public function mount(): void
    {
        $this->channels = [
            ['label' => 'Tickets', 'threshold' => 10, 'unit' => 'itens'],
            ['label' => 'Chamadas', 'threshold' => 3, 'unit' => 'ligações'],
            ['label' => 'Chats', 'threshold' => 5, 'unit' => 'sessões'],
        ];

        $this->agents = [
            ['name' => 'Helena Goodman', 'tickets' => 8, 'calls' => 1, 'chats' => 4, 'status' => 'Disponível'],
            ['name' => 'Mattie Fox', 'tickets' => 10, 'calls' => 1, 'chats' => 3, 'status' => 'Atendimento'],
            ['name' => 'Virgie Hines', 'tickets' => 5, 'calls' => 0, 'chats' => 2, 'status' => 'Disponível'],
            ['name' => 'Paulo Sousa', 'tickets' => 12, 'calls' => 2, 'chats' => 4, 'status' => 'Excedido'],
        ];
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.pages.tickets.queues')
            ->layout('layouts.app', [
                'title' => 'Distribuição de Filas',
                'subTitle' => 'Balanceamento inteligente por canal',
                'sidePanel' => view('livewire.pages.tickets.partials.queues-help', [
                    'tabs' => $this->tabs,
                    'activeTab' => $this->activeTab,
                ]),
            ]);
    }
}
