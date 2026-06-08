<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Museum;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExhibitionController extends Controller
{
    public function index(Request $request): View
    {
        $museums = Museum::orderBy('name')->get();

        $allowedSorts = ['id', 'title', 'date', 'museum_id'];
        $sort         = in_array($request->sort, $allowedSorts) ? $request->sort : 'date';
        $direction    = $request->direction === 'desc' ? 'desc' : 'asc';

        $query = Exhibition::with('museum');

        if ($request->filled('museum_id')) {
            $query->where('museum_id', $request->museum_id);
        }

        if ($sort === 'museum_id') {
            $query->join('museums', 'museums.id', '=', 'exhibitions.museum_id')
                ->orderBy('museums.name', $direction)
                ->select('exhibitions.*');
        } else {
            $query->orderBy($sort, $direction);
        }

        $exhibitions    = $query->get();
        $selectedMuseum = $request->museum_id;

        return view('exhibitions.index', compact(
            'exhibitions', 'museums', 'selectedMuseum', 'sort', 'direction'
        ));
    }

    public function create(): View
    {
        $museums = Museum::orderBy('name')->get();
        return view('exhibitions.create', compact('museums'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title'       => 'required|string|max:60',
            'description' => 'required|string|max:255',
            'date'        => 'required|date',
            'museum_id'   => 'required|exists:museums,id',
        ]);

        Exhibition::create($request->only('title', 'description', 'date', 'museum_id'));

        return redirect()->route('exhibitions.index')
            ->with('success', 'Exhibition added successfully.');
    }

    public function edit(Exhibition $exhibition): View
    {
        $museums = Museum::orderBy('name')->get();
        return view('exhibitions.edit', compact('exhibition', 'museums'));
    }

    public function update(Request $request, Exhibition $exhibition): RedirectResponse
    {
        $request->validate([
            'title'       => 'required|string|max:60',
            'description' => 'required|string|max:255',
            'date'        => 'required|date',
            'museum_id'   => 'required|exists:museums,id',
        ]);

        $exhibition->update($request->only('title', 'description', 'date', 'museum_id'));

        return redirect()->route('exhibitions.index')
            ->with('success', 'Exhibition updated successfully.');
    }

    public function destroy(Exhibition $exhibition): RedirectResponse
    {
        $exhibition->delete();

        return redirect()->route('exhibitions.index')
            ->with('success', 'Exhibition deleted successfully.');
    }
}
