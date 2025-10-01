<?php

namespace App\Livewire\Pages\User\Tickets;

use Livewire\Component;

class Create extends Component
{
    public array $form = [
        'area' => null,
        'type' => null,
        'category' => null,
        'subcategory' => null,
        'title' => '',
        'description' => '',
        'attachments' => [],
        'priority' => 'Média',
    ];

    public array $areas = ['Fiscal', 'Financeiro', 'Omnichannel', 'Logística'];

    public array $types = ['Incidente', 'Requisição', 'Dúvida'];

    public array $categories = ['Integrações', 'Pagamentos', 'Portal', 'Logística'];

    public array $subcategories = ['SICODE', 'Faturamento', 'Acesso', 'Entrega'];

    public array $priorities = ['Crítica', 'Alta', 'Média', 'Baixa'];

    public bool $acceptedTerms = false;

    public function submit(): void
    {
        $this->dispatch('sweet-alert', [
            'icon' => 'success',
            'title' => 'Mock de abertura',
            'text' => 'O ticket seria criado e o SLA calculado.',
            'toast' => true,
            'position' => 'bottom-end',
        ]);
    }

    public function render()
    {
        return view('livewire.pages.user.tickets.create')
            ->layout('layouts.app', [
                'title' => 'Abrir ticket',
                'subTitle' => 'Assistente passo a passo',
            ]);
    }
}
