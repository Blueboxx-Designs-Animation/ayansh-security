<?php

namespace App\Http\Controllers;

use App\Models\Term;
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function index()
    {
        $terms = Term::latest()->get();
        return view('terms.index', compact('terms'));
    }

    public function create()
    {
        return view('terms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Term::create($validated);

        return redirect()->route('terms.index')->with('success', 'Term created successfully.');
    }

    public function edit(Term $term)
    {
        return view('terms.edit', compact('term'));
    }

    public function update(Request $request, Term $term)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $term->update($validated);

        return redirect()->route('terms.index')->with('success', 'Term updated successfully.');
    }

    public function destroy(Term $term)
    {
        $term->delete();
        return redirect()->route('terms.index')->with('success', 'Term deleted successfully.');
    }
}
