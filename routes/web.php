<?php

use App\Livewire\Pages\Admin\Audits;
use App\Livewire\Pages\Admin\Users;
use App\Livewire\Pages\Alerts\Center;
use App\Livewire\Pages\Dashboard\Overview;
use App\Livewire\Pages\Control\Panel as ControlPanel;
use App\Livewire\Pages\Sla\Monitor;
use App\Livewire\Pages\Sla\Parameters;
use App\Livewire\Pages\Agent\Workspace as AgentWorkspace;
use App\Livewire\Pages\Tickets\Index as TicketsIndex;
use App\Livewire\Pages\Tickets\Queues;
use App\Livewire\Pages\Tickets\Show as TicketShow;
use App\Livewire\Pages\User\Dashboard as UserDashboard;
use App\Livewire\Pages\User\Tickets\Create as UserTicketCreate;
use Illuminate\Support\Facades\Route;

Route::get('/', Overview::class)->name('dashboard');

Route::get('/tickets', TicketsIndex::class)->name('tickets.index');
Route::get('/tickets/queues', Queues::class)->name('tickets.queues');

Route::get('/sla/monitor', Monitor::class)->name('sla.monitor');
Route::get('/sla/parameters', Parameters::class)->name('sla.parameters');

Route::get('/alertas', Center::class)->name('alerts.center');
Route::get('/painel', ControlPanel::class)->name('control.panel');

Route::get('/admin/users', Users::class)->name('admin.users');
Route::get('/admin/audits', Audits::class)->name('admin.audits');

Route::get('/tickets/{ticketCode}', TicketShow::class)->name('tickets.show');

Route::get('/portal', UserDashboard::class)->name('user.dashboard');
Route::get('/agent/workspace', AgentWorkspace::class)->name('agent.workspace');
Route::get('/portal/tickets/novo', UserTicketCreate::class)->name('user.tickets.create');
