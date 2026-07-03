<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Person extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'persons';

    protected $fillable = [
        'name',
        'phone_1',
        'phone_2',
        'email',
        'whatsapp',
        'notes',
        'status',
        'created_by',
    ];

    protected static function booted(): void
    {
        static::creating(function (Person $person) {
            if (empty($person->created_by) && auth()->check()) {
                $person->created_by = auth()->id();
            }
        });
    }

    public function entities(): BelongsToMany
    {
        return $this->belongsToMany(Entity::class, 'entity_person')
            ->withPivot(['role', 'is_primary_contact', 'notes'])
            ->withTimestamps();
    }

    public function branchesAsContact(): HasMany
    {
        return $this->hasMany(Branch::class, 'contact_person_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
