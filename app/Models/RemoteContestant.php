<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class RemoteContestant extends Authenticatable
{
    protected $fillable = [
        'name',
        'phone',
        'password',
        'state_id',
        'agreed_terms_at',
        'password_changed',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'agreed_terms_at' => 'datetime',
        'password_changed' => 'boolean',
        'password' => 'hashed',
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function answers()
    {
        return $this->hasMany(RemoteAnswer::class);
    }

    /**
     * توحيد صيغة رقم الهاتف العُماني: حذف الرموز والمسافات ومفتاح الدولة 968.
     */
    public static function normalizePhone(?string $phone): string
    {
        // تحويل الأرقام العربية/الهندية إن وُجدت ثم حذف أي رمز غير رقمي
        $digits = preg_replace('/\D+/', '', strtr((string) $phone, ['٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']));

        if (strlen($digits) === 13 && str_starts_with($digits, '00968')) {
            $digits = substr($digits, 5);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '968')) {
            $digits = substr($digits, 3);
        }

        return $digits;
    }
}
