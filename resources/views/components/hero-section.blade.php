<section id="home" 
         x-data="{ 
            mouseX: 0, 
            mouseY: 0, 
            titles: {{ json_encode($heroTitles) }},
            currentTitleIndex: 0,
            typedText: '',
            isDeleting: false,
            typeSpeed: 100,
            initTyping() {
                let currentFullText = this.titles[this.currentTitleIndex];
                if (this.isDeleting) {
                    this.typedText = currentFullText.substring(0, this.typedText.length - 1);
                    this.typeSpeed = 50;
                } else {
                    this.typedText = currentFullText.substring(0, this.typedText.length + 1);
                    this.typeSpeed = 100;
                }

                if (!this.isDeleting && this.typedText === currentFullText) {
                    this.typeSpeed = 2000;
                    this.isDeleting = true;
                } else if (this.isDeleting && this.typedText === '') {
                    this.isDeleting = false;
                    this.currentTitleIndex = (this.currentTitleIndex + 1) % this.titles.length;
                    this.typeSpeed = 500;
                }
                setTimeout(() => this.initTyping(), this.typeSpeed);
            }
         }"
         x-init="initTyping()"
         @mousemove="mouseX = ($event.clientX - window.innerWidth / 2) / 25; mouseY = ($event.clientY - window.innerHeight / 2) / 25"
         class="relative min-h-[90vh] flex items-center justify-center pt-16 pb-20 overflow-hidden">

    <!-- Floating Background Geometry Shapes with Parallax -->
    <div class="absolute inset-0 pointer-events-none z-0">
        <!-- Floating Sphere 1 -->
        <div class="absolute top-1/4 left-10 w-24 h-24 rounded-full bg-gradient-to-tr from-purple-500/20 to-blue-500/20 backdrop-blur-3xl border border-purple-500/30 animate-float"
             :style="`transform: translate(${mouseX * 0.8}px, ${mouseY * 0.8}px)`"></div>
        <!-- Floating Torus/Card 2 -->
        <div class="absolute bottom-1/3 right-12 w-32 h-32 rx-2xl bg-gradient-to-br from-blue-500/10 to-cyan-500/20 backdrop-blur-2xl border border-blue-500/20 rotate-12 animate-float" style="animation-delay: 2s;"
             :style="`transform: translate(${mouseX * -0.6}px, ${mouseY * -0.6}px) rotate(12deg)`"></div>
        <!-- Floating Pill 3 -->
        <div class="absolute top-1/3 right-1/4 w-20 h-10 rounded-full bg-purple-500/10 backdrop-blur-xl border border-purple-400/20 -rotate-45 animate-float" style="animation-delay: 4s;"
             :style="`transform: translate(${mouseX * 1.2}px, ${mouseY * 1.2}px)`"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- Hero Left Text Area -->
            <div class="lg:col-span-7 flex flex-col items-center lg:items-start text-center lg:text-left">

                <!-- Availability Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel border-purple-500/30 mb-8 animate-pulse-glow">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <span class="text-xs font-semibold tracking-wide text-zinc-300">Available for Software Engineer Roles</span>
                </div>

                <!-- Main Greeting & Name -->
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-white leading-tight mb-4">
                    Hi, I'm <br class="hidden sm:inline" />
                    <span class="text-gradient hover:opacity-90 transition-opacity">{{ $heroName }}</span>
                </h1>

                <!-- Typing Animation Role -->
                <div class="h-12 flex items-center mb-6">
                    <span class="text-xl sm:text-2xl lg:text-3xl font-mono text-purple-400 font-bold" x-text="typedText"></span>
                    <span class="inline-block w-2 h-7 bg-purple-400 ml-1 animate-pulse"></span>
                </div>

                <!-- Professional Summary -->
                <p class="text-base sm:text-lg text-zinc-400 max-w-2xl font-normal leading-relaxed mb-8">
                    {{ $heroSummary }}
                </p>

                <!-- Action CTA Buttons -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4">
                    <a href="#projects" class="group relative inline-flex items-center justify-center px-7 py-3.5 rounded-full font-semibold text-sm text-white bg-gradient-to-r from-purple-600 via-blue-600 to-cyan-500 hover:from-purple-500 hover:to-cyan-400 transition-all duration-300 shadow-xl shadow-purple-500/25 hover:shadow-purple-500/40 hover:-translate-y-0.5">
                        <span>View Projects</span>
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <a href="{{ route('cv.download') }}" class="group inline-flex items-center justify-center px-7 py-3.5 rounded-full font-semibold text-sm text-zinc-200 glass-card hover:text-white border-zinc-700/80 hover:border-purple-500/50 transition-all duration-300 hover:-translate-y-0.5">
                        <svg class="w-4 h-4 mr-2 text-purple-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Download CV</span>
                    </a>
                </div>

                <!-- Quick Tech Pill Badges -->
                <div class="mt-12 flex items-center gap-3 text-xs font-mono text-zinc-400">
                    <span class="text-zinc-500 uppercase tracking-wider font-semibold">Core Stack:</span>
                    <span class="px-2.5 py-1 rounded-md glass-panel border-purple-500/20 text-purple-300">Laravel 12</span>
                    <span class="px-2.5 py-1 rounded-md glass-panel border-blue-500/20 text-blue-300">Python</span>
                    <span class="px-2.5 py-1 rounded-md glass-panel border-cyan-500/20 text-cyan-300">FastAPI</span>
                    <span class="px-2.5 py-1 rounded-md glass-panel border-emerald-500/20 text-emerald-300">MySQL</span>
                </div>

            </div>

            <!-- Hero Right Avatar / Photo Frame -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative group" :style="`transform: translate(${mouseX * -0.5}px, ${mouseY * -0.5}px)`">
                    
                    <!-- Glowing Aura Effect behind avatar -->
                    <div class="absolute -inset-1.5 bg-gradient-to-r from-purple-600 via-blue-600 to-cyan-400 rounded-full blur-xl opacity-60 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-pulse-glow"></div>

                    <!-- Main Avatar Container -->
                    <div class="relative w-64 h-64 sm:w-80 sm:h-80 rounded-full glass-panel p-2 border-2 border-purple-500/30 overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/profile_photo.svg') }}" 
                             alt="Ahmad Ludfi Ikhwana" 
                             class="w-full h-full object-cover rounded-full transform group-hover:scale-105 transition-transform duration-500" loading="eager" />
                    </div>

                    <!-- Floating Metric Floating Badge 1 -->
                    <div class="absolute -bottom-2 -left-4 glass-panel px-4 py-2.5 rounded-2xl border border-purple-500/40 shadow-2xl flex items-center gap-3">
                        <div class="p-2 rounded-xl bg-purple-500/20 text-purple-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-zinc-400 font-medium">Projects Built</div>
                            <div class="text-sm font-bold text-white">15+ Production Apps</div>
                        </div>
                    </div>

                    <!-- Floating Metric Floating Badge 2 -->
                    <div class="absolute -top-2 -right-4 glass-panel px-4 py-2.5 rounded-2xl border border-blue-500/40 shadow-2xl flex items-center gap-3">
                        <div class="p-2 rounded-xl bg-blue-500/20 text-blue-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-zinc-400 font-medium">GPA Honor</div>
                            <div class="text-sm font-bold text-emerald-400">3.85 / 4.00</div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex flex-col items-center gap-2 opacity-70 hover:opacity-100 transition-opacity">
        <a href="#about" class="flex flex-col items-center gap-1 text-xs font-mono text-zinc-400 hover:text-purple-400">
            <span>SCROLL DOWN</span>
            <div class="w-5 h-9 rounded-full border-2 border-zinc-700 flex items-start justify-center p-1">
                <div class="w-1.5 h-2.5 rounded-full bg-purple-400 animate-bounce"></div>
            </div>
        </a>
    </div>

</section>
