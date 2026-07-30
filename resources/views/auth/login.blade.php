<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Portfolio Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#09090B] text-zinc-100 min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-md w-full glass-panel p-8 rounded-3xl border-purple-500/30 shadow-2xl relative overflow-hidden">
        
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-purple-600 to-blue-500 p-[1.5px] mx-auto mb-4">
                <div class="w-full h-full bg-[#09090B] rounded-[14px] flex items-center justify-center font-extrabold text-lg text-white">
                    ALI
                </div>
            </div>
            <h1 class="text-2xl font-bold text-white">Admin Authentication</h1>
            <p class="text-xs text-zinc-400 mt-1">Sign in to manage portfolio projects and site settings</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-500/20 border border-rose-500/40 text-rose-300 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Admin Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@ludfi.com') }}" required 
                       class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white placeholder-zinc-600 border-zinc-800 focus:outline-none focus:border-purple-500/60" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" value="password123" required 
                       class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white placeholder-zinc-600 border-zinc-800 focus:outline-none focus:border-purple-500/60" />
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-zinc-400">
                    <input type="checkbox" name="remember" class="rounded bg-zinc-900 border-zinc-700 text-purple-600 focus:ring-0">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-2xl font-bold text-sm text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 shadow-xl shadow-purple-500/25 transition-all">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-purple-400 transition-colors">← Back to Public Portfolio</a>
        </div>

    </div>

</body>
</html>
