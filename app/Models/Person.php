<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'gender',
        'birth_date',
        'parent_id',
        'spouse_id',
    ];

    public function children(): HasMany
    {
        return $this->hasMany(Person::class, 'parent_id');
    }
    public function getAllChildrenAttribute()
    {
        $ownChildren = $this->children;
        $spouseChildren = $this->spouse ? $this->spouse->children : collect();

        return $ownChildren->merge($spouseChildren)->unique('id');
    }
    // Recursively eager loads children + their spouses down the tree
    public function childrenRecursive()
    {
        return $this->children()->with(['childrenRecursive', 'spouse.children']);
    }

    public function spouse(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'spouse_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'parent_id');
    }
}
