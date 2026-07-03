<?php

namespace App\Http\Controllers;

use App\Models\Installation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AmcTrackerController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->get('filter', 'all');
        $today = Carbon::today();

        $installations = Installation::query()
            ->with(['product', 'branch.entity', 'renewals'])
            ->active()
            ->when($filter === 'expired', fn ($q) => $q->whereNotNull('amc_expiry_date')->whereDate('amc_expiry_date', '<', $today))
            ->when($filter === 'exp30', fn ($q) => $q->whereNotNull('amc_expiry_date')
                ->whereDate('amc_expiry_date', '>=', $today)
                ->whereDate('amc_expiry_date', '<=', $today->copy()->addDays(30)))
            ->when($filter === 'exp60', fn ($q) => $q->whereNotNull('amc_expiry_date')
                ->whereDate('amc_expiry_date', '>=', $today)
                ->whereDate('amc_expiry_date', '<=', $today->copy()->addDays(60)))
            ->orderBy('amc_expiry_date')
            ->paginate(20)
            ->withQueryString();

        return view('amc.tracker', compact('installations', 'filter'));
    }
}
