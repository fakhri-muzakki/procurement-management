<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasUlids, SoftDeletes;

    protected $guarded = [];

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Vendor $vendor) {
            $vendor->code = self::generateCode();
        });
    }

    public static function generateCode(): string
    {
        $count = self::count() + 1;

        return sprintf('VND-%04d', $count);
    }
}
