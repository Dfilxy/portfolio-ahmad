@extends('layouts.admin')

@section('title', 'Add New Project')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Create New Project</h2>
        <a href="{{ route('admin.projects.index') }}" class="text-xs text-zinc-400 hover:text-white">← Back to Projects</a>
    </div>

    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="glass-panel p-8 rounded-3xl space-y-6 border-zinc-800">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Project Title *</label>
                <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. AI Stock Prediction Engine" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Category *</label>
                <select name="category" required class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800 bg-zinc-900">
                    <option value="Machine Learning">Machine Learning</option>
                    <option value="Web App">Web App</option>
                    <option value="Backend API">Backend API</option>
                    <option value="Mobile App">Mobile App</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Status *</label>
                <input type="text" name="status" value="{{ old('status', 'Completed') }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Completion Date</label>
                <input type="text" name="completion_date" value="{{ old('completion_date', 'June 2025') }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>

            <div class="flex items-center pt-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" class="rounded bg-zinc-900 border-zinc-700 text-purple-600 focus:ring-0">
                    <span class="text-xs font-semibold text-white">Feature on Homepage</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Short Summary *</label>
            <textarea name="summary" required rows="2" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" placeholder="Brief project summary for cards...">{{ old('summary') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Full Description *</label>
            <textarea name="description" required rows="4" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" placeholder="Detailed description...">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Problem Statement</label>
                <textarea name="problem" rows="3" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('problem') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Solution Design</label>
                <textarea name="solution" rows="3" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('solution') }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Key Features (One per line)</label>
            <textarea name="features" rows="4" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" placeholder="Feature 1&#10;Feature 2&#10;Feature 3">{{ old('features') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Tech Stack (Comma-separated)</label>
            <input type="text" name="tech_stack" value="{{ old('tech_stack') }}" placeholder="Laravel 12, Python, MySQL, Tailwind CSS" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">GitHub URL</label>
                <input type="url" name="github_url" value="{{ old('github_url') }}" placeholder="https://github.com/username/repo" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Live Demo URL</label>
                <input type="url" name="demo_url" value="{{ old('demo_url') }}" placeholder="https://demo.example.com" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-zinc-800">
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Cover Thumbnail Image</label>
                <input type="file" name="thumbnail" accept="image/*" class="text-xs text-zinc-400" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Gallery Screenshots (Multiple)</label>
                <input type="file" name="gallery_images[]" multiple accept="image/*" class="text-xs text-zinc-400" />
            </div>
        </div>

        <button type="submit" class="w-full py-4 rounded-2xl font-bold text-sm text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-xl shadow-purple-500/20">
            Save Project
        </button>

    </form>
</div>
@endsection
