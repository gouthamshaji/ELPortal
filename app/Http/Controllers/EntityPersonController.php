<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EntityPersonController extends Controller
{
    public function attach(Request $request, Entity $entity): RedirectResponse
    {
        $data = $request->validate([
            'person_id'          => ['required', 'exists:persons,id'],
            'role'               => ['required', 'in:Owner,Partner,Manager,Technician,Doctor,Other'],
            'is_primary_contact' => ['nullable', 'boolean'],
        ]);

        if ($entity->persons()->where('person_id', $data['person_id'])->exists()) {
            return back()->with('error', 'That person is already linked to this entity.');
        }

        $isPrimary = $request->boolean('is_primary_contact');

        if ($isPrimary) {
            $entity->persons()->updateExistingPivot(
                $entity->persons()->pluck('persons.id')->all(),
                ['is_primary_contact' => false]
            );
        }

        $entity->persons()->attach($data['person_id'], [
            'role'               => $data['role'],
            'is_primary_contact' => $isPrimary,
        ]);

        return redirect()->route('entities.show', $entity)
            ->with('status', 'Person linked to entity.');
    }

    public function detach(Entity $entity, Person $person): RedirectResponse
    {
        $entity->persons()->detach($person->id);

        return redirect()->route('entities.show', $entity)
            ->with('status', 'Person unlinked from entity.');
    }
}
