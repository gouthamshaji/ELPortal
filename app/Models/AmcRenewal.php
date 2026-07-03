<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class AmcRenewal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'installation_id',
        'renewal_date',
        'amount_charged',
        'amount_paid',
        'balance',
        'valid_from',
        'valid_until',
        'collected_by',
        'payment_mode',
        'receipt_number',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'renewal_date'   => 'date',
            'valid_from'     => 'date',
            'valid_until'    => 'date',
            'amount_charged' => 'decimal:2',
            'amount_paid'    => 'decimal:2',
            'balance'        => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (AmcRenewal $renewal) {
            if (empty($renewal->collected_by) && auth()->check()) {
                $renewal->collected_by = auth()->id();
            }

            $renewal->balance = (float) $renewal->amount_charged - (float) $renewal->amount_paid;

            $installation = $renewal->installation ?? Installation::find($renewal->installation_id);

            if (empty($renewal->valid_from)) {
                $renewal->valid_from = $installation?->amc_expiry_date
                    ?? $renewal->renewal_date
                    ?? Carbon::today();
            }

            if (empty($renewal->valid_until)) {
                $renewal->valid_until = Carbon::parse($renewal->valid_from)->addYear();
            }
        });

        static::created(function (AmcRenewal $renewal) {
            $installation = $renewal->installation;

            if ($installation && $renewal->valid_until) {
                $installation->update(['amc_expiry_date' => $renewal->valid_until]);
            }
        });
    }

    public function installation(): BelongsTo
    {
        return $this->belongsTo(Installation::class);
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collected_by');
    }
}
