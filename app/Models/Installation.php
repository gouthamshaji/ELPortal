<?php

namespace App\Models;

use App\Services\AmcStatusService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Installation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'product_id',
        'install_date',
        'sale_price',
        'amc_amount',
        'amc_start_date',
        'amc_expiry_date',
        'special_settings',
        'features_enabled',
        'installed_by',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'install_date'    => 'date',
            'amc_start_date'  => 'date',
            'amc_expiry_date' => 'date',
            'sale_price'      => 'decimal:2',
            'amc_amount'      => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Installation $installation) {
            if (empty($installation->installed_by) && auth()->check()) {
                $installation->installed_by = auth()->id();
            }
        });

        static::saving(function (Installation $installation) {
            // Auto-calculate the first AMC expiry as start + 1 year when not set explicitly.
            if (empty($installation->amc_expiry_date) && ! empty($installation->amc_start_date)) {
                $installation->amc_expiry_date = \Illuminate\Support\Carbon::parse($installation->amc_start_date)->addYear();
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(AmcRenewal::class)->latest('valid_until');
    }

    public function installer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'installed_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Color-coded AMC status derived from the expiry date.
     */
    protected function amcStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => app(AmcStatusService::class)->resolve($this->amc_expiry_date),
        )->shouldCache();
    }

    /**
     * Outstanding balance across all renewals for this installation.
     */
    protected function pendingBalance(): Attribute
    {
        return Attribute::make(
            get: fn () => (float) $this->renewals()->sum('balance'),
        );
    }
}
