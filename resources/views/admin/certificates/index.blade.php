@extends('layouts.admin')

@section('title', 'Manage Certificates')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Add Certificate Form -->
    <div class="lg:col-span-4">
        <form action="{{ route('admin.certificates.store') }}" method="POST" enctype="multipart/form-data" class="glass-panel p-6 rounded-3xl space-y-4 border-zinc-800">
            @csrf
            <h3 class="text-base font-bold text-white mb-2">Add New Certificate</h3>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Title *</label>
                <input type="text" name="title" required placeholder="Machine Learning Specialization" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Issuer *</label>
                <input type="text" name="issuer" required placeholder="DeepLearning.AI / Coursera" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Issue Year *</label>
                <input type="text" name="issue_year" required placeholder="2025" class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Credential Verify URL</label>
                <input type="url" name="credential_url" placeholder="https://coursera.org/verify/..." class="w-full px-4 py-2.5 rounded-xl glass-panel text-xs text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Certificate Image</label>
                <input type="file" name="image" accept="image/*" class="text-xs text-zinc-400" />
            </div>

            <button type="submit" class="w-full py-3 rounded-xl font-bold text-xs text-white bg-purple-600 hover:bg-purple-500 transition-colors">
                + Add Certificate
            </button>
        </form>
    </div>

    <!-- Certificates Table -->
    <div class="lg:col-span-8 glass-panel rounded-3xl overflow-hidden border-zinc-800">
        <div class="p-6 border-b border-zinc-800">
            <h2 class="text-lg font-bold text-white">Verified Certificates</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-950 text-zinc-400 font-mono uppercase border-b border-zinc-800">
                    <tr>
                        <th class="px-6 py-4">Title</th>
                        <th class="px-6 py-4">Issuer</th>
                        <th class="px-6 py-4">Year</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @foreach($certificates as $c)
                        <tr class="hover:bg-zinc-900/50">
                            <td class="px-6 py-4 font-bold text-white">{{ $c->title }}</td>
                            <td class="px-6 py-4 text-zinc-300">{{ $c->issuer }}</td>
                            <td class="px-6 py-4 font-mono text-amber-400">{{ $c->issue_year }}</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.certificates.destroy', $c->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete certificate?');">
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
