@extends('layouts.admin')

@section('title', 'Admin Overview')

@section('content')
<div class="space-y-8">
    
    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="glass-panel p-6 rounded-3xl border-zinc-800/80">
            <div class="text-xs text-zinc-500 font-mono uppercase font-semibold mb-2">PROJECTS</div>
            <div class="text-3xl font-extrabold text-white font-mono">{{ $stats['total_projects'] }}</div>
        </div>

        <div class="glass-panel p-6 rounded-3xl border-zinc-800/80">
            <div class="text-xs text-zinc-500 font-mono uppercase font-semibold mb-2">PORTFOLIO VISITORS</div>
            <div class="text-3xl font-extrabold text-purple-400 font-mono">{{ $stats['total_visitors'] }}</div>
        </div>

        <div class="glass-panel p-6 rounded-3xl border-zinc-800/80">
            <div class="text-xs text-zinc-500 font-mono uppercase font-semibold mb-2">CV DOWNLOADS</div>
            <div class="text-3xl font-extrabold text-blue-400 font-mono">{{ $stats['cv_downloads'] }}</div>
        </div>

        <div class="glass-panel p-6 rounded-3xl border-zinc-800/80">
            <div class="text-xs text-zinc-500 font-mono uppercase font-semibold mb-2">UNREAD MESSAGES</div>
            <div class="text-3xl font-extrabold text-amber-400 font-mono">{{ $stats['unread_messages'] }}</div>
        </div>

    </div>

    <!-- Recent Messages & Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Recent Messages Area -->
        <div class="lg:col-span-7 glass-panel p-6 rounded-3xl border-zinc-800/80">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-white">Recent Inquiries</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-purple-400 hover:text-purple-300">View All →</a>
            </div>

            @if(count($recentMessages) > 0)
                <div class="space-y-4">
                    @foreach($recentMessages as $msg)
                        <div class="p-4 rounded-2xl glass-card border-zinc-800 flex items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-sm text-white">{{ $msg->name }}</span>
                                    <span class="text-xs text-zinc-500 font-mono">&lt;{{ $msg->email }}&gt;</span>
                                    @if(!$msg->is_read)
                                        <span class="px-2 py-0.5 rounded-md bg-amber-500/20 text-amber-400 text-[10px] font-semibold">New</span>
                                    @endif
                                </div>
                                <p class="text-xs text-zinc-300 line-clamp-1">{{ $msg->message }}</p>
                            </div>
                            <span class="text-[10px] font-mono text-zinc-500 whitespace-nowrap">{{ $msg->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-zinc-500 italic py-6 text-center">No contact messages received yet.</p>
            @endif
        </div>

        <!-- Recent Projects Overview -->
        <div class="lg:col-span-5 glass-panel p-6 rounded-3xl border-zinc-800/80">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-white">Managed Projects</h2>
                <a href="{{ route('admin.projects.create') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-purple-600 hover:bg-purple-500 transition-colors">+ Add Project</a>
            </div>

            <div class="space-y-3">
                @foreach($recentProjects as $proj)
                    <div class="p-3 rounded-2xl glass-card border-zinc-800 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 truncate">
                            <div class="w-10 h-10 rounded-xl bg-zinc-900 overflow-hidden flex-shrink-0">
                                <img src="{{ Str::startsWith($proj->thumbnail, 'http') ? $proj->thumbnail : (file_exists(public_path('images/' . $proj->thumbnail)) ? asset('images/' . $proj->thumbnail) : (file_exists(public_path('storage/' . $proj->thumbnail)) ? asset('storage/' . $proj->thumbnail) : asset('images/project_portfolio_thumb.svg'))) }}" 
                                     alt="" class="w-full h-full object-cover" />
                            </div>
                            <div class="truncate">
                                <div class="font-bold text-xs text-white truncate">{{ $proj->title }}</div>
                                <div class="text-[10px] font-mono text-purple-400">{{ $proj->category }}</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.projects.edit', $proj->id) }}" class="text-xs font-semibold text-zinc-400 hover:text-white">Edit</a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection
