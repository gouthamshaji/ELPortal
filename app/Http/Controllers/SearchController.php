<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $like = "%{$q}%";
        $results = [];

        $entities = Entity::where('name', 'LIKE', $like)
            ->orWhere('district', 'LIKE', $like)
            ->orWhere('phone_1', 'LIKE', $like)
            ->orderBy('name')
            ->limit(6)
            ->get();

        foreach ($entities as $entity) {
            $results[] = [
                'type'  => 'Entity',
                'label' => $entity->name,
                'sub'   => trim(($entity->type ?? '').($entity->district ? ' · '.$entity->district : ''), ' ·'),
                'url'   => route('entities.show', $entity),
            ];
        }

        $persons = Person::where('name', 'LIKE', $like)
            ->orWhere('phone_1', 'LIKE', $like)
            ->orWhere('phone_2', 'LIKE', $like)
            ->orderBy('name')
            ->limit(6)
            ->get();

        foreach ($persons as $person) {
            $results[] = [
                'type'  => 'Person',
                'label' => $person->name,
                'sub'   => $person->phone_1 ?: ($person->phone_2 ?: ''),
                'url'   => route('persons.show', $person),
            ];
        }

        $branches = Branch::where('branch_name', 'LIKE', $like)
            ->with('entity:id,name')
            ->orderBy('branch_name')
            ->limit(6)
            ->get();

        foreach ($branches as $branch) {
            $results[] = [
                'type'  => 'Branch',
                'label' => $branch->branch_name,
                'sub'   => $branch->entity?->name ?? '',
                'url'   => $branch->entity ? route('entities.show', $branch->entity) : '#',
            ];
        }

        return response()->json($results);
    }
}
