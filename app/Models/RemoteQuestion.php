<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemoteQuestion extends Model
{
    public const DRAFT = 'draft';
    public const OPEN = 'open';
    public const CLOSED = 'closed';

    protected $guarded = [];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function answers()
    {
        return $this->hasMany(RemoteAnswer::class);
    }

    /** الخيارات المتاحة (C و D اختياريان) */
    public function options(): array
    {
        return collect(['A', 'B', 'C', 'D'])
            ->filter(fn ($letter) => filled($this->{$letter}))
            ->mapWithKeys(fn ($letter) => [$letter => $this->{$letter}])
            ->all();
    }

    public function isDraft(): bool
    {
        return $this->status === self::DRAFT;
    }

    public function isOpen(): bool
    {
        return $this->status === self::OPEN;
    }

    public function isClosed(): bool
    {
        return $this->status === self::CLOSED;
    }

    public static function current(): ?self
    {
        return static::where('status', self::OPEN)->latest('opened_at')->first();
    }
}
