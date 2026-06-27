<?php
namespace App\Enums;

enum PromotionType: string
{
    case Seasonal = 'seasonal';
    case Promotional = 'promotional';
    case Loyalty = 'loyalty';
    case Referral = 'referral';

    public function label(): string
    {
        return match ($this) {
            self::Seasonal => 'Seasonal',
            self::Promotional => 'Promotional',
            self::Loyalty => 'Loyalty Rewards',
            self::Referral => 'Referral Program',
        };
    }
}
