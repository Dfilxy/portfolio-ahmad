<section id="projects" 
         x-data="{ 
            selectedCategory: 'All', 
            searchQuery: '',
            filterProject(title, category, summary, techStack) {
                const matchesCategory = (this.selectedCategory === 'All' || category === this.selectedCategory);
                const q = this.searchQuery.toLowerCase().trim();
                const matchesSearch = !q || title.toLowerCase().includes(q) || summary.toLowerCase().includes(q) || techStack.toLowerCase().includes(q);
                return matchesCategory && matchesSearch;
            }
         }"
         class="py-24 relative z-10">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center mb-12">
            <span class="px-3.5 py-1.5 rounded-full glass-panel text-xs font-mono text-purple-400 font-semibold uppercase tracking-widest mb-3 border-purple-500/30">
                04. FEATURED WORK
            </span>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Software & <span class="text-gradient">AI Projects</span>
            </h2>
            <p class="text-zinc-400 max-w-xl text-sm mt-3">
                Production-grade software systems, machine learning models, and web applications engineered for scalability and speed.
            </p>
            <div class="w-16 h-1 bg-gradient-to-r from-purple-500 to-blue-500 rounded-full mt-4"></div>
        </div>

        <!-- Controls Area: Search Bar & Category Filters -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-12">
            
            <!-- Category Filter Tabs -->
            <div class="flex flex-wrap items-center justify-center gap-2 p-1.5 rounded-2xl glass-panel border-zinc-800/80 w-full md:w-auto">
                @php
                    $categories = ['All', 'Machine Learning', 'Web App', 'Backend API'];
                @endphp

                @foreach($categories as $cat)
                    <button x-on:click="selectedCategory = '{{ $cat }}'" 
                            :class="selectedCategory === '{{ $cat }}' ? 'bg-gradient-to-r from-purple-600 to-blue-600 text-white shadow-lg shadow-purple-500/25' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/50'"
                            class="px-4 py-2 rounded-xl text-xs font-semibold transition-all duration-300">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <!-- Live Search Bar Input -->
            <div class="relative w-full md:w-80">
                <input type="text" 
                       x-model="searchQuery" 
                       placeholder="Search projects or tech..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-2xl glass-panel text-xs text-white placeholder-zinc-500 border-zinc-800 focus:outline-none focus:border-purple-500/60 transition-colors" />
                <div class="absolute left-3.5 top-3 text-zinc-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button x-show="searchQuery" x-on:click="searchQuery = ''" class="absolute right-3.5 top-3 text-zinc-500 hover:text-zinc-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $project)
                <div x-show="filterProject('{{ addslashes($project->title) }}', '{{ addslashes($project->category) }}', '{{ addslashes($project->summary) }}', '{{ is_array($project->tech_stack) ? addslashes(implode(',', $project->tech_stack)) : '' }}')"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100">
                    @include('components.project-card', ['project' => $project])
                </div>
            @endforeach
        </div>

    </div>
</section>
