<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectShowController extends Controller
{
    public function show($slug)
    {
        $project = Project::with('images')->where('slug', $slug)->firstOrFail();

        // Increment view count
        $project->increment('views_count');

        // Next & Previous Project Navigation
        $previousProject = Project::where('id', '<', $project->id)->orderBy('id', 'desc')->first();
        if (!$previousProject) {
            $previousProject = Project::orderBy('id', 'desc')->first();
        }

        $nextProject = Project::where('id', '>', $project->id)->orderBy('id', 'asc')->first();
        if (!$nextProject) {
            $nextProject = Project::orderBy('id', 'asc')->first();
        }

        return view('projects.show', compact('project', 'previousProject', 'nextProject'));
    }
}
