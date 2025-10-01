<?php

namespace App\Livewire\Pages\Admin;

use Livewire\Component;

class Audits extends Component
{
    public array $records;

    public function mount(): void
    {
        $this->records = [
            ['time' => '09:18', 'actor' => 'Juliana Martins', 'action' => 'Atualizou regra SLA tipo Incidente', 'payload' => '{"sla":"4h","extra":"+2h"}', 'entity' => 'ticket_sla_rules#12'],
            ['time' => '08:57', 'actor' => 'Camila Ribeiro', 'action' => 'Concedeu override de SLA (FINC-2509-0201)', 'payload' => '{"delta":"+30m"}', 'entity' => 'sla_overrides#44'],
            ['time' => '08:32', 'actor' => 'Bruno Azevedo', 'action' => 'Criou usuário via SICODE link', 'payload' => '{"user":"psouza@sicodesk.com"}', 'entity' => 'users#221'],
            ['time' => '08:05', 'actor' => 'Sistema', 'action' => 'Reprocessou calendário Pernambuco', 'payload' => '{"feriados":4}', 'entity' => 'holidays#pe'],
        ];
    }

    public function render()
    {
        return view('livewire.pages.admin.audits')
            ->layout('layouts.app', [
                'title' => 'Auditoria',
                'subTitle' => 'Trilha de ações administrativas',
            ]);
    }
}
