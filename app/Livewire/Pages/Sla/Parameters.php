<?php

namespace App\Livewire\Pages\Sla;

use Livewire\Component;

class Parameters extends Component
{
    public array $schedules;

    public array $rules;

    public array $regions;

    public function mount(): void
    {
        $this->schedules = [
            ['name' => 'Padrão Corporativo', 'timezone' => 'America/Sao_Paulo', 'hours' => '08h às 18h', 'areas' => ['Omnichannel', 'Financeiro']],
            ['name' => 'Plantão 24/7', 'timezone' => 'UTC', 'hours' => '24 horas', 'areas' => ['NOC', 'Sustentação']],
            ['name' => 'Regional Nordeste', 'timezone' => 'America/Fortaleza', 'hours' => '09h às 17h', 'areas' => ['Fiscal']],
        ];

        $this->rules = [
            ['scope' => 'Tipo', 'reference' => 'Incidente', 'sla' => '4h úteis', 'extra' => '+2h (alta)', 'active' => true],
            ['scope' => 'Categoria', 'reference' => 'Financeiro > Pagamentos', 'sla' => '8h úteis', 'extra' => '+1h (preferencial)', 'active' => true],
            ['scope' => 'Subcategoria', 'reference' => 'Logística > Entregas > Express', 'sla' => '2h úteis', 'extra' => '0h', 'active' => true],
        ];

        $this->regions = [
            ['name' => 'Brasil (federal)', 'type' => 'Nacional', 'count' => 12],
            ['name' => 'Pernambuco', 'type' => 'Estadual', 'count' => 4],
            ['name' => 'Fortaleza', 'type' => 'Municipal', 'count' => 3],
        ];
    }

    public function render()
    {
        return view('livewire.pages.sla.parameters')
            ->layout('layouts.app', [
                'title' => 'Parâmetros de SLA',
                'subTitle' => 'Jornadas, feriados e regras',
            ]);
    }
}
