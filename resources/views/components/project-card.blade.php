<div class="glass-card rounded-3xl overflow-hidden flex flex-col justify-between group border-zinc-800/80 hover:border-purple-500/50 transition-all duration-500">
    
    <div>
        <!-- Card Header Image Container (16:9 Aspect Ratio) -->
        <div class="relative w-full aspect-video overflow-hidden bg-zinc-900">
            
            <img src="{{ Str::startsWith($project->thumbnail, 'http') ? $project->thumbnail : (file_exists(public_path('images/' . $project->thumbnail)) ? asset('images/' . $project->thumbnail) : (file_exists(public_path('storage/' . $project->thumbnail)) ? asset('storage/' . $project->thumbnail) : asset('images/project_portfolio_thumb.svg'))) }}" 
                 alt="{{ $project->title }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" 
                 loading="lazy" />

            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#09090B] via-transparent to-transparent opacity-80 group-hover:opacity-60 transition-opacity"></div>

            <!-- Category & Featured Badges -->
            <div class="absolute top-4 left-4 right-4 flex items-center justify-between pointer-events-none">
                <span class="px-3 py-1 rounded-full text-xs font-semibold font-mono bg-[#09090B]/80 backdrop-blur-md text-purple-300 border border-purple-500/30 shadow-lg">
                    {{ $project->category }}
                </span>

                @if($project->is_featured)
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-lg flex items-center gap-1">
                        ★ Featured
                    </span>
                @endif
            </div>

            <!-- Completion Date & Status pill bottom left -->
            <div class="absolute bottom-3 left-4 flex items-center gap-2 font-mono text-[11px] text-zinc-300">
                <span class="px-2.5 py-0.5 rounded-md bg-zinc-900/80 backdrop-blur-md border border-zinc-700/80">
                    {{ $project->completion_date ?? '2025' }}
                </span>
                <span class="px-2.5 py-0.5 rounded-md bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                    ● {{ $project->status }}
                </span>
            </div>
        </div>

        <!-- Card Body Content -->
        <div class="p-6">
            
            <h3 class="text-xl font-bold text-white group-hover:text-purple-300 transition-colors mb-2 line-clamp-1">
                <a href="{{ route('projects.show', $project->slug) }}">
                    {{ $project->title }}
                </a>
            </h3>

            <p class="text-zinc-400 text-sm leading-relaxed mb-6 line-clamp-2">
                {{ $project->summary }}
            </p>

            <!-- Tech Badges -->
            <div class="flex flex-wrap gap-1.5 mb-6">
                @if(is_array($project->tech_stack))
                    @foreach(array_slice($project->tech_stack, 0, 5) as $tech)
                        <span class="px-2.5 py-1 rounded-lg text-xs font-mono bg-zinc-800/80 text-zinc-300 border border-zinc-700/50">
                            {{ $tech }}
                        </span>
                    @endforeach
                    @if(count($project->tech_stack) > 5)
                        <span class="px-2 py-1 rounded-lg text-xs font-mono text-zinc-500">
                            +{{ count($project->tech_stack) - 5 }}
                        </span>
                    @endif
                @endif
            </div>

        </div>
    </div>

    <!-- Card Footer Actions -->
    <div class="px-6 pb-6 pt-0 flex items-center justify-between border-t border-zinc-800/60 mt-auto pt-4">
        
        <div class="flex items-center gap-3">
            @if($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="p-2 rounded-xl glass-panel text-zinc-400 hover:text-white hover:border-purple-500/50 transition-colors" title="View Source Code">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                </a>
            @endif

            @if($project->demo_url)
                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="p-2 rounded-xl glass-panel text-zinc-400 hover:text-cyan-400 hover:border-cyan-500/50 transition-colors" title="Live Demo">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            @endif
        </div>

        <!-- Detail Navigation Button -->
        <a href="{{ route('projects.show', $project->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-400 hover:text-purple-300 transition-colors group-hover:translate-x-1 duration-300">
            <span>View Architecture</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>

    </div>

</div>
