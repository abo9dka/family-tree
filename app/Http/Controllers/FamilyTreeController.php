<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class FamilyTreeController extends Controller
{


    public function index(): View
    {
        $roots = Person::whereNull('parent_id')
            ->where(function ($query) {
                $query->whereNull('spouse_id')
                    ->orWhereRaw('id < spouse_id');
            })
            ->with([
                'spouse',
                'children',
                'spouse.children',
            ])
            ->get();

        return view('family-tree.index', [
            'roots' => $roots,
            'currentPerson' => null,
            'backPerson' => null,
        ]);
    }
    public function create(): View
    {
        $people = Person::orderBy('name')->get();
        return view('family-tree.create', compact('people'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'gender'     => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'parent_id'  => 'nullable|exists:people,id',
            'spouse_id'  => 'nullable|exists:people,id',
        ]);

        $person = Person::create($validated);

        // Bi-directional linking so both users point to each other
        if ($request->filled('spouse_id')) {
            Person::where('id', $request->spouse_id)->update(['spouse_id' => $person->id]);
        }

        return redirect()->route('family-tree')
            ->with('success', 'Family member added successfully!');
    }
    public function edit(Person $person): View
    {
        // Exclude the person themselves from potential parents/spouses to avoid self-referencing loops
        $people = Person::where('id', '!=', $person->id)->orderBy('name')->get();

        return view('family-tree.edit', compact('person', 'people'));
    }

    /**
     * Update an existing family member and manage bi-directional spouse links.
     */
    public function update(Request $request, Person $person): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'gender'     => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'parent_id'  => "nullable|exists:people,id|different:{$person->id}",
            'spouse_id'  => "nullable|exists:people,id|different:{$person->id}",
        ]);

        DB::transaction(function () use ($person, $validated, $request) {
            $oldSpouseId = $person->spouse_id;
            $newSpouseId = $request->input('spouse_id');

            // 1. If spouse changed or removed, unlink the old spouse
            if ($oldSpouseId && $oldSpouseId != $newSpouseId) {
                Person::where('id', $oldSpouseId)->update(['spouse_id' => null]);
            }

            // 2. Update the person's own attributes
            $person->update($validated);

            // 3. Link the new spouse back to this person
            if ($newSpouseId && $oldSpouseId != $newSpouseId) {
                Person::where('id', $newSpouseId)->update(['spouse_id' => $person->id]);
            }
        });

        return redirect()->route('family-tree')
            ->with('success', 'Family member updated successfully!');
    }

    public function destroy(Person $person): RedirectResponse
    {
        DB::transaction(function () use ($person) {
            // Clear reference on spouse before deletion
            if ($person->spouse_id) {
                Person::where('id', $person->spouse_id)->update(['spouse_id' => null]);
            }

            $person->delete();
        });

        return redirect()->route('family-tree')
            ->with('success', 'Family member deleted successfully!');
    }

    public function view(Person $person): View
    {
        $person->load([
            'parent',
            'spouse',
            'children',
            'spouse.children',
        ]);

        $backPerson = $person->parent;

        return view('family-tree.index', [
            'roots' => collect([$person]),
            'currentPerson' => $person,
            'backPerson' => $backPerson,
        ]);
    }
    public function show(Person $person): View
    {
        // الأب المباشر فقط
        $parent = $person->parent;

        // الأبناء المباشرون فقط
        $children = $person->children()
            ->orderBy('name')
            ->get();

        return view('family-tree.show', compact(
            'person',
            'parent',
            'children'
        ));
    }
}
