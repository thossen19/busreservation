<?php
namespace App\Traits;

use Illuminate\Support\Str;

trait GeneratesUuidTrait
{
    public static function bootGeneratesUuidTrait(): void
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
