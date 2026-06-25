<?php

namespace App\Models;

use App\Enums\ApprovalAction;
use App\Enums\PurchaseRequestStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Override;

class PurchaseRequest extends Model
{
    use HasUlids;

    protected $guarded = [];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

    public function approvalHistories(): HasMany
    {
        return $this->hasMany(ApprovalHistory::class);
    }

    // Agak beda
    public function purchaseOrder(): HasOne
    {
        return $this->hasOne(PurchaseOrder::class);
    }

    protected function casts(): array
    {
        return [
            'status' => PurchaseRequestStatus::class,
            'submitted_at' => 'datetime',
        ];
    }

    #[Override]
    protected static function booted()
    {
        static::creating(function ($purchaseRequest) {
            $purchaseRequest->request_no =
                'PR-' . now()->format('YmdHis');
        });
    }

    public function approveByManager(): void
    {
        $this->update([
            'status' => PurchaseRequestStatus::PENDING_FINANCE,
        ]);

        ApprovalHistory::create([
            'purchase_request_id' => $this->id,
            'approver_id' => auth()->id(),
            'action' => ApprovalAction::APPROVED,
            'acted_at' => now(),
        ]);
    }

    public function approveByFinance(): void
    {
        $this->update([
            'status' => PurchaseRequestStatus::PENDING_PURCHASING,
        ]);

        ApprovalHistory::create([
            'purchase_request_id' => $this->id,
            'approver_id' => auth()->id(),
            'action' => ApprovalAction::APPROVED,
            'acted_at' => now(),
        ]);
    }

    public function reject(string $notes = null): void
    {
        $this->update([
            'status' => PurchaseRequestStatus::REJECTED,
        ]);

        ApprovalHistory::create([
            'purchase_request_id' => $this->id,
            'approver_id' => auth()->id(),
            'action' => ApprovalAction::REJECTED,
            'notes' => $notes,
            'acted_at' => now(),
        ]);
    }

    public function rejectByFinance(string $notes): void
    {
        $this->update([
            'status' => PurchaseRequestStatus::REJECTED,
        ]);

        ApprovalHistory::create([
            'purchase_request_id' => $this->id,
            'approver_id' => auth()->id(),
            'action' => ApprovalAction::REJECTED,
            'notes' => $notes,
            'acted_at' => now(),
        ]);
    }

    // public function markAsCompleted(): void
    // {
    //     $this->update([
    //         'status' => PurchaseRequestStatus::COMPLETED,
    //     ]);
    // }

    public function completeAfterPurchaseOrderCreated(): void
    {
        $this->update([
            'status' => PurchaseRequestStatus::COMPLETED,
        ]);

        ApprovalHistory::create([
            'purchase_request_id' => $this->id,
            'approver_id' => auth()->id(),
            'action' => ApprovalAction::APPROVED,
            'notes' => 'Purchase Order Created',
            'acted_at' => now(),
        ]);
    }
}
