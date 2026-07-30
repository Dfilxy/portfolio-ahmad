<section id="about" class="py-24 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center mb-16">
            <span class="px-3.5 py-1.5 rounded-full glass-panel text-xs font-mono text-purple-400 font-semibold uppercase tracking-widest mb-3 border-purple-500/30">
                01. BACKGROUND & GOALS
            </span>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                About <span class="text-gradient">Me</span>
            </h2>
            <div class="w-16 h-1 bg-gradient-to-r from-purple-500 to-blue-500 rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-stretch">

            <!-- About Narrative & Strengths -->
            <div class="lg:col-span-7 flex flex-col justify-between gap-8">
                
                <!-- Main Bio Card -->
                <div class="glass-panel p-8 rounded-3xl border-zinc-800/80 relative overflow-hidden group">
                    <div class="absolute -top-12 -right-12 w-40 h-40 bg-purple-600/10 rounded-full blur-2xl group-hover:bg-purple-600/20 transition-all duration-500"></div>
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-3">
                        <span class="p-2 rounded-xl bg-purple-500/20 text-purple-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        Software Engineer & Computer Science Graduate
                    </h3>
                    <p class="text-zinc-300 leading-relaxed text-base mb-6">
                        {{ $aboutBio }}
                    </p>
                    <p class="text-zinc-400 leading-relaxed text-sm">
                        I thrive in complex software engineering ecosystems where clean code standards, microservice modularity, and automated testing are top priorities. With experience bridging high-level web backends and low-level Machine Learning models, I bring a holistic technical perspective to development teams.
                    </p>
                </div>

                <!-- Career Objective -->
                <div class="glass-panel p-8 rounded-3xl border-zinc-800/80 bg-gradient-to-br from-zinc-900/80 to-purple-950/20 border-purple-500/20">
                    <h4 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Career Objective
                    </h4>
                    <p class="text-zinc-300 text-sm leading-relaxed">
                        {{ $careerObjective }}
                    </p>
                </div>

                <!-- Personal Strengths Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="glass-card p-4 rounded-2xl text-center border-zinc-800/80">
                        <div class="text-purple-400 font-extrabold text-xl mb-1">Architecture</div>
                        <div class="text-xs text-zinc-400 font-medium">Clean Code & MVC</div>
                    </div>
                    <div class="glass-card p-4 rounded-2xl text-center border-zinc-800/80">
                        <div class="text-blue-400 font-extrabold text-xl mb-1">Optimization</div>
                        <div class="text-xs text-zinc-400 font-medium">Fast Queries & Indexing</div>
                    </div>
                    <div class="glass-card p-4 rounded-2xl text-center border-zinc-800/80">
                        <div class="text-cyan-400 font-extrabold text-xl mb-1">AI / ML</div>
                        <div class="text-xs text-zinc-400 font-medium">Time-Series & Neural Nets</div>
                    </div>
                    <div class="glass-card p-4 rounded-2xl text-center border-zinc-800/80">
                        <div class="text-emerald-400 font-extrabold text-xl mb-1">Agile</div>
                        <div class="text-xs text-zinc-400 font-medium">Scrum & Teamwork</div>
                    </div>
                </div>

            </div>

            <!-- Education Timeline & Details -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                
                <div class="glass-panel p-8 rounded-3xl border-zinc-800/80 h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                            <span class="p-2 rounded-xl bg-blue-500/20 text-blue-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                            </span>
                            Education Background
                        </h3>

                        @foreach($educationExperiences as $edu)
                            <div class="relative pl-6 border-l-2 border-purple-500/40 mb-6 last:mb-0">
                                <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-[#09090B] border-2 border-purple-500"></div>
                                <div class="text-xs font-mono text-purple-400 font-semibold mb-1">{{ $edu->start_date }} - {{ $edu->end_date }}</div>
                                <h4 class="text-base font-bold text-white">{{ $edu->position }}</h4>
                                <div class="text-sm font-medium text-zinc-400 mb-2">{{ $edu->company }} • {{ $edu->location }}</div>
                                <ul class="space-y-1.5 text-xs text-zinc-400">
                                    @if(is_array($edu->description))
                                        @foreach($edu->description as $bullet)
                                            <li class="flex items-start gap-2">
                                                <span class="text-purple-400 font-bold">•</span>
                                                <span>{{ $bullet }}</span>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
                        @endforeach
                    </div>

                    <!-- Personal Information Quick Grid -->
                    <div class="mt-8 pt-6 border-t border-zinc-800/80 grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-zinc-500 block">LOCATION</span>
                            <span class="text-zinc-200 font-semibold">{{ $location }}</span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block">DEGREE</span>
                            <span class="text-zinc-200 font-semibold">Bachelor of Computer Science</span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block">EMAIL</span>
                            <span class="text-zinc-200 font-semibold truncate block">{{ $email }}</span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block">STATUS</span>
                            <span class="text-emerald-400 font-semibold">Available / Open to Work</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>
