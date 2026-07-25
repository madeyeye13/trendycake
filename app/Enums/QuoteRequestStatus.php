<?php

namespace App\Enums;

enum QuoteRequestStatus: string
{
    case Pending = 'pending';
    case Quoted = 'quoted';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending Review',
            self::Quoted => 'Quote Sent',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
        };
    }
}