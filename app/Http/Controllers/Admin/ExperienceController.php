<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('type', 'asc')->orderBy('order', 'asc')->get();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'position' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|string|max:255',
            'end_date' => 'required|string|max:255',
            'type' => 'required|in:work,education',
            'description' => 'nullable|string', // newline separated bullet points
        ]);

        $validated['is_current'] = ($validated['end_date'] === 'Present');
        $validated['description'] = $request->filled('description')
            ? array_values(array_filter(array_map('trim', explode("\n", $request->description))))
            : [];

        Experience::create($validated);
        return back()->with('success', 'Experience timeline item added!');
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'position' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|string|max:255',
            'end_date' => 'required|string|max:255',
            'type' => 'required|in:work,education',
            'description' => 'nullable|string',
        ]);

        $validated['is_current'] = ($validated['end_date'] === 'Present');
        $validated['description'] = $request->filled('description')
            ? array_values(array_filter(array_map('trim', explode("\n", $request->description))))
            : [];

        $experience->update($validated);
        return back()->with('success', 'Experience timeline item updated!');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        return back()->with('success', 'Experience item deleted!');
    }
}
