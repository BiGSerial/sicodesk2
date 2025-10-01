<?php

namespace App\Livewire\Pages\Alerts;

use Livewire\Component;

class Center extends Component
{
    public array $channels;

    public array $playbooks;

    public function mount(): void
    {
        $this->channels = [
            ['name' => 'Slack #squad-fiscal', 'type' => 'Canal', 'status' => true, 'latency' => '150ms'],
            ['name' => 'Email gestores', 'type' => 'Email', 'status' => true, 'latency' => 'Batch 5m'],
            ['name' => 'SMS plantão', 'type' => 'SMS', 'status' => false, 'latency' => 'Sob demanda'],
            ['name' => 'Widget Livewire toast', 'type' => 'Realtime', 'status' => true, 'latency' => 'Instantâneo'],
        ];

        $this->playbooks = [
            ['title' => 'Fora do SLA', 'description' => 'Acionar gestor da área + criar tarefa de revisão', 'last_run' => 'há 12m'],
            ['title' => 'Fila crítica &gt; 50 itens', 'description' => 'Habilitar modo war room e avisar diretor', 'last_run' => 'há 2h'],
            ['title' => 'Integração SICODE falhou', 'description' => 'Abrir ticket incidente + avisar TI', 'last_run' => 'há 43m'],
        ];
    }

    public function render()
    {
        return view('livewire.pages.alerts.center')
            ->layout('layouts.app', [
                'title' => 'Central de Alertas',
                'subTitle' => 'Orquestração de notificações',
            ]);
    }
}
