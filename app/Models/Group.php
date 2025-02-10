<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    // Relaciones
    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('is_admin');
    }

    public function administrators()
    {
        return $this->users()
                    ->wherePivot('is_admin', true);
    }

    public function members()
    {
        return $this->users()
                    ->wherePivot('is_admin', false);
    }


    public function scenarios()
    {
        return $this->belongsToMany(Scenario::class);
    }

    // Scopes
    public function scopeOrderByField(Builder $query, $field, $direction = 'asc')
    {
        return $query->orderBy($field, $direction);
    }

    public function scopeFilterByName(Builder $query, $name)
    {
        return $query->where('name', 'like', "%{$name}%");
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('active', true);
    }
}