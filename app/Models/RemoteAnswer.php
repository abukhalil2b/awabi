<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemoteAnswer extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(RemoteQuestion::class, 'remote_question_id');
    }

    public function contestant()
    {
        return $this->belongsTo(RemoteContestant::class, 'remote_contestant_id');
    }
}
