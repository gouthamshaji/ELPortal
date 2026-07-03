<?php

namespace App\Http\Controllers;

use App\Http\Requests\AmcRenewalRequest;
use App\Models\Installation;
use Illuminate\Http\RedirectResponse;

class AmcRenewalController extends Controller
{
    public function store(AmcRenewalRequest $request, Installation $installation): RedirectResponse
    {
        $installation->renewals()->create($request->validated());

        return redirect()->route('installations.show', $installation)
            ->with('status', 'AMC renewal recorded successfully.');
    }
}
