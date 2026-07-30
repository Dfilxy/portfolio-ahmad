<section class="py-16 relative z-10 border-y border-zinc-800/80 bg-zinc-950/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            
            <!-- Stat Item 1 -->
            <div class="flex flex-col items-center text-center">
                <div class="text-3xl sm:text-5xl font-extrabold text-gradient font-mono mb-2">
                    {{ $stats['total_projects'] }}
                </div>
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-widest">
                    Projects Delivered
                </div>
            </div>

            <!-- Stat Item 2 -->
            <div class="flex flex-col items-center text-center">
                <div class="text-3xl sm:text-5xl font-extrabold text-gradient-purple font-mono mb-2">
                    {{ $stats['total_visitors'] }}
                </div>
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-widest">
                    Portfolio Visitors
                </div>
            </div>

            <!-- Stat Item 3 -->
            <div class="flex flex-col items-center text-center">
                <div class="text-3xl sm:text-5xl font-extrabold text-gradient font-mono mb-2">
                    {{ $stats['cv_downloads'] }}
                </div>
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-widest">
                    CV Downloads
                </div>
            </div>

            <!-- Stat Item 4 -->
            <div class="flex flex-col items-center text-center">
                <div class="text-3xl sm:text-5xl font-extrabold text-gradient-purple font-mono mb-2">
                    {{ $stats['total_skills'] }}
                </div>
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-widest">
                    Tech Stack Badges
                </div>
            </div>

        </div>

    </div>
</section>
