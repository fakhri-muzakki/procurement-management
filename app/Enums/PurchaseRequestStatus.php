<?php

namespace App\Enums;

enum PurchaseRequestStatus: string
{
    case DRAFT = 'draft';

    case PENDING_MANAGER = 'pending_manager';
    case PENDING_FINANCE = 'pending_finance';
    case PENDING_PURCHASING = 'pending_purchasing';

    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    case COMPLETED = 'completed';
    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::PENDING_MANAGER => 'Pending Manager Approval',
            self::PENDING_FINANCE => 'Pending Finance Approval',
            self::PENDING_PURCHASING => 'Pending Purchasing',
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
            self::COMPLETED => 'completed',
        };
    }
}
