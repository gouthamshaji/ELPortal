<?php

namespace App\Http\Controllers;

use App\Http\Requests\EntityRequest;
use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EntityController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q'));
        $status = $request->get('status');
        $type = $request->get('type');

        $entities = Entity::query()
            ->withCount(['branches', 'persons'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'LIKE', "%{$q}%")
                        ->orWhere('district', 'LIKE', "%{$q}%")
                        ->orWhere('phone_1', 'LIKE', "%{$q}%");
                });
            })
            ->when(in_array($status, ['active', 'inactive', 'blacklisted'], true), fn ($query) => $query->where('status', $status))
            ->when(in_array($type, ['Lab', 'Hospital', 'Clinic', 'Other'], true), fn ($query) => $query->where('type', $type))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('entities.index', compact('entities', 'q', 'status', 'type'));
    }

    public function create(): View
    {
        return view('entities.create', ['entity' => new Entity(['status' => 'active', 'state' => 'Kerala', 'type' => 'Lab'])]);
    }

    public function store(EntityRequest $request): RedirectResponse
    {
        $entity = Entity::create($request->validated());

        return redirect()->route('entities.show', $entity)
            ->with('status', 'Entity created successfully.');
    }

    public function show(Entity $entity): View
    {
        $entity->load(['persons', 'branches.contactPerson', 'creator', 'installations.product', 'installations.branch', 'installations.renewals']);
        $allPersons = Person::active()->orderBy('name')->get();

        return view('entities.show', compact('entity', 'allPersons'));
    }

    public function edit(Entity $entity): View
    {
        return view('entities.edit', compact('entity'));
    }

    public function update(EntityRequest $request, Entity $entity): RedirectResponse
    {
        $entity->update($request->validated());

        return redirect()->route('entities.show', $entity)
            ->with('status', 'Entity updated successfully.');
    }

    public function toggle(Entity $entity): RedirectResponse
    {
        $entity->update([
            'status' => $entity->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('status', 'Entity status updated.');
    }
}
