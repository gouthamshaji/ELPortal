<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonRequest;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q'));
        $status = $request->get('status');

        $persons = Person::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'LIKE', "%{$q}%")
                        ->orWhere('phone_1', 'LIKE', "%{$q}%")
                        ->orWhere('phone_2', 'LIKE', "%{$q}%")
                        ->orWhere('email', 'LIKE', "%{$q}%");
                });
            })
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('persons.index', compact('persons', 'q', 'status'));
    }

    public function create(): View
    {
        return view('persons.create', ['person' => new Person(['status' => 'active'])]);
    }

    public function store(PersonRequest $request): RedirectResponse
    {
        $person = Person::create($request->validated());

        return redirect()->route('persons.show', $person)
            ->with('status', 'Person created successfully.');
    }

    public function show(Person $person): View
    {
        $person->load(['entities', 'branchesAsContact.entity', 'creator']);

        return view('persons.show', compact('person'));
    }

    public function edit(Person $person): View
    {
        return view('persons.edit', compact('person'));
    }

    public function update(PersonRequest $request, Person $person): RedirectResponse
    {
        $person->update($request->validated());

        return redirect()->route('persons.show', $person)
            ->with('status', 'Person updated successfully.');
    }

    public function toggle(Person $person): RedirectResponse
    {
        $person->update([
            'status' => $person->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('status', 'Person status updated.');
    }
}
