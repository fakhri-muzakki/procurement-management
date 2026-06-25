<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\ApprovalAction;

class ApprovalHistory extends Model
{
    use HasUlids;

    protected $guarded = [];

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }


    protected function casts(): array
    {
        return [
            'action' => ApprovalAction::class,
            'acted_at' => 'datetime',
        ];
    }
}
