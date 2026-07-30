@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Edit Project: {{ $project->title }}</h2>
        <a href="{{ route('admin.projects.index') }}" class="text-xs text-zinc-400 hover:text-white">← Back to Projects</a>
    </div>

    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="glass-panel p-8 rounded-3xl space-y-6 border-zinc-800">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Project Title *</label>
                <input type="text" name="title" required value="{{ old('title', $project->title) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Category *</label>
                <select name="category" required class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800 bg-zinc-900">
                    <option value="Machine Learning" {{ $project->category === 'Machine Learning' ? 'selected' : '' }}>Machine Learning</option>
                    <option value="Web App" {{ $project->category === 'Web App' ? 'selected' : '' }}>Web App</option>
                    <option value="Backend API" {{ $project->category === 'Backend API' ? 'selected' : '' }}>Backend API</option>
                    <option value="Mobile App" {{ $project->category === 'Mobile App' ? 'selected' : '' }}>Mobile App</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Status *</label>
                <input type="text" name="status" value="{{ old('status', $project->status) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Completion Date</label>
                <input type="text" name="completion_date" value="{{ old('completion_date', $project->completion_date) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>

            <div class="flex items-center pt-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ $project->is_featured ? 'checked' : '' }} class="rounded bg-zinc-900 border-zinc-700 text-purple-600 focus:ring-0">
                    <span class="text-xs font-semibold text-white">Feature on Homepage</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Short Summary *</label>
            <textarea name="summary" required rows="2" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('summary', $project->summary) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Full Description *</label>
            <textarea name="description" required rows="4" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Problem Statement</label>
                <textarea name="problem" rows="3" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('problem', $project->problem) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Solution Design</label>
                <textarea name="solution" rows="3" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('solution', $project->solution) }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Key Features (One per line)</label>
            <textarea name="features" rows="4" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('features', is_array($project->features) ? implode("\n", $project->features) : '') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Tech Stack (Comma-separated)</label>
            <input type="text" name="tech_stack" value="{{ old('tech_stack', is_array($project->tech_stack) ? implode(', ', $project->tech_stack) : '') }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">GitHub URL</label>
                <input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Live Demo URL</label>
                <input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>
        </div>

        <!-- Current Thumbnail Preview -->
        <div class="pt-4 border-t border-zinc-800">
           @php
    $thumb = $project->thumbnail
        ? asset('storage/'.$project->thumbnail)
        : asset('images/project_portfolio_thumb.svg');
        @endphp

        <div class="mb-4">
            <img
                src="{{ $thumb }}"
                class="w-64 h-40 object-cover rounded-xl border border-zinc-700">
        </div>

        <input
            type="file"
            name="thumbnail"
            accept="image/*">
        </div>

        <!-- Existing Gallery Screenshots & Delete Button -->
        <div class="pt-4 border-t border-zinc-800 space-y-4">
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider">Existing Gallery Images</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($project->images as $gImg)
                    @php
                        $gPath = Str::startsWith($gImg->image_path, 'http') ? $gImg->image_path : (file_exists(public_path('images/' . $gImg->image_path)) ? asset('images/' . $gImg->image_path) : (file_exists(public_path('storage/' . $gImg->image_path)) ? asset('storage/' . $gImg->image_path) : asset('images/project_portfolio_thumb.svg')));
                    @endphp
                    <div class="relative group rounded-xl overflow-hidden glass-panel border border-zinc-800">
                        <img src="{{ $gPath }}" class="w-full h-24 object-cover" />
                        <form action="{{ route('admin.projects.images.destroy', $gImg->id) }}" method="POST" class="absolute top-1 right-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 rounded-md bg-rose-500 text-white text-[10px] hover:bg-rose-600">✕ Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Upload Additional Gallery Screenshots</label>
                <input type="file" name="gallery_images[]" multiple accept="image/*" class="text-xs text-zinc-400" />
            </div>
        </div>

        <button type="submit" class="w-full py-4 rounded-2xl font-bold text-sm text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-xl shadow-purple-500/20">
            Update Project
        </button>

    </form>
</div>
@endsection
