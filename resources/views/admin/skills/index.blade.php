@extends('layouts.admin')

@section('title', 'Manage Skills')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Add Skill Form -->
    <div class="lg:col-span-4">
        <form action="{{ route('admin.skills.store') }}" method="POST" class="glass-panel p-6 rounded-3xl space-y-4 border-zinc-800">
            @csrf
            <h3 class="text-base font-bold text-white mb-2">Add New Skill Badge</h3>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Skill Name *</label>
                <input type="text" name="name" required placeholder="e.g. PHP 8.4" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Category *</label>
                <select name="category" required class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800 bg-zinc-900">
                    <option value="Programming">Programming</option>
                    <option value="Framework">Framework</option>
                    <option value="Database">Database</option>
                    <option value="Machine Learning">Machine Learning</option>
                    <option value="Tools">Tools</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Proficiency % *</label>
                <input type="number" name="proficiency" required min="1" max="100" value="90" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <button type="submit" class="w-full py-3 rounded-xl font-bold text-xs text-white bg-purple-600 hover:bg-purple-500 transition-colors">
                + Add Skill
            </button>
        </form>
    </div>

    <!-- Skills List Table -->
    <div class="lg:col-span-8 glass-panel rounded-3xl overflow-hidden border-zinc-800">
        <div class="p-6 border-b border-zinc-800">
            <h2 class="text-lg font-bold text-white">Skills Matrix</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-950 text-zinc-400 font-mono uppercase border-b border-zinc-800">
                    <tr>
                        <th class="px-6 py-4">Skill</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Proficiency</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @foreach($skills as $sk)
                        <tr class="hover:bg-zinc-900/50">
                            <td class="px-6 py-4 font-bold text-white">{{ $sk->name }}</td>
                            <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-md bg-purple-500/10 text-purple-300 font-mono">{{ $sk->category }}</span></td>
                            <td class="px-6 py-4 font-mono font-bold text-blue-400">{{ $sk->proficiency }}%</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.skills.destroy', $sk->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete skill?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 font-semibold">Delete</button>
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
