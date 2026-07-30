<header x-data="{ scrolled: false, mobileOpen: false, activeSection: 'home' }" 
        x-on:scroll.window="scrolled = (window.pageYOffset > 20)" 
        :class="{ 'glass-nav py-3.5 shadow-2xl': scrolled, 'bg-transparent py-6': !scrolled }" 
        class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">

            <!-- Logo / Brand -->
            <a href="{{ route('home') }}" class="group flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-purple-600 to-blue-500 p-[1.5px] shadow-lg shadow-purple-500/20 group-hover:scale-105 transition-transform duration-300">
                    <div class="w-full h-full bg-[#09090B] rounded-[10.5px] flex items-center justify-center font-extrabold text-sm text-white">
                        ALI
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-base tracking-tight text-white group-hover:text-purple-400 transition-colors">Ahmad Ludfi</span>
                    <span class="text-[10px] font-mono text-zinc-400 tracking-wider">SOFTWARE ENGINEER</span>
                </div>
            </a>

            <!-- Desktop Nav Menu -->
            <nav class="hidden md:flex items-center gap-1 p-1.5 rounded-full glass-panel border-zinc-800/80">
                @php
                    $navItems = [
                        'home' => 'Home',
                        'about' => 'About',
                        'skills' => 'Skills',
                        'experience' => 'Experience',
                        'projects' => 'Projects',
                        'certificates' => 'Certificates',
                        'contact' => 'Contact',
                    ];
                @endphp

                @foreach($navItems as $id => $label)
                    <a href="{{ request()->is('/') ? '#'.$id : route('home').'#'.$id }}" 
                       class="px-4 py-2 text-xs font-medium rounded-full transition-all duration-300 text-zinc-400 hover:text-white hover:bg-zinc-800/60">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <!-- Action CTA Button & Admin Link -->
            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('cv.download') }}" class="relative group inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 transition-all shadow-lg shadow-purple-500/25 hover:shadow-purple-500/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Download CV</span>
                </a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="p-2 rounded-full glass-panel text-purple-400 hover:text-purple-300 transition-colors" title="Admin Dashboard">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <button x-on:click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-xl glass-panel text-zinc-300 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!mobileOpen">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="mobileOpen" style="display:none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="mobileOpen" 
         x-transition:enter="transition ease-out duration-200 transform"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150 transform"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden glass-panel border-t border-zinc-800/80 px-6 py-6 mt-3 shadow-2xl"
         style="display: none;">
        <div class="flex flex-col gap-3">
            @foreach($navItems as $id => $label)
                <a href="{{ request()->is('/') ? '#'.$id : route('home').'#'.$id }}" 
                   x-on:click="mobileOpen = false"
                   class="px-4 py-2.5 rounded-xl text-sm font-medium text-zinc-300 hover:text-white hover:bg-purple-600/20 transition-all">
                    {{ $label }}
                </a>
            @endforeach
            <a href="{{ route('cv.download') }}" class="mt-2 text-center py-3 rounded-xl font-semibold text-sm text-white bg-gradient-to-r from-purple-600 to-blue-600">
                Download CV
            </a>
        </div>
    </div>
</header>
