<section id="skills" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center mb-16">
            <span class="px-3.5 py-1.5 rounded-full glass-panel text-xs font-mono text-blue-400 font-semibold uppercase tracking-widest mb-3 border-blue-500/30">
                02. TECH STACK & TOOLS
            </span>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Skills & <span class="text-gradient">Proficiency</span>
            </h2>
            <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full mt-4"></div>
        </div>

        <!-- Categorized Skills Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @php
                $categoryIcons = [
                    'Programming' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
                    'Framework' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
                    'Database' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>',
                    'Machine Learning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                    'Tools' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a2 2 0 002 2h1a2 2 0 110 4h-1a2 2 0 00-2 2v1a2 2 0 11-4 0v-1a2 2 0 00-2-2H7a2 2 0 110-4h1a2 2 0 002-2V4z"/>'
                ];

                $categoryColors = [
                    'Programming' => ['text-purple-400', 'bg-purple-500/20', 'from-purple-500 to-indigo-500'],
                    'Framework' => ['text-blue-400', 'bg-blue-500/20', 'from-blue-500 to-cyan-500'],
                    'Database' => ['text-cyan-400', 'bg-cyan-500/20', 'from-cyan-500 to-teal-500'],
                    'Machine Learning' => ['text-emerald-400', 'bg-emerald-500/20', 'from-emerald-500 to-green-500'],
                    'Tools' => ['text-amber-400', 'bg-amber-500/20', 'from-amber-500 to-orange-500']
                ];
            @endphp

            @foreach($skills as $category => $skillGroup)
                @php
                    $colors = $categoryColors[$category] ?? ['text-purple-400', 'bg-purple-500/20', 'from-purple-500 to-blue-500'];
                    $icon = $categoryIcons[$category] ?? $categoryIcons['Programming'];
                @endphp

                <div class="glass-panel p-6 rounded-3xl border-zinc-800/80 hover:border-zinc-700/80 transition-all">
                    
                    <!-- Category Header -->
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-zinc-800/80">
                        <div class="p-2.5 rounded-xl {{ $colors[1] }} {{ $colors[0] }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $icon !!}
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">{{ $category }}</h3>
                    </div>

                    <!-- Skill Items -->
                    <div class="space-y-4">
                        @foreach($skillGroup as $sk)
                            <div>
                                <div class="flex items-center justify-between text-xs font-medium mb-1.5">
                                    <span class="text-zinc-200 font-semibold">{{ $sk->name }}</span>
                                    <span class="text-zinc-400 font-mono">{{ $sk->proficiency }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-zinc-800 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r {{ $colors[2] }} transition-all duration-1000 ease-out" 
                                         style="width: {{ $sk->proficiency }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section>
