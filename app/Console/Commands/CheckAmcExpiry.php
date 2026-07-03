<?php

namespace App\Console\Commands;

use App\Models\Installation;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CheckAmcExpiry extends Command
{
    protected $signature = 'amc:check-expiry';

    protected $description = 'Report AMC installations that are expired or expiring soon';

    public function handle(): int
    {
        $today = Carbon::today();

        $expired = Installation::active()
            ->whereNotNull('amc_expiry_date')
            ->whereDate('amc_expiry_date', '<', $today)
            ->count();

        $expiring30 = Installation::active()
            ->whereNotNull('amc_expiry_date')
            ->whereDate('amc_expiry_date', '>=', $today)
            ->whereDate('amc_expiry_date', '<=', $today->copy()->addDays(30))
            ->count();

        $expiring60 = Installation::active()
            ->whereNotNull('amc_expiry_date')
            ->whereDate('amc_expiry_date', '>=', $today)
            ->whereDate('amc_expiry_date', '<=', $today->copy()->addDays(60))
            ->count();

        $this->info("AMC expiry check — {$today->format('Y-m-d')}");
        $this->line("Expired:           {$expired}");
        $this->line("Expiring in 30d:   {$expiring30}");
        $this->line("Expiring in 60d:   {$expiring60}");

        return self::SUCCESS;
    }
}
