<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDelegation extends Model
{
    use HasFactory;

    protected $fillable = [
        'principal_user_id',
        'substitute_user_id',
        'starts_at',
        'ends_at',
        'active',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'active' => 'boolean',
    ];

    public function principal()
    {
        return $this->belongsTo(User::class, 'principal_user_id');
    }

    public function substitute()
    {
        return $this->belongsTo(User::class, 'substitute_user_id');
    }
}
