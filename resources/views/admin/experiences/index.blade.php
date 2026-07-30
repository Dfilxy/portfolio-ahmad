@extends('layouts.admin')

@section('title', 'Manage Experiences & Education')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Add Experience Form -->
    <div class="lg:col-span-5">
        <form action="{{ route('admin.experiences.store') }}" method="POST" class="glass-panel p-6 rounded-3xl space-y-4 border-zinc-800">
            @csrf
            <h3 class="text-base font-bold text-white mb-2">Add Timeline Node</h3>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Position / Degree *</label>
                <input type="text" name="position" required placeholder="e.g. Software Engineer (Backend)" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Company / Institution *</label>
                <input type="text" name="company" required placeholder="e.g. Tech Solutions Corp" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Start Date *</label>
                    <input type="text" name="start_date" required placeholder="e.g. 2024" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">End Date *</label>
                    <input type="text" name="end_date" required placeholder="e.g. Present" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Location</label>
                    <input type="text" name="location" placeholder="e.g. Jakarta, Indonesia" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Timeline Type *</label>
                    <select name="type" required class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800 bg-zinc-900">
                        <option value="work">Work Experience</option>
                        <option value="education">Education</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Bullets (One per line)</label>
                <textarea name="description" rows="4" placeholder="Responsibility 1&#10;Responsibility 2" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800"></textarea>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl font-bold text-xs text-white bg-purple-600 hover:bg-purple-500 transition-colors">
                + Add Experience
            </button>
        </form>
    </div>

    <!-- Experiences Table -->
    <div class="lg:col-span-7 glass-panel rounded-3xl overflow-hidden border-zinc-800">
        <div class="p-6 border-b border-zinc-800">
            <h2 class="text-lg font-bold text-white">Timeline Records</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-950 text-zinc-400 font-mono uppercase border-b border-zinc-800">
                    <tr>
                        <th class="px-6 py-4">Position / Degree</th>
                        <th class="px-6 py-4">Company</th>
                        <th class="px-6 py-4">Period</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @foreach($experiences as $ex)
                        <tr class="hover:bg-zinc-900/50">
                            <td class="px-6 py-4 font-bold text-white">{{ $ex->position }}</td>
                            <td class="px-6 py-4 text-zinc-300">{{ $ex->company }}</td>
                            <td class="px-6 py-4 font-mono text-purple-400">{{ $ex->start_date }} - {{ $ex->end_date }}</td>
                            <td class="px-6 py-4 uppercase font-mono text-[10px] text-zinc-400">{{ $ex->type }}</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.experiences.destroy', $ex->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete timeline item?');">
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
