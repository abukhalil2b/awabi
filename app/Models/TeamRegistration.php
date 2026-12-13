<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamRegistration extends Model
{
    protected $fillable = [
        'leader_name',
        'leader_phone',
        'leader_age',
        'member_1',
        'member_2',
        'member_3',
        'agreed_terms',
        'agreed_at',
    ];

    protected $casts = [
        'agreed_terms' => 'boolean',
        'agreed_at' => 'datetime',
    ];
}
