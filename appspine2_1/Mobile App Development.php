<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile App Development | YourBrand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Mobile-specific floating animation */
        @keyframes phone-float {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
        }
        .animate-phone { animation: phone-float 5s ease-in-out infinite; }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans">

    <?php include 'components/header.php'; ?>

    <header class="pt-28 pb-20 px-6 bg-gradient-to-b from-blue-50 to-white overflow-hidden">
        <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-12 items-center">
            <div class="text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold uppercase tracking-widest mb-6">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                    </span>
                    Mobile-First Innovation
                </div>
                <h1 class="text-5xl md:text-7xl font-black text-slate-900 mb-6 leading-[1.1]">
                    Built for <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">The Pocket.</span>
                </h1>
                <p class="text-slate-500 text-lg mb-10 leading-relaxed">
                    We specialize in high-impact mobile applications that leverage device hardware to create seamless, intuitive, and addictive user experiences.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#process" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-600 transition-all">View Our Process</a>
                    <div class="flex -space-x-3">
                        <div class="w-12 h-12 rounded-full border-4 border-white bg-slate-200 flex items-center justify-center text-xl"><i class="fa-brands fa-apple text-slate-600"></i></div>
                        <div class="w-12 h-12 rounded-full border-4 border-white bg-slate-200 flex items-center justify-center text-xl"><i class="fa-brands fa-android text-green-600"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="relative flex justify-center">
                <div class="w-[280px] h-[560px] bg-slate-900 rounded-[3rem] border-[8px] border-slate-800 shadow-2xl overflow-hidden animate-phone relative z-10">
                    <div class="w-full h-full bg-blue-600 p-6 flex flex-col justify-end">
                        <div class="w-12 h-12 bg-white/20 rounded-xl mb-4"></div>
                        <div class="w-full h-4 bg-white/30 rounded-full mb-2"></div>
                        <div class="w-2/3 h-4 bg-white/10 rounded-full mb-8"></div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="h-20 bg-white/20 rounded-2xl"></div>
                            <div class="h-20 bg-white/20 rounded-2xl"></div>
                        </div>
                    </div>
                </div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-blue-400/20 rounded-full filter blur-[80px]"></div>
            </div>
        </div>
    </header>

    <section class="py-24 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="mb-16">
                <h2 class="text-3xl font-bold mb-4">Leveraging Device Hardware</h2>
                <p class="text-slate-500">Unlike web software, our mobile apps integrate deeply with the phone's ecosystem.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div class="p-8 rounded-[32px] bg-slate-50 border border-slate-100 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-white shadow-sm rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-hand-pointer text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-xl mb-3">Haptic Feedback</h4>
                    <p class="text-slate-500 text-sm">Tactile responses that make every interaction feel physical and premium.</p>
                </div>

                <div class="p-8 rounded-[32px] bg-slate-50 border border-slate-100 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-white shadow-sm rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-location-dot text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-xl mb-3">Geofencing & Maps</h4>
                    <p class="text-slate-500 text-sm">Location-aware features that trigger actions based on where your users are.</p>
                </div>

                <div class="p-8 rounded-[32px] bg-slate-50 border border-slate-100 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-white shadow-sm rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-bell text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-xl mb-3">Smart Notifications</h4>
                    <p class="text-slate-500 text-sm">Keep users engaged with personalized, timely alerts and dynamic island support.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-900 text-white px-6 overflow-hidden relative">
        <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold mb-8 italic">Choose Your <span class="text-blue-500 not-italic uppercase tracking-tighter">Stack</span></h2>
                <div class="space-y-6">
                    <div class="glass-card p-6 rounded-3xl">
                        <h4 class="font-bold text-blue-400 mb-2">Native (Swift / Kotlin)</h4>
                        <p class="text-sm text-slate-300">Absolute best performance, full hardware access, and the smoothest animations possible.</p>
                    </div>
                    <div class="glass-card p-6 rounded-3xl">
                        <h4 class="font-bold text-indigo-400 mb-2">Cross-Platform (React Native / Flutter)</h4>
                        <p class="text-sm text-slate-300">One codebase for both iOS and Android. Faster time-to-market and lower maintenance costs.</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="grid grid-cols-2 gap-4">
                    <div class="aspect-square glass-card rounded-full flex flex-col items-center justify-center text-center p-4">
                        <span class="text-3xl font-black mb-1 text-blue-500">60+</span>
                        <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400">FPS Performance</p>
                    </div>
                    <div class="aspect-square glass-card rounded-full flex flex-col items-center justify-center text-center p-4 mt-12">
                        <span class="text-3xl font-black mb-1 text-indigo-500">Zero</span>
                        <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400">Latency</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="py-24 px-6 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-20">
                <h2 class="text-3xl font-black mb-4">The App Launchpad</h2>
                <p class="text-slate-500">Our 4-stage process to getting you featured on the stores.</p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-4">
                <div class="group">
                    <div class="h-1 bg-slate-100 w-full mb-8 overflow-hidden">
                        <div class="h-full bg-blue-600 w-1/4 group-hover:w-full transition-all duration-700"></div>
                    </div>
                    <h5 class="font-black text-slate-900 mb-2 uppercase text-xs tracking-tighter">01. App Logic</h5>
                    <p class="text-slate-500 text-[11px] leading-relaxed">Mapping out offline storage, API syncing, and user authentication flows.</p>
                </div>
                <div class="group">
                    <div class="h-1 bg-slate-100 w-full mb-8 overflow-hidden">
                        <div class="h-full bg-blue-600 w-1/4 group-hover:w-full transition-all duration-700"></div>
                    </div>
                    <h5 class="font-black text-slate-900 mb-2 uppercase text-xs tracking-tighter">02. Mobile UI</h5>
                    <p class="text-slate-500 text-[11px] leading-relaxed">Designing for thumbs. We ensure every button is reachable and every gesture is natural.</p>
                </div>
                <div class="group">
                    <div class="h-1 bg-slate-100 w-full mb-8 overflow-hidden">
                        <div class="h-full bg-blue-600 w-1/4 group-hover:w-full transition-all duration-700"></div>
                    </div>
                    <h5 class="font-black text-slate-900 mb-2 uppercase text-xs tracking-tighter">03. Performance</h5>
                    <p class="text-slate-500 text-[11px] leading-relaxed">Optimization of battery usage, image caching, and cold-start speed.</p>
                </div>
                <div class="group">
                    <div class="h-1 bg-slate-100 w-full mb-8 overflow-hidden">
                        <div class="h-full bg-blue-600 w-1/4 group-hover:w-full transition-all duration-700"></div>
                    </div>
                    <h5 class="font-black text-slate-900 mb-2 uppercase text-xs tracking-tighter">04. Store Assets</h5>
                    <p class="text-slate-500 text-[11px] leading-relaxed">Handling screenshots, metadata, and submission for App Store and Play Store.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto bg-blue-600 rounded-[40px] p-12 text-center shadow-2xl shadow-blue-200">
            <h2 class="text-3xl font-bold text-white mb-6">Ready to launch your mobile vision?</h2>
            <a href="contact.php" class="bg-white text-blue-600 px-12 py-4 rounded-full font-bold hover:bg-slate-100 transition-all inline-block">Schedule a Demo</a>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>

</body>
</html>