<section id="experience" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center mb-16">
            <span class="px-3.5 py-1.5 rounded-full glass-panel text-xs font-mono text-cyan-400 font-semibold uppercase tracking-widest mb-3 border-cyan-500/30">
                03. CAREER JOURNEY
            </span>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Work <span class="text-gradient">Experience</span>
            </h2>
            <div class="w-16 h-1 bg-gradient-to-r from-cyan-500 to-emerald-500 rounded-full mt-4"></div>
        </div>

        <!-- Vertical Timeline Design -->
        <div class="max-w-4xl mx-auto relative">
            
            <!-- Timeline Center Spine Line -->
            <div class="absolute left-4 sm:left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-purple-500 via-blue-500 to-cyan-500 -translate-x-1/2 hidden sm:block"></div>

            <div class="space-y-12">
                @foreach($workExperiences as $index => $exp)
                    <div class="relative flex flex-col sm:flex-row items-center gap-8 {{ $index % 2 === 0 ? 'sm:flex-row-reverse' : '' }}">
                        
                        <!-- Timeline Dot Marker -->
                        <div class="absolute left-4 sm:left-1/2 top-6 -translate-x-1/2 w-5 h-5 rounded-full bg-[#09090B] border-4 border-purple-500 shadow-lg shadow-purple-500/50 z-20 hidden sm:block"></div>

                        <!-- Card Container -->
                        <div class="w-full sm:w-[calc(50%-2rem)]">
                            <div class="glass-panel p-8 rounded-3xl border-zinc-800/80 hover:border-purple-500/40 transition-all duration-300 group relative">
                                
                                <!-- Duration Badge -->
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/30 text-purple-300 font-mono text-xs font-semibold mb-4">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $exp->start_date }} - {{ $exp->end_date }}</span>
                                </div>

                                <!-- Position & Company -->
                                <h3 class="text-xl font-bold text-white group-hover:text-purple-300 transition-colors mb-1">
                                    {{ $exp->position }}
                                </h3>
                                <div class="text-sm font-semibold text-blue-400 mb-4 flex items-center gap-2">
                                    <span class="p-1 rounded-md bg-blue-500/20">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    </span>
                                    <span>{{ $exp->company }}</span>
                                    <span class="text-zinc-500">•</span>
                                    <span class="text-zinc-400 font-normal text-xs">{{ $exp->location }}</span>
                                </div>

                                <!-- Responsibilities List -->
                                <ul class="space-y-2 text-sm text-zinc-300 leading-relaxed">
                                    @if(is_array($exp->description))
                                        @foreach($exp->description as $point)
                                            <li class="flex items-start gap-2.5">
                                                <span class="text-purple-400 mt-1">▸</span>
                                                <span>{{ $point }}</span>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>

                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>

    </div>
</section>
