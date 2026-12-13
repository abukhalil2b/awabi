<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $guarded = [];

    protected $casts = [
        'closes_at' => 'datetime',
        'paused_remaining' => 'integer',
    ];

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function cate()
    {
        return $this->belongsTo(Cate::class);
    }

    public function isTimeExpired(): bool
    {
        if ($this->status !== 'open') {
            return true;
        }

        if ($this->paused_remaining === null && $this->closes_at !== null && now()->greaterThan($this->closes_at)) {
            return true;
        }

        return false;
    }

    /**
     * يُغلق السؤال تلقائياً في قاعدة البيانات إن انتهى وقته ويعيد true إذا لم يعد متاحاً للإجابة.
     */
    public function closeIfExpired(): bool
    {
        if ($this->status !== 'open') {
            return true;
        }

        if ($this->paused_remaining === null && $this->closes_at !== null && now()->greaterThan($this->closes_at)) {
            $this->update([
                'status' => 'close',
                'paused_remaining' => null,
            ]);

            return true;
        }

        return false;
    }

    public function remainingSeconds(): ?int
    {
        if ($this->isTimeExpired()) {
            return 0;
        }

        if ($this->paused_remaining !== null) {
            return (int) $this->paused_remaining;
        }

        if ($this->closes_at !== null) {
            return (int) max(0, now()->diffInSeconds($this->closes_at, false));
        }

        return null;
    }
}
