<?php
namespace App\Traits;

use Illuminate\Support\Str;

trait GeneratesTicketNumberTrait
{
    public static function bootGeneratesTicketNumberTrait(): void
    {
        static::creating(function ($model) {
            if (empty($model->ticket_number)) {
                $model->ticket_number = static::generateTicketNumber();
            }
        });
    }

    protected static function generateTicketNumber(): string
    {
        $prefix = 'TKT';
        $date = now()->format('ymd');
        $random = strtoupper(Str::random(6));
        return "{$prefix}-{$date}-{$random}";
    }
}
