<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Category extends Model
{
    
    protected $fillable = ['name', 'description'];

    public function scenarios()
    {
        return $this->hasMany(Scenario::class);
    }
    
    // Scope para ordenar por un campo
    public function scopeOrderByField(Builder $query, $field, $direction = 'asc')
    {
        return $query->orderBy($field, $direction);
    }
    
    // Scope para filtrar por nombre
    public function scopeFilterByName(Builder $query, $name)
    {
        return $query->where('name', 'like', "%{$name}%");
    }
}
