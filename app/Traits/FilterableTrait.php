<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait FilterableTrait
{
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $key => $value) {
            if (method_exists($this, 'scopeFilterBy' . ucfirst($key))) {
                $this->{'scopeFilterBy' . ucfirst($key)}($query, $value);
            } elseif (in_array($key, $this->fillable ?? [])) {
                $query->where($key, $value);
            }
        }
        return $query;
    }

    public function scopeSearch(Builder $query, string $term, array $columns): Builder
    {
        $query->where(function (Builder $q) use ($term, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$term}%");
            }
        });
        return $query;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeByCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('company_id', $companyId);
    }
}
