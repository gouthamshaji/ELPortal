<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class AmcStatusService
{
    /**
     * Number of days before expiry at which an AMC is considered "expiring soon".
     */
    public const WARNING_DAYS = 60;

    /**
     * Resolve the AMC status for a given expiry date.
     *
     * Returns an array with:
     *  - key:   green | yellow | red | grey
     *  - label: human-readable status
     *  - badge: Bootstrap badge class
     *  - days:  whole days until expiry (negative if expired), or null if unknown
     *
     * @return array{key: string, label: string, badge: string, days: int|null}
     */
    public function resolve(CarbonInterface|string|null $expiry): array
    {
        if (empty($expiry)) {
            return ['key' => 'grey', 'label' => 'No AMC', 'badge' => 'bg-secondary', 'days' => null];
        }

        $expiryDate = $expiry instanceof CarbonInterface ? $expiry->copy() : Carbon::parse($expiry);
        $days = (int) round(Carbon::today()->diffInDays($expiryDate->startOfDay(), false));

        if ($days < 0) {
            return ['key' => 'red', 'label' => 'Expired', 'badge' => 'bg-danger', 'days' => $days];
        }

        if ($days <= self::WARNING_DAYS) {
            return ['key' => 'yellow', 'label' => 'Expiring soon', 'badge' => 'bg-warning text-dark', 'days' => $days];
        }

        return ['key' => 'green', 'label' => 'Active', 'badge' => 'bg-success', 'days' => $days];
    }
}
