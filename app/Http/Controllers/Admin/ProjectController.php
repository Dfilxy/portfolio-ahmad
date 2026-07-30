<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('images')->orderBy('order', 'asc')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'completion_date' => 'nullable|string|max:255',
            'summary' => 'required|string',
            'description' => 'required|string',
            'overview' => 'nullable|string',
            'problem' => 'nullable|string',
            'solution' => 'nullable|string',
            'features' => 'nullable|string', // newline or comma separated text
            'tech_stack' => 'nullable|string', // comma separated text
            'architecture_details' => 'nullable|string',
            'development_process' => 'nullable|string',
            'challenges' => 'nullable|string',
            'lessons_learned' => 'nullable|string',
            'github_url' => 'nullable|url',
            'demo_url' => 'nullable|url',
            'is_featured' => 'nullable|boolean',
            'thumbnail' => 'nullable|image|max:5120',
            'gallery_images.*' => 'nullable|image|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['features'] = $request->filled('features') 
            ? array_values(array_filter(array_map('trim', explode("\n", $request->features)))) 
            : [];
        $validated['tech_stack'] = $request->filled('tech_stack') 
            ? array_values(array_filter(array_map('trim', explode(',', $request->tech_stack)))) 
            : [];

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('projects', 'public');
            $validated['thumbnail'] = $path;
        }

        $project = Project::create($validated);

        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $path = $file->store('projects/gallery', 'public');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'caption' => 'Project Screenshot ' . ($idx + 1),
                    'order' => $idx + 1,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        $project->load('images');
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'completion_date' => 'nullable|string|max:255',
            'summary' => 'required|string',
            'description' => 'required|string',
            'overview' => 'nullable|string',
            'problem' => 'nullable|string',
            'solution' => 'nullable|string',
            'features' => 'nullable|string',
            'tech_stack' => 'nullable|string',
            'architecture_details' => 'nullable|string',
            'development_process' => 'nullable|string',
            'challenges' => 'nullable|string',
            'lessons_learned' => 'nullable|string',
            'github_url' => 'nullable|url',
            'demo_url' => 'nullable|url',
            'is_featured' => 'nullable|boolean',
            'thumbnail' => 'nullable|image|max:5120',
            'gallery_images.*' => 'nullable|image|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['features'] = $request->filled('features') 
            ? array_values(array_filter(array_map('trim', explode("\n", $request->features)))) 
            : [];
        $validated['tech_stack'] = $request->filled('tech_stack') 
            ? array_values(array_filter(array_map('trim', explode(',', $request->tech_stack)))) 
            : [];

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects', 'public');
        }

        $project->update($validated);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $path = $file->store('projects/gallery', 'public');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'caption' => 'Project Screenshot ' . (count($project->images) + $idx + 1),
                    'order' => count($project->images) + $idx + 1,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }

    public function destroyImage(ProjectImage $image)
    {
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        return back()->with('success', 'Gallery image deleted!');
    }
}
