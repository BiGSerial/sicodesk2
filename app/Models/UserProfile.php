<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'access_level',
        'manager_id',
        'can_create_ticket',
        'can_triage',
        'can_transfer',
        'can_update_ticket',
        'can_change_priority',
        'can_reassign',
        'can_approve',
        'active',
    ];

    protected $casts = [
        'can_create_ticket' => 'boolean',
        'can_triage' => 'boolean',
        'can_transfer' => 'boolean',
        'can_update_ticket' => 'boolean',
        'can_change_priority' => 'boolean',
        'can_reassign' => 'boolean',
        'can_approve' => 'boolean',
        'active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
