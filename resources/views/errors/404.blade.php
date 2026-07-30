@extends('layouts.app')

@section('title', '404 - Page Not Found | Ahmad Ludfi Ikhwana')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-20 px-4 relative z-10">
    <div class="max-w-md w-full glass-panel p-10 rounded-3xl border-purple-500/30 text-center shadow-2xl relative overflow-hidden">
        
        <div class="text-7xl font-extrabold text-gradient font-mono mb-4">404</div>
        <h1 class="text-2xl font-bold text-white mb-3">Page Not Found</h1>
        <p class="text-sm text-zinc-400 leading-relaxed mb-8">
            The page or project architectural case study you are searching for does not exist or has been moved.
        </p>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold text-xs text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 transition-all shadow-lg shadow-purple-500/25">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Return to Portfolio Home</span>
        </a>

    </div>
</div>
@endsection
