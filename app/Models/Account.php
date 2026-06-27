<?php
namespace App\Models;

use App\Traits\GeneratesUuidTrait;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use GeneratesUuidTrait;

    protected $fillable = ['uuid', 'code', 'name', 'type', 'status'];

    protected function casts(): array
    {
        return ['status' => 'string'];
    }
}
