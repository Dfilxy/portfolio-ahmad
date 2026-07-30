@extends('layouts.app')

@section('title', $project->title . ' | Project Architecture Case Study')
@section('meta_description', Str::limit($project->summary, 150))

@section('content')
<div class="py-12 relative z-10" 
     x-data="{ 
        lightboxOpen: false, 
        activeImg: '', 
        activeCap: '',
        openGallery(src, cap) {
            this.activeImg = src;
            this.activeCap = cap;
            this.lightboxOpen = true;
        }
     }">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button & Category Pill -->
        <div class="flex items-center justify-between gap-4 mb-8">
            <a href="{{ route('home') }}#projects" class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel text-xs font-semibold text-zinc-300 hover:text-white hover:border-purple-500/50 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Portfolio</span>
            </a>

            <div class="flex items-center gap-3">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-mono font-semibold bg-purple-500/10 text-purple-300 border border-purple-500/30">
                    {{ $project->category }}
                </span>
                <span class="px-3.5 py-1.5 rounded-full text-xs font-mono font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                    ● {{ $project->status }}
                </span>
            </div>
        </div>

        <!-- Project Title Header -->
        <div class="max-w-4xl mb-12">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-tight mb-4">
                {{ $project->title }}
            </h1>
            <p class="text-lg text-zinc-300 leading-relaxed font-normal">
                {{ $project->summary }}
            </p>
        </div>

        <!-- Large Hero Thumbnail Banner Image (16:9) -->
        <div class="relative w-full aspect-video rounded-3xl overflow-hidden glass-panel border border-zinc-700/80 mb-16 shadow-2xl">
            @php
                $heroImgSrc = Str::startsWith($project->thumbnail, 'http') ? $project->thumbnail : (file_exists(public_path('images/' . $project->thumbnail)) ? asset('images/' . $project->thumbnail) : (file_exists(public_path('storage/' . $project->thumbnail)) ? asset('storage/' . $project->thumbnail) : asset('images/project_portfolio_thumb.svg')));
            @endphp
            
            <img src="{{ $heroImgSrc }}" 
                 alt="{{ $project->title }}" 
                 class="w-full h-full object-cover" loading="eager" />

            <!-- Action Buttons Overlay -->
            <div class="absolute bottom-6 right-6 flex items-center gap-3">
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl glass-panel text-xs font-bold text-white hover:border-purple-500/80 shadow-2xl transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                        <span>GitHub Repository</span>
                    </a>
                @endif

                @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl font-bold text-xs text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-2xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Live Demo</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Main Specification Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-16">
            
            <!-- Left 8 Columns: Overview, Problem, Solution, Architecture -->
            <div class="lg:col-span-8 space-y-12">
                
                <!-- Overview Card -->
                <div class="glass-panel p-8 rounded-3xl border-zinc-800/80">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-3">
                        <span class="p-2 rounded-xl bg-purple-500/20 text-purple-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        Project Overview
                    </h2>
                    <p class="text-zinc-300 text-base leading-relaxed">
                        {{ $project->overview ?? $project->description }}
                    </p>
                </div>

                <!-- Problem & Solution Split Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Problem Card -->
                    <div class="glass-panel p-6 rounded-3xl border-rose-500/20 bg-rose-950/10">
                        <h3 class="text-base font-bold text-rose-400 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            The Problem Statement
                        </h3>
                        <p class="text-xs text-zinc-300 leading-relaxed">
                            {{ $project->problem ?? 'Addressing performance bottlenecks and data management overheads.' }}
                        </p>
                    </div>

                    <!-- Solution Card -->
                    <div class="glass-panel p-6 rounded-3xl border-emerald-500/20 bg-emerald-950/10">
                        <h3 class="text-base font-bold text-emerald-400 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            The Engineered Solution
                        </h3>
                        <p class="text-xs text-zinc-300 leading-relaxed">
                            {{ $project->solution ?? 'Architected scalable algorithms, caching, and clean user-centric interfaces.' }}
                        </p>
                    </div>
                </div>

                <!-- Main Features Bullet Grid -->
                <div class="glass-panel p-8 rounded-3xl border-zinc-800/80">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        <span class="p-2 rounded-xl bg-blue-500/20 text-blue-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        Key Features & Capabilities
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if(is_array($project->features))
                            @foreach($project->features as $feat)
                                <div class="glass-card p-4 rounded-2xl flex items-start gap-3 border-zinc-800/80">
                                    <div class="p-1.5 rounded-lg bg-purple-500/20 text-purple-400 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span class="text-xs text-zinc-300 font-medium leading-relaxed">{{ $feat }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Architecture & System Design -->
                <div class="glass-panel p-8 rounded-3xl border-zinc-800/80">
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-3">
                        <span class="p-2 rounded-xl bg-cyan-500/20 text-cyan-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </span>
                        System Architecture & Development Process
                    </h3>
                    <p class="text-sm text-zinc-300 leading-relaxed mb-6">
                        {{ $project->architecture_details ?? 'Designed using modular MVC design pattern with decoupled microservice components.' }}
                    </p>

                    <div class="p-4 rounded-2xl bg-zinc-950 border border-zinc-800 font-mono text-xs text-purple-300 space-y-1">
                        <div class="text-zinc-500">// Process Lifecycle</div>
                        <div>{{ $project->development_process ?? '1. Schema design -> 2. Controller endpoints -> 3. Unit tests -> 4. UI integration' }}</div>
                    </div>
                </div>

                <!-- Challenges & Lessons Learned -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="glass-panel p-6 rounded-3xl border-zinc-800/80">
                        <h4 class="text-sm font-bold text-amber-400 mb-2">Technical Challenges</h4>
                        <p class="text-xs text-zinc-400 leading-relaxed">{{ $project->challenges ?? 'Handling rate limits and optimizing concurrency.' }}</p>
                    </div>

                    <div class="glass-panel p-6 rounded-3xl border-zinc-800/80">
                        <h4 class="text-sm font-bold text-cyan-400 mb-2">Lessons Learned</h4>
                        <p class="text-xs text-zinc-400 leading-relaxed">{{ $project->lessons_learned ?? 'Decoupling services improves maintainability and system resilience.' }}</p>
                    </div>
                </div>

            </div>

            <!-- Right 4 Columns: Tech Stack Sidebar & Stats -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Tech Stack Card -->
                <div class="glass-panel p-6 rounded-3xl border-zinc-800/80">
                    <h3 class="text-base font-bold text-white mb-4">Technologies Used</h3>
                    <div class="flex flex-wrap gap-2">
                        @if(is_array($project->tech_stack))
                            @foreach($project->tech_stack as $tech)
                                <span class="px-3 py-1.5 rounded-xl text-xs font-mono bg-purple-500/10 text-purple-300 border border-purple-500/30">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Project Specs Stats Sidebar -->
                <div class="glass-panel p-6 rounded-3xl border-zinc-800/80 space-y-4 text-xs">
                    <div class="flex justify-between items-center py-2 border-b border-zinc-800">
                        <span class="text-zinc-500">CATEGORY</span>
                        <span class="text-white font-semibold">{{ $project->category }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-zinc-800">
                        <span class="text-zinc-500">COMPLETION</span>
                        <span class="text-white font-semibold">{{ $project->completion_date ?? '2025' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-zinc-800">
                        <span class="text-zinc-500">STATUS</span>
                        <span class="text-emerald-400 font-semibold">{{ $project->status }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-zinc-500">TOTAL VIEWS</span>
                        <span class="text-purple-400 font-mono font-bold">{{ $project->views_count }}</span>
                    </div>
                </div>

            </div>

        </div>

        <!-- Screenshot Gallery Section (Minimum 4 Interactive Screenshots) -->
        <div class="mb-16">
            <h3 class="text-2xl font-extrabold text-white mb-8 flex items-center gap-3">
                <span class="p-2 rounded-xl bg-purple-500/20 text-purple-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                Project Screenshots Gallery
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @if($project->images && count($project->images) > 0)
                    @foreach($project->images as $img)
                        @php
                            $gSrc = Str::startsWith($img->image_path, 'http') ? $img->image_path : (file_exists(public_path('images/' . $img->image_path)) ? asset('images/' . $img->image_path) : (file_exists(public_path('storage/' . $img->image_path)) ? asset('storage/' . $img->image_path) : asset('images/project_bbca_thumb.svg')));
                        @endphp
                        
                        <div class="glass-card rounded-2xl overflow-hidden cursor-pointer group border-zinc-800/80 hover:border-purple-500/50 transition-all"
                             x-on:click="openGallery('{{ $gSrc }}', '{{ addslashes($img->caption) }}')">
                            <div class="relative aspect-video bg-zinc-900 overflow-hidden">
                                <img src="{{ $gSrc }}" alt="{{ $img->caption }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" />
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-xs font-semibold text-white px-3 py-1.5 rounded-full glass-panel">View Screenshot</span>
                                </div>
                            </div>
                            <div class="p-3 text-xs font-medium text-zinc-300 truncate">
                                {{ $img->caption }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Fallback 4 mockup screens -->
                    @for($i = 1; $i <= 4; $i++)
                        @php
                            $gSrc = asset("images/project_{$project->id}_gallery_{$i}.svg");
                            $caps = ['Dashboard View', 'Input Form & Modal', 'Data Processing Table', 'Analytics Chart & Mobile'];
                        @endphp
                        <div class="glass-card rounded-2xl overflow-hidden cursor-pointer group border-zinc-800/80 hover:border-purple-500/50 transition-all"
                             x-on:click="openGallery('{{ $gSrc }}', '{{ $caps[$i-1] }}')">
                            <div class="relative aspect-video bg-zinc-900 overflow-hidden">
                                <img src="{{ $gSrc }}" alt="Screenshot {{ $i }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" />
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-xs font-semibold text-white px-3 py-1.5 rounded-full glass-panel">View Screenshot</span>
                                </div>
                            </div>
                            <div class="p-3 text-xs font-medium text-zinc-300 truncate">
                                {{ $caps[$i-1] }}
                            </div>
                        </div>
                    @endfor
                @endif
            </div>
        </div>

        <!-- Next / Previous Project Navigation -->
        <div class="pt-12 border-t border-zinc-800/80 flex flex-col sm:flex-row items-center justify-between gap-6">
            @if($previousProject)
                <a href="{{ route('projects.show', $previousProject->slug) }}" class="glass-card p-6 rounded-3xl border-zinc-800/80 hover:border-purple-500/50 flex items-center gap-4 w-full sm:w-auto group">
                    <div class="p-3 rounded-2xl bg-purple-500/20 text-purple-400 group-hover:-translate-x-1 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-mono text-zinc-500 uppercase">PREVIOUS PROJECT</div>
                        <div class="text-sm font-bold text-white group-hover:text-purple-300 transition-colors truncate max-w-xs">{{ $previousProject->title }}</div>
                    </div>
                </a>
            @endif

            @if($nextProject)
                <a href="{{ route('projects.show', $nextProject->slug) }}" class="glass-card p-6 rounded-3xl border-zinc-800/80 hover:border-purple-500/50 flex items-center gap-4 w-full sm:w-auto justify-end sm:ml-auto group text-right">
                    <div>
                        <div class="text-[11px] font-mono text-zinc-500 uppercase">NEXT PROJECT</div>
                        <div class="text-sm font-bold text-white group-hover:text-purple-300 transition-colors truncate max-w-xs">{{ $nextProject->title }}</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-purple-500/20 text-purple-400 group-hover:translate-x-1 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </a>
            @endif
        </div>

    </div>

    <!-- Lightbox Modal for Gallery -->
    <div x-show="lightboxOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-on:keydown.escape.window="lightboxOpen = false"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/90 backdrop-blur-xl"
         style="display: none;">
        
        <div class="relative max-w-5xl w-full glass-panel p-4 rounded-3xl border-zinc-700 overflow-hidden flex flex-col items-center">
            <button x-on:click="lightboxOpen = false" class="absolute top-4 right-4 p-2.5 rounded-full bg-zinc-800 text-zinc-400 hover:text-white transition-colors z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <img :src="activeImg" :alt="activeCap" class="max-h-[82vh] w-auto object-contain rounded-2xl mb-3" />
            <h3 class="text-sm font-bold text-white text-center" x-text="activeCap"></h3>
        </div>
    </div>

</div>
@endsection
