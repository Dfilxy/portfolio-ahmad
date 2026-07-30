@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Project Showcase List</h2>
            <p class="text-xs text-zinc-400">Add, edit, or remove portfolio projects and gallery images</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="px-5 py-2.5 rounded-2xl font-bold text-xs text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-xl shadow-purple-500/20">
            + Add New Project
        </a>
    </div>

    <div class="glass-panel rounded-3xl overflow-hidden border-zinc-800/80">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-950 text-zinc-400 font-mono uppercase border-b border-zinc-800">
                    <tr>
                        <th class="px-6 py-4">Thumbnail</th>
                        <th class="px-6 py-4">Project Title</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Featured</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/60">
                    @foreach($projects as $p)
                        <tr class="hover:bg-zinc-900/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="w-16 h-10 rounded-xl bg-zinc-900 overflow-hidden border border-zinc-800">
                                    <img src="{{ Str::startsWith($p->thumbnail, 'http') ? $p->thumbnail : (file_exists(public_path('images/' . $p->thumbnail)) ? asset('images/' . $p->thumbnail) : (file_exists(public_path('storage/' . $p->thumbnail)) ? asset('storage/' . $p->thumbnail) : asset('images/project_portfolio_thumb.svg'))) }}" 
                                         alt="" class="w-full h-full object-cover" />
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-white text-sm">{{ $p->title }}</div>
                                <div class="text-zinc-500 font-mono text-[10px]">{{ $p->slug }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-md bg-purple-500/10 text-purple-300 border border-purple-500/30 font-mono">
                                    {{ $p->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-400 font-mono">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($p->is_featured)
                                    <span class="text-amber-400 font-semibold">★ Yes</span>
                                @else
                                    <span class="text-zinc-500">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.projects.edit', $p->id) }}" class="px-3 py-1.5 rounded-xl glass-panel text-purple-300 hover:text-white font-semibold">
                                    Edit
                                </a>
                                <form action="{{ route('admin.projects.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 font-semibold">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
