<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'status'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function buses(): HasMany
    {
        return $this->hasMany(Bus::class);
    }
}
