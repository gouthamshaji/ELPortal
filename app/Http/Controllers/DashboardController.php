<?php

namespace App\Http\Controllers;

use App\Models\AmcRenewal;
use App\Models\Branch;
use App\Models\Entity;
use App\Models\Installation;
use App\Models\Person;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $expiringIn30 = Installation::active()
            ->whereNotNull('amc_expiry_date')
            ->whereDate('amc_expiry_date', '>=', $today)
            ->whereDate('amc_expiry_date', '<=', $today->copy()->addDays(30))
            ->count();

        $expiredCount = Installation::active()
            ->whereNotNull('amc_expiry_date')
            ->whereDate('amc_expiry_date', '<', $today)
            ->count();

        $collectedToday = AmcRenewal::whereDate('renewal_date', $today)->sum('amount_paid');

        return view('dashboard', [
            'entityCount'    => Entity::count(),
            'personCount'    => Person::count(),
            'branchCount'    => Branch::count(),
            'expiringIn30'   => $expiringIn30,
            'expiredCount'   => $expiredCount,
            'collectedToday' => $collectedToday,
        ]);
    }
}
