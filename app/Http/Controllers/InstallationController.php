<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstallationRequest;
use App\Models\Branch;
use App\Models\Installation;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstallationController extends Controller
{
    public function create(Branch $branch): View
    {
        return view('installations.create', [
            'branch'       => $branch->load('entity'),
            'installation' => new Installation(['status' => 'active']),
            'products'     => Product::active()->orderBy('name')->get(),
        ]);
    }

    public function store(InstallationRequest $request, Branch $branch): RedirectResponse
    {
        $installation = $branch->installations()->create($request->validated());

        return redirect()->route('installations.show', $installation)
            ->with('status', 'Installation recorded successfully.');
    }

    public function show(Installation $installation): View
    {
        $installation->load(['branch.entity', 'product', 'installer', 'renewals.collector']);

        return view('installations.show', compact('installation'));
    }

    public function edit(Installation $installation): View
    {
        return view('installations.edit', [
            'branch'       => $installation->branch->load('entity'),
            'installation' => $installation,
            'products'     => Product::active()->orderBy('name')->get(),
        ]);
    }

    public function update(InstallationRequest $request, Installation $installation): RedirectResponse
    {
        $installation->update($request->validated());

        return redirect()->route('installations.show', $installation)
            ->with('status', 'Installation updated successfully.');
    }

    public function toggle(Installation $installation): RedirectResponse
    {
        $installation->update([
            'status' => $installation->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('status', 'Installation status updated.');
    }
}
