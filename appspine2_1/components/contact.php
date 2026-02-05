<style>
    /* --- Modern AppSpine Styles --- */
    
    /* Fix for labels getting cut at the top */
    #contact .relative {
        padding-top: 0.5rem;
    }

    /* Floating Label Logic */
    #contact .peer:focus ~ label,
    #contact .peer:not(:placeholder-shown) ~ label {
        transform: translateY(-1.75rem) scale(0.9);
        color: #2563eb !important;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    /* Gradient Animation for "Future" */
    @keyframes textFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .animate-gradient-text {
        background-size: 200% auto;
        animation: textFlow 4s linear infinite;
    }

    /* Avatar hover effect */
    .avatar-stack div {
        transition: transform 0.3s ease;
    }
    .avatar-stack div:hover {
        transform: translateY(-4px);
        z-index: 20;
    }
</style>

<section id="contact" class="relative py-24 bg-white overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(at_0%_0%,_rgba(37,99,235,0.05)_0%,_transparent_50%),_radial-gradient(at_100%_100%,_rgba(34,211,238,0.05)_0%,_transparent_50%)]"></div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-6xl mx-auto flex flex-col lg:flex-row gap-8">
            
            <div class="lg:w-1/3 bg-slate-900 rounded-[2.5rem] p-10 text-white flex flex-col justify-between overflow-hidden relative group">
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <div class="bg-white/5 border border-white/10 backdrop-blur-md py-1 px-3 rounded-full">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400 flex items-center gap-2">
                                <span class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></span>
                                Available
                            </span>
                        </div>
                    </div>

                    <h2 class="text-4xl lg:text-5xl font-black tracking-tighter leading-tight mb-6">
                        Build the <br>
                        <span class="bg-gradient-to-r from-blue-400 via-cyan-400 to-blue-500 bg-clip-text text-transparent animate-gradient-text">future</span> together.
                    </h2>
                    <p class="text-slate-400 text-lg leading-relaxed mb-8">
                        Architecting the backbone for global leaders like <span class="text-white font-medium">Germanleap</span> and <span class="text-white font-medium">Biztura</span>.
                    </p>

                    <div class="flex items-center gap-3 pt-6 border-t border-white/10">
                        <div class="flex -space-x-3 avatar-stack">
                            <div class="w-8 h-8 rounded-full border-2 border-slate-900 bg-slate-800 flex items-center justify-center text-[10px] font-bold">GL</div>
                            <div class="w-8 h-8 rounded-full border-2 border-slate-900 bg-slate-800 flex items-center justify-center text-[10px] font-bold">BZ</div>
                            <div class="w-8 h-8 rounded-full border-2 border-slate-900 bg-blue-600 flex items-center justify-center text-[10px] font-bold">+</div>
                        </div>
                        <span class="text-xs text-slate-500 font-medium tracking-wide">Trusted by 20+ Partners</span>
                    </div>
                </div>
                
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-600 rounded-full blur-[80px] opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
            </div>

            <div class="lg:w-2/3 bg-slate-50/50 backdrop-blur-md rounded-[2.5rem] p-10 md:p-14 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500">
                <form action="backend/send-mail.php" method="POST" class="space-y-12">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-12">
                        
                        <div class="relative">
                            <input type="text" name="name" id="name" required placeholder=" " 
                                   class="peer w-full py-2 bg-transparent border-b border-slate-300 outline-none focus:border-blue-600 transition-all text-xl font-medium" />
                            <label for="name" class="absolute left-0 top-2 text-slate-400 pointer-events-none transition-all duration-300 origin-left">
                                Full Name
                            </label>
                        </div>

                        <div class="relative">
                            <input type="email" name="email" id="email" required placeholder=" " 
                                   class="peer w-full py-2 bg-transparent border-b border-slate-300 outline-none focus:border-blue-600 transition-all text-xl font-medium" />
                            <label for="email" class="absolute left-0 top-2 text-slate-400 pointer-events-none transition-all duration-300 origin-left">
                                Email Address
                            </label>
                        </div>

                    </div>

                    <div class="relative">
                        <textarea name="message" id="message" rows="2" required placeholder=" " 
                                  class="peer w-full py-2 bg-transparent border-b border-slate-300 outline-none focus:border-blue-600 transition-all text-xl font-medium resize-none"></textarea>
                        <label for="message" class="absolute left-0 top-2 text-slate-400 pointer-events-none transition-all duration-300 origin-left">
                            Project Vision
                        </label>
                    </div>

                    <button type="submit" class="group w-full md:w-auto px-12 py-5 bg-slate-900 text-white rounded-2xl font-bold uppercase tracking-[0.2em] text-xs hover:bg-blue-600 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-4">
                        Send Inquiry
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>