@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Global Site Configuration</h2>
            <p class="text-xs text-zinc-400">Manage Hero headlines, About bio, CV resume file, social media links, and SEO tags</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- 1. Hero & Profile Info -->
        <div class="glass-panel p-8 rounded-3xl border-zinc-800 space-y-6">
            <h3 class="text-lg font-bold text-white border-b border-zinc-800 pb-3 flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-purple-500/20 text-purple-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                Hero & Profile Information
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Display Name *</label>
                    <input type="text" name="hero_name" value="{{ old('hero_name', $settings['hero_name']) }}" required class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Typing Job Titles (Comma-separated) *</label>
                    <input type="text" name="hero_titles" value="{{ old('hero_titles', $settings['hero_titles']) }}" required class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" placeholder="Software Engineer, Backend Developer, IT Graduate" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Hero Professional Summary *</label>
                <textarea name="hero_summary" rows="3" required class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('hero_summary', $settings['hero_summary']) }}</textarea>
            </div>
        </div>

        <!-- 2. About & Career Goals -->
        <div class="glass-panel p-8 rounded-3xl border-zinc-800 space-y-6">
            <h3 class="text-lg font-bold text-white border-b border-zinc-800 pb-3 flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-blue-500/20 text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                About Me & Career Objective
            </h3>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">About Bio Narrative *</label>
                <textarea name="about_bio" rows="4" required class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('about_bio', $settings['about_bio']) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Career Objective</label>
                <textarea name="career_objective" rows="3" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('career_objective', $settings['career_objective']) }}</textarea>
            </div>
        </div>

        <!-- 3. Contact & Social Links -->
        <div class="glass-panel p-8 rounded-3xl border-zinc-800 space-y-6">
            <h3 class="text-lg font-bold text-white border-b border-zinc-800 pb-3 flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-cyan-500/20 text-cyan-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                Contact & Social Channels
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $settings['email']) }}" required class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $settings['phone']) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location', $settings['location']) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">GitHub URL</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $settings['github_url']) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">LinkedIn URL</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url']) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
                </div>
            </div>

            <!-- Resume Upload -->
            <div class="pt-4 border-t border-zinc-800">
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Upload / Replace Resume PDF File</label>
                <input type="file" name="resume_file" accept="application/pdf" class="text-xs text-zinc-400" />
                @if($settings['resume_pdf'])
                    <div class="mt-2 text-xs font-mono text-purple-400">Current CV file: {{ $settings['resume_pdf'] }}</div>
                @endif
            </div>
        </div>

        <!-- 4. SEO & Meta Settings -->
        <div class="glass-panel p-8 rounded-3xl border-zinc-800 space-y-6">
            <h3 class="text-lg font-bold text-white border-b border-zinc-800 pb-3 flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-emerald-500/20 text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                SEO & OpenGraph Configuration
            </h3>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">SEO Meta Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $settings['seo_title']) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">SEO Meta Description</label>
                <textarea name="seo_description" rows="3" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800">{{ old('seo_description', $settings['seo_description']) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">SEO Keywords</label>
                <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $settings['seo_keywords']) }}" class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white border-zinc-800" />
            </div>
        </div>

        <button type="submit" class="w-full py-4 rounded-2xl font-bold text-sm text-white bg-gradient-to-r from-purple-600 via-blue-600 to-emerald-500 hover:from-purple-500 hover:to-emerald-400 shadow-xl shadow-purple-500/25 transition-all">
            Save All Site Settings
        </button>

    </form>
</div>
@endsection
