<?php
namespace App\Traits;

use Illuminate\Support\Str;

trait GeneratesBookingNumberTrait
{
    public static function bootGeneratesBookingNumberTrait(): void
    {
        static::creating(function ($model) {
            if (empty($model->booking_number)) {
                $model->booking_number = static::generateBookingNumber();
            }
        });
    }

    protected static function generateBookingNumber(): string
    {
        $prefix = 'BOK';
        $date = now()->format('ymd');
        $random = strtoupper(Str::random(8));
        return "{$prefix}-{$date}-{$random}";
    }
}
