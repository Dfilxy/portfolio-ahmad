<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>@yield('title', $seoTitle ?? 'Ahmad Ludfi Ikhwana | Senior Software Engineer & Backend Developer')</title>
    <meta name="description" content="@yield('meta_description', $seoDescription ?? 'Portfolio of Ahmad Ludfi Ikhwana - Software Engineer specializing in Laravel, Python, FastAPI, and Machine Learning.')">
    <meta name="keywords" content="{{ $seoKeywords ?? 'Ahmad Ludfi Ikhwana, Software Engineer, Backend Developer, Laravel, Machine Learning' }}">
    <meta name="author" content="Ahmad Ludfi Ikhwana">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $seoTitle ?? 'Ahmad Ludfi Ikhwana | Portfolio')">
    <meta property="og:description" content="@yield('meta_description', $seoDescription ?? 'Software Engineer & Backend Developer Portfolio')">
    <meta property="og:image" content="{{ asset('images/photo.jpg') }}">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $seoTitle ?? 'Ahmad Ludfi Ikhwana | Portfolio')">
    <meta name="twitter:description" content="@yield('meta_description', $seoDescription ?? 'Software Engineer & Backend Developer Portfolio')">
    <meta name="twitter:image" content="{{ asset('images/photo.jpg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "Person",
      "name": "Ahmad Ludfi Ikhwana",
      "jobTitle": "Software Engineer & Backend Developer",
      "url": "{{ url('/') }}",
      "sameAs": [
        "https://github.com/ahmadludfi",
        "https://linkedin.com/in/ahmadludfi",
        "https://instagram.com/ahmadludfi"
      ],
      "knowsAbout": ["Software Engineering", "Laravel", "Python", "FastAPI", "Django", "Machine Learning", "MySQL"]
    }
    </script>
</head>
<body class="bg-[#09090B] text-zinc-100 font-sans antialiased selection:bg-purple-500/30 selection:text-purple-200 min-h-screen relative overflow-x-hidden" x-data="{ loading: true, toast: { show: false, message: '', type: 'success' } }" x-init="setTimeout(() => loading = false, 500)" x-on:show-toast.window="toast.show = true; toast.message = $event.detail.message; toast.type = $event.detail.type || 'success'; setTimeout(() => toast.show = false, 5000)">

    <!-- Top Scroll Progress Bar -->
    <div id="scroll-progress"></div>

    <!-- Initial Loading Revealer -->
    <div x-show="loading" class="fixed inset-0 bg-[#09090B] z-[999] flex flex-col items-center justify-center transition-opacity duration-500" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="relative flex items-center justify-center">
            <div class="w-16 h-16 rounded-full border-4 border-purple-500/20 border-t-purple-500 animate-spin"></div>
            <span class="absolute font-bold text-sm text-gradient">ALI</span>
        </div>
        <p class="mt-4 text-xs font-mono text-zinc-500 tracking-widest uppercase">Loading Portfolio...</p>
    </div>

    <!-- Global Toast Notification -->
    <div x-show="toast.show" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 right-6 z-[100] max-w-md p-4 rounded-xl glass-panel shadow-2xl flex items-center gap-3 border border-purple-500/40 text-sm"
         style="display: none;">
        <div class="p-2 rounded-lg bg-purple-500/20 text-purple-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div class="flex-1 text-zinc-200 font-medium" x-text="toast.message"></div>
        <button x-on:click="toast.show = false" class="text-zinc-500 hover:text-zinc-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Background Aurora Effect canvas -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-[20%] -left-[10%] w-[50vw] h-[50vw] rounded-full bg-purple-600/15 blur-[130px] animate-aurora-1"></div>
        <div class="absolute top-[30%] -right-[10%] w-[45vw] h-[45vw] rounded-full bg-blue-600/15 blur-[140px] animate-aurora-2"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-[40vw] h-[40vw] rounded-full bg-cyan-600/10 blur-[150px] animate-aurora-1"></div>
    </div>

    <!-- Navigation Header -->
    @include('components.navbar')

    <!-- Main Content -->
    <main class="relative z-10 pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Back To Top Floating Trigger -->
    <div x-data="{ showBackToTop: false }" 
         x-on:scroll.window="showBackToTop = (window.pageYOffset > 500)"
         class="fixed bottom-6 left-6 z-40">
        <button x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })" 
                x-show="showBackToTop" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-75"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-75"
                class="p-3.5 rounded-full glass-panel hover:border-purple-500/60 hover:text-purple-400 text-zinc-400 transition-all shadow-xl group">
            <svg class="w-5 h-5 group-hover:-translate-y-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
        </button>
    </div>

</body>
</html>
