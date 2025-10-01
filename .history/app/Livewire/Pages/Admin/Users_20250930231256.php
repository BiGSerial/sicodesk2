<?php

namespace App\Livewire\Pages\Admin;

use App\Models\User;
use App\Models\UserDelegation;
use App\Models\UserProfile;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;

class Users extends Component
{
    public const ACCESS_LEVELS = [
        'admin' => 'Administrador',
        'gestor_geral' => 'Gestor Geral',
        'gestor' => 'Gestor',
        'atendente' => 'Atendente',
        'usuario' => 'Usuário',
    ];

    public string $search = '';

    public string $accessLevelFilter = 'all';

    public ?int $selectedUserId = null;

    public array $form = [];

    public array $delegations = [];

    public array $delegationForm = [
        'substitute_user_id' => null,
        'starts_at' => '',
        'ends_at' => '',
    ];

    public function mount(): void
    {
        $firstUser = $this->users->first();

        if ($firstUser) {
            $this->selectUser($firstUser->id);
        }
    }

    public function updatedSearch(): void
    {
        $this->resetSelectionIfHidden();
    }

    public function updatedAccessLevelFilter(): void
    {
        $this->resetSelectionIfHidden();
    }

    public function selectUser(int $userId): void
    {
        $user = User::with(['profile', 'delegationsAsPrincipal.substitute'])->findOrFail($userId);

        $profile = $user->profile ?: UserProfile::create([
            'user_id' => $user->id,
            'access_level' => 'usuario',
        ]);

        $this->selectedUserId = $user->id;
        $this->form = [
            'name' => $user->name,
            'email' => $user->email,
            'access_level' => $profile->access_level,
            'manager_id' => $profile->manager_id,
            'can_create_ticket' => $profile->can_create_ticket,
            'can_triage' => $profile->can_triage,
            'can_transfer' => $profile->can_transfer,
            'can_update_ticket' => $profile->can_update_ticket,
            'can_change_priority' => $profile->can_change_priority,
            'can_reassign' => $profile->can_reassign,
            'can_approve' => $profile->can_approve,
            'active' => $profile->active,
        ];

        $this->delegations = $user->delegationsAsPrincipal
            ->sortByDesc('starts_at')
            ->map(function (User $delegation) {
                return [
                    'id' => $delegation->id,
                    'substitute' => $delegation->substitute->name ?? '—',
                    'starts_at' => $delegation->starts_at?->format('d/m/Y H:i'),
                    'ends_at' => $delegation->ends_at?->format('d/m/Y H:i') ?? 'Indefinido',
                    'active' => $delegation->active,
                ];
            })
            ->values()
            ->all();

        $this->delegationForm = [
            'substitute_user_id' => null,
            'starts_at' => now()->format('Y-m-d\TH:i'),
            'ends_at' => null,
        ];
    }

    public function saveProfile(): void
    {
        if (! $this->selectedUserId) {
            return;
        }

        $validated = validator(
            $this->form,
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email'],
                'access_level' => ['required', 'in:'.implode(',', array_keys(self::ACCESS_LEVELS))],
                'manager_id' => ['nullable', 'exists:users,id'],
                'can_create_ticket' => ['boolean'],
                'can_triage' => ['boolean'],
                'can_transfer' => ['boolean'],
                'can_update_ticket' => ['boolean'],
                'can_change_priority' => ['boolean'],
                'can_reassign' => ['boolean'],
                'can_approve' => ['boolean'],
                'active' => ['boolean'],
            ]
        )->validate();

        $user = User::findOrFail($this->selectedUserId);
        $user->fill(Arr::only($validated, ['name', 'email']))->save();

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'access_level' => $validated['access_level'],
                'manager_id' => $validated['manager_id'] ?: null,
                'can_create_ticket' => (bool) ($validated['can_create_ticket'] ?? false),
                'can_triage' => (bool) ($validated['can_triage'] ?? false),
                'can_transfer' => (bool) ($validated['can_transfer'] ?? false),
                'can_update_ticket' => (bool) ($validated['can_update_ticket'] ?? false),
                'can_change_priority' => (bool) ($validated['can_change_priority'] ?? false),
                'can_reassign' => (bool) ($validated['can_reassign'] ?? false),
                'can_approve' => (bool) ($validated['can_approve'] ?? false),
                'active' => (bool) ($validated['active'] ?? false),
            ]
        );

        $this->dispatch('sweet-alert', [
            'icon' => 'success',
            'title' => 'Perfil atualizado',
            'text' => 'As permissões foram salvas com sucesso.',
            'toast' => true,
            'position' => 'bottom-end',
        ]);

        $this->selectUser($user->id);
    }

    public function createDelegation(): void
    {
        if (! $this->selectedUserId) {
            return;
        }

        $validator = validator(
            $this->delegationForm,
            [
                'substitute_user_id' => ['required', 'exists:users,id'],
                'starts_at' => ['required', 'date'],
                'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            ],
            [],
            ['substitute_user_id' => 'substituto']
        );

        $validator->after(function ($validator) {
            $substituteId = (int) ($this->delegationForm['substitute_user_id'] ?? 0);

            if ($this->selectedUserId === $substituteId) {
                $validator->errors()->add('substitute_user_id', 'O substituto deve ser diferente do usuário titular.');
            }
        });

        $payload = $validator->validate();

        UserDelegation::create([
            'principal_user_id' => $this->selectedUserId,
            'substitute_user_id' => $payload['substitute_user_id'],
            'starts_at' => Carbon::parse($payload['starts_at']),
            'ends_at' => $payload['ends_at'] ? Carbon::parse($payload['ends_at']) : null,
            'active' => true,
        ]);

        $this->dispatch('sweet-alert', [
            'icon' => 'success',
            'title' => 'Substituição registrada',
            'text' => 'As demandas abertas serão encaminhadas ao substituto.',
            'toast' => true,
            'position' => 'bottom-end',
        ]);

        $this->selectUser($this->selectedUserId);
    }

    public function toggleDelegation(int $delegationId): void
    {
        $delegation = UserDelegation::where('principal_user_id', $this->selectedUserId)
            ->findOrFail($delegationId);

        $delegation->update(['active' => ! $delegation->active]);

        $this->selectUser($this->selectedUserId);
    }

    public function getUsersProperty()
    {
        $operator = $this->likeOperator();

        $query = User::query()
            ->with(['profile.manager'])
            ->when($this->search, function ($q) use ($operator) {
                $term = '%'.$this->search.'%';
                $q->where(function ($inner) use ($operator, $term) {
                    $inner->where('name', $operator, $term)
                        ->orWhere('email', $operator, $term);
                });
            })
            ->when($this->accessLevelFilter !== 'all', function ($q) {
                $q->whereHas('profile', function ($profile) {
                    $profile->where('access_level', $this->accessLevelFilter);
                });
            })
            ->orderBy('name');

        return $query->get();
    }

    public function getManagerOptionsProperty()
    {
        return UserProfile::query()
            ->whereIn('access_level', ['gestor', 'gestor_geral', 'admin'])
            ->with('user')
            ->get()
            ->map(fn ($profile) => [
                'id' => $profile->user_id,
                'name' => $profile->user->name,
                'access_level' => $profile->access_level,
            ]);
    }

    private function resetSelectionIfHidden(): void
    {
        if ($this->selectedUserId && ! $this->users->firstWhere('id', $this->selectedUserId)) {
            $this->selectedUserId = null;
            $this->form = [];
            $this->delegations = [];
        }
    }

    private function likeOperator(): string
    {
        return config('database.default') === 'pgsql' ? 'ilike' : 'like';
    }


    public function render()
    {
        return view('livewire.pages.admin.users', [
            'users' => $this->users,
            'managerOptions' => $this->managerOptions,
        ]);
    }

    public function layout(): string
    {
        return 'layouts.app';
    }
    
    public function layoutData(): array
    {
        return [
            'title' => 'Usuários & Acessos',
            'subTitle' => 'Governança de perfis e permissões',
        ];
    }
}
