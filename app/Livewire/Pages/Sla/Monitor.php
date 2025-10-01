<?php

namespace App\Livewire\Pages\Sla;

use Livewire\Component;

class Monitor extends Component
{
    public array $timeline;

    public array $heatmap;

    public function mount(): void
    {
        $this->timeline = [
            ['time' => '09:00', 'area' => 'Fiscal', 'ticket' => 'FNTK-2509-0043', 'event' => 'Entrada em risco de SLA (restam 55 minutos).'],
            ['time' => '09:12', 'area' => 'Financeiro', 'ticket' => 'FINC-2509-0201', 'event' => 'Gestor concedeu +30min via override.'],
            ['time' => '09:20', 'area' => 'Logística', 'ticket' => 'LOGB-2509-0133', 'event' => 'Pausa registrada aguardando fornecedor.'],
            ['time' => '09:33', 'area' => 'Omnichannel', 'ticket' => 'CXHW-2509-0020', 'event' => 'Bot de triagem concluiu etapa; agente notificado.'],
        ];

        $this->heatmap = [
            ['label' => 'Até 30m', 'value' => 8, 'accent' => 'bg-edp-verde-70/30 text-edp-verde-70'],
            ['label' => '30m - 2h', 'value' => 14, 'accent' => 'bg-edp-warning/30 text-edp-warning'],
            ['label' => '2h - 4h', 'value' => 6, 'accent' => 'bg-edp-danger/30 text-edp-danger'],
            ['label' => 'Vencidos', 'value' => 3, 'accent' => 'bg-edp-danger/50 text-white'],
        ];
    }

    public function render()
    {
        return view('livewire.pages.sla.monitor')
            ->layout('layouts.app', [
                'title' => 'SLA Monitorado',
                'subTitle' => 'Linha do tempo e alertas',
            ]);
    }
}
