<?php

namespace App\Http\Controllers;

use App\Http\Requests\BranchRequest;
use App\Models\Branch;
use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function create(Entity $entity): View
    {
        return view('branches.create', [
            'entity'  => $entity,
            'branch'  => new Branch(['status' => 'active']),
            'persons' => Person::active()->orderBy('name')->get(),
        ]);
    }

    public function store(BranchRequest $request, Entity $entity): RedirectResponse
    {
        $entity->branches()->create($request->validated());

        return redirect()->route('entities.show', $entity)
            ->with('status', 'Branch added successfully.');
    }

    public function edit(Branch $branch): View
    {
        return view('branches.edit', [
            'entity'  => $branch->entity,
            'branch'  => $branch,
            'persons' => Person::active()->orderBy('name')->get(),
        ]);
    }

    public function update(BranchRequest $request, Branch $branch): RedirectResponse
    {
        $branch->update($request->validated());

        return redirect()->route('entities.show', $branch->entity)
            ->with('status', 'Branch updated successfully.');
    }

    public function toggle(Branch $branch): RedirectResponse
    {
        $branch->update([
            'status' => $branch->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('status', 'Branch status updated.');
    }
}
