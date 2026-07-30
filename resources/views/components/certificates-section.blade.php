<section id="certificates" 
         x-data="{ 
            lightboxOpen: false, 
            activeImage: '', 
            activeTitle: '',
            openLightbox(img, title) {
                this.activeImage = img;
                this.activeTitle = title;
                this.lightboxOpen = true;
            }
         }"
         class="py-24 relative z-10">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center mb-16">
            <span class="px-3.5 py-1.5 rounded-full glass-panel text-xs font-mono text-amber-400 font-semibold uppercase tracking-widest mb-3 border-amber-500/30">
                05. VERIFIED CREDENTIALS
            </span>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Certificates & <span class="text-gradient">Honors</span>
            </h2>
            <div class="w-16 h-1 bg-gradient-to-r from-amber-500 to-orange-500 rounded-full mt-4"></div>
        </div>

        <!-- Certificates Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($certificates as $cert)
                @php
                    $imgSrc = Str::startsWith($cert->image, 'http') ? $cert->image : (file_exists(public_path('images/' . $cert->image)) ? asset('images/' . $cert->image) : (file_exists(public_path('storage/' . $cert->image)) ? asset('storage/' . $cert->image) : asset('images/cert_ml_specialization.svg')));
                @endphp

                <div class="glass-card rounded-3xl overflow-hidden group border-zinc-800/80 hover:border-amber-500/50 transition-all flex flex-col justify-between">
                    
                    <div>
                        <!-- Certificate Image Preview Box -->
                        <div class="relative w-full aspect-[4/3] overflow-hidden bg-zinc-900 cursor-pointer"
                             x-on:click="openLightbox('{{ $imgSrc }}', '{{ addslashes($cert->title) }}')">
                            
                            <img src="{{ $imgSrc }}" 
                                 alt="{{ $cert->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 loading="lazy" />

                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="px-3.5 py-1.5 rounded-full glass-panel text-xs font-semibold text-white flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Expand Certificate</span>
                                </span>
                            </div>

                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-zinc-900/80 backdrop-blur-md text-[11px] font-mono text-amber-400 border border-amber-500/30">
                                {{ $cert->issue_year }}
                            </span>
                        </div>

                        <!-- Info -->
                        <div class="p-5">
                            <h3 class="text-base font-bold text-white mb-1 line-clamp-2 group-hover:text-amber-300 transition-colors">
                                {{ $cert->title }}
                            </h3>
                            <div class="text-xs font-medium text-zinc-400 mb-4">
                                {{ $cert->issuer }}
                            </div>
                        </div>
                    </div>

                    <!-- Footer Action -->
                    <div class="p-5 pt-0">
                        @if($cert->credential_url)
                            <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl glass-panel text-xs font-semibold text-zinc-300 hover:text-white hover:border-amber-500/50 transition-all">
                                <span>Verify Credential</span>
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>

    </div>

    <!-- Lightbox Modal -->
    <div x-show="lightboxOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-on:keydown.escape.window="lightboxOpen = false"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/90 backdrop-blur-xl"
         style="display: none;">
        
        <div class="relative max-w-4xl w-full glass-panel p-4 rounded-3xl border-zinc-700 overflow-hidden flex flex-col items-center">
            <button x-on:click="lightboxOpen = false" class="absolute top-4 right-4 p-2.5 rounded-full bg-zinc-800 text-zinc-400 hover:text-white transition-colors z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <img :src="activeImage" :alt="activeTitle" class="max-h-[80vh] w-auto object-contain rounded-2xl mb-4" />
            <h3 class="text-base font-bold text-white text-center" x-text="activeTitle"></h3>
        </div>
    </div>

</section>
