<section id="contact" 
         x-data="{ 
            sending: false,
            formData: { name: '', email: '', subject: '', message: '' },
            submitForm() {
                this.sending = true;
                fetch('{{ route('contact.submit') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(this.formData)
                })
                .then(res => res.json())
                .then(data => {
                    this.sending = false;
                    if(data.success) {
                        $dispatch('show-toast', { message: data.message, type: 'success' });
                        this.formData = { name: '', email: '', subject: '', message: '' };
                    } else {
                        $dispatch('show-toast', { message: 'Failed to send message. Please check inputs.', type: 'error' });
                    }
                })
                .catch(err => {
                    this.sending = false;
                    $dispatch('show-toast', { message: 'An error occurred. Please try again.', type: 'error' });
                });
            }
         }"
         class="py-24 relative z-10">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center mb-16">
            <span class="px-3.5 py-1.5 rounded-full glass-panel text-xs font-mono text-emerald-400 font-semibold uppercase tracking-widest mb-3 border-emerald-500/30">
                06. GET IN TOUCH
            </span>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Let's Build <span class="text-gradient">Together</span>
            </h2>
            <p class="text-zinc-400 max-w-xl text-sm mt-3">
                Have a project idea, engineering role opportunity, or technical query? Drop me a line and let me respond within 24 hours.
            </p>
            <div class="w-16 h-1 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Contact Details & Map Card -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                
                <div class="glass-panel p-8 rounded-3xl border-zinc-800/80 space-y-6">
                    
                    <h3 class="text-xl font-bold text-white mb-6">Contact Information</h3>

                    <!-- Email Item -->
                    <a href="mailto:{{ $email }}" class="flex items-center gap-4 group p-3 rounded-2xl hover:bg-zinc-800/50 transition-colors">
                        <div class="p-3 rounded-xl bg-purple-500/20 text-purple-400 group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-zinc-500 font-medium">EMAIL ME</div>
                            <div class="text-sm font-semibold text-white group-hover:text-purple-300 transition-colors">{{ $email }}</div>
                        </div>
                    </a>

                    <!-- Location Item -->
                    <div class="flex items-center gap-4 p-3 rounded-2xl">
                        <div class="p-3 rounded-xl bg-blue-500/20 text-blue-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-zinc-500 font-medium">LOCATION</div>
                            <div class="text-sm font-semibold text-white">{{ $location }}</div>
                        </div>
                    </div>

                    <!-- Social Links Badges -->
                    <div class="pt-4 border-t border-zinc-800/80">
                        <div class="text-xs text-zinc-500 font-medium mb-3">CONNECT ON SOCIAL MEDIA</div>
                        <div class="flex items-center gap-3">
                            <a href="{{ $githubUrl }}" target="_blank" rel="noopener" class="p-3 rounded-xl glass-card text-zinc-400 hover:text-white hover:border-purple-500/50 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                            </a>
                            <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" class="p-3 rounded-xl glass-card text-zinc-400 hover:text-blue-400 hover:border-blue-500/50 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 10.9v8.37H9.25V10.9H6.46M7.86 6.74a1.62 1.62 0 1 0 0 3.24 1.62 1.62 0 0 0 0-3.24z"/></svg>
                            </a>
                            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="p-3 rounded-xl glass-card text-zinc-400 hover:text-pink-400 hover:border-pink-500/50 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Dark Map Embed Visual Component -->
                <div class="glass-panel p-2 rounded-3xl border-zinc-800/80 h-48 overflow-hidden relative">
                    <iframe class="w-full h-full rounded-2xl filter grayscale invert contrast-125 opacity-70" 
                            src="https://maps.google.com/maps?q=Indonesia&t=&z=5&ie=UTF8&iwloc=&output=embed" 
                            frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                    <div class="absolute inset-0 bg-[#09090B]/30 pointer-events-none rounded-2xl border border-purple-500/20"></div>
                </div>

            </div>

            <!-- Contact Interactive Form -->
            <div class="lg:col-span-7">
                
                <div class="glass-panel p-8 sm:p-10 rounded-3xl border-zinc-800/80">
                    <h3 class="text-xl font-bold text-white mb-6">Send Me a Message</h3>

                    <form x-on:submit.prevent="submitForm()" class="space-y-6">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Your Name *</label>
                                <input type="text" 
                                       x-model="formData.name" 
                                       required
                                       placeholder="John Doe" 
                                       class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white placeholder-zinc-600 border-zinc-800 focus:outline-none focus:border-purple-500/60 transition-colors" />
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Your Email *</label>
                                <input type="email" 
                                       x-model="formData.email" 
                                       required
                                       placeholder="john@example.com" 
                                       class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white placeholder-zinc-600 border-zinc-800 focus:outline-none focus:border-purple-500/60 transition-colors" />
                            </div>
                        </div>

                        <!-- Subject -->
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Subject</label>
                            <input type="text" 
                                   x-model="formData.subject" 
                                   placeholder="Project Opportunity / Technical Inquiry" 
                                   class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white placeholder-zinc-600 border-zinc-800 focus:outline-none focus:border-purple-500/60 transition-colors" />
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Message *</label>
                            <textarea x-model="formData.message" 
                                      required
                                      rows="5" 
                                      placeholder="Tell me about your project, timeline, or open position..." 
                                      class="w-full px-4 py-3 rounded-2xl glass-panel text-sm text-white placeholder-zinc-600 border-zinc-800 focus:outline-none focus:border-purple-500/60 transition-colors resize-none"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                :disabled="sending"
                                class="w-full py-4 rounded-2xl font-bold text-sm text-white bg-gradient-to-r from-purple-600 via-blue-600 to-emerald-500 hover:from-purple-500 hover:to-emerald-400 transition-all duration-300 shadow-xl shadow-purple-500/25 flex items-center justify-center gap-2 disabled:opacity-50">
                            <span x-show="!sending">Send Message</span>
                            <span x-show="sending" class="flex items-center gap-2" style="display: none;">
                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6.364 1.636l-.707.707M21 12h-1m-1.636 6.364l-.707-.707M12 20v-1m-6.364-1.636l.707-.707M3 12h1m1.636-6.364l.707.707"/></svg>
                                Sending...
                            </span>
                        </button>

                    </form>
                </div>

            </div>

        </div>

    </div>
</section>
