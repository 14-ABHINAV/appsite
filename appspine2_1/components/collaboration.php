<?php
/**
 * Collaboration Section - Animated Component
 */
?>

<style>
    /* 1. KEYFRAMES FOR MICRO-ANIMATIONS */
    @keyframes blob-float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    @keyframes card-entry {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes shimmer-sweep {
        0% { left: -100%; }
        100% { left: 150%; }
    }

    @keyframes float-hero {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
    }

    /* 2. UTILITY CLASSES */
    .animate-blob-slow {
        animation: blob-float 10s infinite alternate cubic-bezier(0.45, 0.05, 0.55, 0.95);
    }

    .shimmer-effect {
        position: absolute;
        top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(to right, transparent, rgba(255,255,255,0.3), transparent);
        transform: skewX(-25deg);
        pointer-events: none;
    }

    .colab-card:hover .shimmer-effect {
        animation: shimmer-sweep 0.8s ease-in-out forwards;
    }

    /* Controlled reveal on scroll */
    .reveal-hidden {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    .reveal-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Staggered delays using CSS Variables */
    .delay-1 { transition-delay: 0.1s; }
    .delay-2 { transition-delay: 0.2s; }
    .delay-3 { transition-delay: 0.3s; }
    .delay-4 { transition-delay: 0.4s; }

    .featured-float {
        animation: float-hero 4s ease-in-out infinite;
    }
</style>

<section id="collaboration" class="relative py-32 bg-slate-50 overflow-hidden">
    <div class="absolute top-0 -left-10 w-80 h-80 bg-blue-200/40 rounded-full blur-[100px] animate-blob-slow"></div>
    <div class="absolute bottom-0 -right-10 w-96 h-96 bg-indigo-200/30 rounded-full blur-[120px] animate-blob-slow" style="animation-delay: -5s;"></div>

    <div class="max-w-[1400px] mx-auto px-8 md:px-16 lg:px-24 relative z-10">
        <div class="text-center mb-20 max-w-2xl mx-auto">
            <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-[0.2em] text-blue-600 uppercase bg-blue-100/50 rounded-full">
                Partnership
            </span>
            <h2 class="font-heading text-4xl lg:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
                Collaboration <span class="text-blue-600 relative">Models
                    <svg class="absolute -bottom-2 left-0 w-full h-2 text-blue-200" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 0, 100 5" stroke="currentColor" stroke-width="3" fill="none"/></svg>
                </span>
            </h2>
            <p class="text-slate-500 text-lg font-medium opacity-80">Flexible engagement options tailored to your stage of growth.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <div class="colab-card reveal-hidden delay-1 p-10 rounded-[32px] bg-white border border-slate-100 hover:border-blue-400 transition-all duration-500 shadow-xl shadow-slate-200/40 hover:shadow-2xl hover:-translate-y-4 group relative overflow-hidden">
                <div class="shimmer-effect"></div>
                <div class="mb-8 w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center group-hover:rotate-[15deg] group-hover:scale-110 transition-all duration-500">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">Fixed Price</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Defined scope & budget for focused, milestone-based projects.</p>
                <div class="flex items-center text-blue-600 font-bold text-xs tracking-wider opacity-0 group-hover:opacity-100 group-hover:translate-x-2 transition-all">
                    VIEW DETAILS →
                </div>
            </div>

            <div class="colab-card reveal-hidden delay-2 p-10 rounded-[32px] bg-white border border-slate-100 hover:border-blue-400 transition-all duration-500 shadow-xl shadow-slate-200/40 hover:shadow-2xl hover:-translate-y-4 group relative overflow-hidden">
                <div class="shimmer-effect"></div>
                <div class="mb-8 w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center group-hover:rotate-[15deg] group-hover:scale-110 transition-all duration-500">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">Dedicated Team</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Your remote dev team seamlessly integrated into your internal workflow.</p>
                <div class="flex items-center text-blue-600 font-bold text-xs tracking-wider opacity-0 group-hover:opacity-100 group-hover:translate-x-2 transition-all">
                    VIEW DETAILS →
                </div>
            </div>

            <div class="colab-card reveal-hidden delay-3 p-10 rounded-[32px] bg-white border border-slate-100 hover:border-blue-400 transition-all duration-500 shadow-xl shadow-slate-200/40 hover:shadow-2xl hover:-translate-y-4 group relative overflow-hidden">
                <div class="shimmer-effect"></div>
                <div class="mb-8 w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center group-hover:rotate-[15deg] group-hover:scale-110 transition-all duration-500">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">Hourly / Agile</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Pay-as-you-go flexibility for rapidly evolving digital products.</p>
                <div class="flex items-center text-blue-600 font-bold text-xs tracking-wider opacity-0 group-hover:opacity-100 group-hover:translate-x-2 transition-all">
                    VIEW DETAILS →
                </div>
            </div>

            <div class="colab-card reveal-hidden delay-4 featured-float p-10 rounded-[32px] bg-blue-600 border border-blue-500 shadow-2xl shadow-blue-300 transition-all duration-500 hover:-translate-y-6 group relative overflow-hidden">
                <div class="shimmer-effect opacity-20"></div>
                <div class="mb-8 w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center group-hover:rotate-[-15deg] group-hover:scale-110 transition-all duration-500 border border-white/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-white mb-3">Startup Partner</h4>
                <p class="text-blue-100 text-sm leading-relaxed mb-6">End-to-end MVP development + scaling support and advisory.</p>
                <div class="flex items-center text-white font-bold text-xs tracking-wider group-hover:translate-x-2 transition-transform">
                    LET'S TALK →
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    // Trigger Reveal Animation on Scroll
    const observerOptions = { threshold: 0.15 };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('reveal-visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.colab-card').forEach(card => {
        observer.observe(card);
    });
</script>