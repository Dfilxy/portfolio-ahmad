<footer class="py-12 relative z-10 border-t border-zinc-800/80 bg-[#09090B]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            
            <!-- Brand & Copyright -->
            <div class="flex flex-col items-center md:items-start text-center md:text-left">
                <a href="{{ route('home') }}" class="font-extrabold text-lg tracking-tight text-white mb-1">
                    Ahmad Ludfi <span class="text-gradient">Ikhwana</span>
                </a>
                <p class="text-xs text-zinc-500 font-mono">
                    © {{ date('Y') }} All Rights Reserved. Built with Laravel 12 & Alpine.js.
                </p>
            </div>

            <!-- Quick Links Nav -->
            <div class="flex items-center gap-6 text-xs text-zinc-400 font-medium">
                <a href="#about" class="hover:text-white transition-colors">About</a>
                <a href="#skills" class="hover:text-white transition-colors">Skills</a>
                <a href="#projects" class="hover:text-white transition-colors">Projects</a>
                <a href="#certificates" class="hover:text-white transition-colors">Certificates</a>
                <a href="#contact" class="hover:text-white transition-colors">Contact</a>
            </div>

            <!-- Back to top action button -->
            <div>
                <button x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl glass-panel text-xs font-semibold text-zinc-300 hover:text-white hover:border-purple-500/50 transition-all">
                    <span>Back to Top</span>
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                </button>
            </div>

        </div>

    </div>
</footer>
