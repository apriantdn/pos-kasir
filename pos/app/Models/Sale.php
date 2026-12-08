<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $guarded = [];

    public const METHODS = ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];

    public function items() { return $this->hasMany(SaleItem::class); }
    public function user() { return $this->belongsTo(User::class); }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->payment_method] ?? $this->payment_method;
    }
}
