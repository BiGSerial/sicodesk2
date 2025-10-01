<?php

namespace App\Livewire\Pages\Control;

use Livewire\Component;

class Panel extends Component
{
    public array $user;

    public array $preferences;

    public function mount(): void
    {
        $this->user = [
            'name' => 'Ana Duarte',
            'email' => 'ana.duarte@sicodesk.com',
            'role' => 'gestor',
            'role_label' => 'Gestora Fiscal',
            'avatar' => null,
            'manager' => 'Juliana Martins',
            'area' => 'Fiscal',
            'timezone' => 'America/Sao_Paulo',
        ];

        $this->preferences = [
            'theme' => 'dark',
            'density' => 'conforto',
            'notifications' => ['email' => true, 'push' => true, 'sms' => false],
        ];
    }

    public function updatePassword(): void
    {
        $this->dispatch('sweet-alert', [
            'icon' => 'success',
            'title' => 'Senha atualizada (mock)',
            'text' => 'No fluxo real validaremos a senha atual e confirmaremos.',
            'toast' => true,
            'position' => 'bottom-end',
        ]);
    }

    public function updateProfile(): void
    {
        $this->dispatch('sweet-alert', [
            'icon' => 'success',
            'title' => 'Perfil atualizado (mock)',
            'text' => 'Foto e dados seriam persistidos no armazenamento configurado.',
            'toast' => true,
            'position' => 'bottom-end',
        ]);
    }

    public function render()
    {
        return view('livewire.pages.control.panel')
            ->layout('layouts.app', [
                'title' => 'Painel de Controle',
                'subTitle' => 'Preferências e identidade',
            ]);
    }
}
