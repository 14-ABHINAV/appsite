<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Appspine Technologies</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style type="text/tailwindcss">
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #1e293b; }
        
        /* --- NAVIGATION & DROPDOWNS --- */
        .floating-island-bg { background: rgba(255, 255, 255, 0.85); backdrop-blur: 15px; }
        .dropdown-menu { @apply absolute top-full left-1/2 -translate-x-1/2 mt-4 bg-white rounded-[30px] opacity-0 invisible translate-y-2 transition-all duration-300 z-[1100] border border-slate-100; }
        .group:hover .dropdown-menu { @apply opacity-100 visible translate-y-0; }
        .about-dropdown { width: 320px; padding: 30px; }
        .mega-menu-container { width: 1000px; padding: 40px; }
        
        /* --- FOOTER UI --- */
        .footer-head { @apply text-blue-500 text-[10px] font-black uppercase tracking-[3px] mb-8; }
        .footer-link { @apply text-slate-400 hover:text-blue-400 transition-colors text-sm; }
        .social-icon { @apply w-10 h-10 rounded-full bg-white/5 flex items-center justify-center border border-white/10 hover:bg-blue-600 hover:border-blue-600 transition-all; }
        .flag-circle { @apply w-10 h-10 rounded-full overflow-hidden border-2 border-white/20; }
        .watermark-text { color: rgba(255,255,255,0.03); }

        /* --- PAGE COMPONENTS --- */
        .service-card { @apply p-12 rounded-[4rem] border border-slate-100 transition-all duration-500 hover:shadow-2xl hover:shadow-blue-100 hover:-translate-y-2 bg-white; }
        .icon-box { @apply w-20 h-20 rounded-3xl flex items-center justify-center text-3xl mb-8 transition-colors; }
        .step-number { @apply text-6xl font-black text-slate-100 absolute -top-4 -left-4 z-0 group-hover:text-blue-50 transition-colors; }
        
        @layer utilities {
            .animate-float { animation: float 6s ease-in-out infinite; }
        }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
    </style>
</head>
<body class="overflow-x-hidden">

    <?php include 'components/header.php'; ?>

    <main class="pt-48 pb-20">
    
        <section id="about" class="max-w-7xl mx-auto px-6 text-center mb-32">
            <h2 class="text-blue-600 font-black uppercase tracking-[0.4em] text-xs mb-6">World-Class Engineering</h2>
            <h1 class="text-slate-900 text-6xl md:text-[100px] font-black tracking-tighter leading-[0.9] mb-10">
                Build for the <br> <span class="text-blue-600">Next Billion</span> Users.
            </h1>
            <p class="text-slate-500 text-xl max-w-3xl mx-auto leading-relaxed">
                From disruptive startups to Fortune 500 enterprises, we provide the technical architecture and creative vision required to dominate digital markets.
            </p>
        </section>

        <section id="services" class="max-w-[1400px] mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 mb-40">
            <div class="service-card group">
                <div class="icon-box bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-4">Mobile App Development</h3>
                <p class="text-slate-500 leading-relaxed mb-8">Crafting native iOS and Android experiences that users love, focusing on speed, security, and intuitive UX.</p>
                <ul class="space-y-3 mb-10">
                    <li class="flex items-center gap-2 text-sm font-bold text-slate-700"><i class="fa-solid fa-check text-blue-500"></i> Swift & Kotlin Native</li>
                    <li class="flex items-center gap-2 text-sm font-bold text-slate-700"><i class="fa-solid fa-check text-blue-500"></i> React Native & Flutter</li>
                </ul>
                <a href="#" class="text-blue-600 font-black uppercase tracking-widest text-[10px] flex items-center gap-2">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="service-card group">
                <div class="icon-box bg-orange-50 text-orange-600 group-hover:bg-orange-600 group-hover:text-white">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-4">Software Development</h3>
                <p class="text-slate-500 leading-relaxed mb-8">Bespoke software ecosystems designed to automate operations and solve specific enterprise pain points.</p>
                <ul class="space-y-3 mb-10">
                    <li class="flex items-center gap-2 text-sm font-bold text-slate-700"><i class="fa-solid fa-check text-orange-500"></i> Custom ERP/CRM</li>
                    <li class="flex items-center gap-2 text-sm font-bold text-slate-700"><i class="fa-solid fa-check text-orange-500"></i> Legacy Migration</li>
                </ul>
                <a href="#" class="text-orange-600 font-black uppercase tracking-widest text-[10px] flex items-center gap-2">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="service-card group">
                <div class="icon-box bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white">
                    <i class="fa-solid fa-pen-nib"></i>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-4">UI/UX Designing</h3>
                <p class="text-slate-500 leading-relaxed mb-8">Where data meets art. We design conversion-focused interfaces that communicate your brand values instantly.</p>
                <ul class="space-y-3 mb-10">
                    <li class="flex items-center gap-2 text-sm font-bold text-slate-700"><i class="fa-solid fa-check text-purple-500"></i> High-Fidelity Prototyping</li>
                    <li class="flex items-center gap-2 text-sm font-bold text-slate-700"><i class="fa-solid fa-check text-purple-500"></i> User Journey Mapping</li>
                </ul>
                <a href="#" class="text-purple-600 font-black uppercase tracking-widest text-[10px] flex items-center gap-2">Explore Service <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </section>

        <section class="py-32 bg-slate-50 border-y border-slate-100 mb-40">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                    <div>
                        <h2 class="text-blue-600 font-bold uppercase tracking-[0.3em] text-[10px] mb-6">Future-Proof Capabilities</h2>
                        <h3 class="text-5xl font-black text-slate-900 mb-8 leading-tight">Beyond Simple Apps. <br>We Build Engines.</h3>
                        <div class="space-y-8">
                            <div class="flex gap-6">
                                <div class="text-3xl text-blue-600"><i class="fa-solid fa-brain"></i></div>
                                <div>
                                    <h4 class="font-bold text-xl mb-2">AI & Machine Learning</h4>
                                    <p class="text-slate-500 text-sm">Integrating predictive analytics and NLP into your existing infrastructure for smarter decision making.</p>
                                </div>
                            </div>
                            <div class="flex gap-6">
                                <div class="text-3xl text-blue-600"><i class="fa-solid fa-shield-halved"></i></div>
                                <div>
                                    <h4 class="font-bold text-xl mb-2">Blockchain Solutions</h4>
                                    <p class="text-slate-500 text-sm">Decentralized ledgers and smart contracts for high-security fintech and supply chain transparency.</p>
                                </div>
                            </div>
                            <div class="flex gap-6">
                                <div class="text-3xl text-blue-600"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                <div>
                                    <h4 class="font-bold text-xl mb-2">Cloud Infrastructure</h4>
                                    <p class="text-slate-500 text-sm">Auto-scaling AWS/GCP architectures designed to handle millions of concurrent requests without downtime.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="aspect-square bg-white rounded-[4rem] shadow-2xl overflow-hidden p-8 border border-slate-200">
                            <div class="grid grid-cols-2 gap-4 h-full">
                                <div class="bg-blue-600 rounded-3xl p-8 text-white flex flex-col justify-end">
                                    <span class="text-4xl font-black">99.9%</span>
                                    <span class="text-[10px] uppercase font-bold tracking-widest opacity-80">Uptime Guarantee</span>
                                </div>
                                <div class="bg-slate-900 rounded-3xl p-8 text-white flex flex-col justify-end">
                                    <span class="text-4xl font-black">500+</span>
                                    <span class="text-[10px] uppercase font-bold tracking-widest opacity-80">Products Live</span>
                                </div>
                                <div class="bg-slate-100 rounded-3xl p-8 text-slate-900 flex flex-col justify-end col-span-2">
                                    <span class="text-4xl font-black">Global Scale</span>
                                    <span class="text-sm font-medium text-slate-500">Serving 30+ Industries across 5 continents.</span>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-[1400px] mx-auto px-6 mb-40">
            <div class="bg-slate-900 rounded-[5rem] p-16 md:p-24 relative overflow-hidden text-center">
                <h3 class="text-white text-4xl md:text-5xl font-black mb-16 relative z-10">Our Tech Stack <span class="text-blue-500">Philosophy.</span></h3>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 relative z-10">
                    <div class="flex flex-col items-center gap-4 group">
                        <div class="w-20 h-20 bg-white/5 border border-white/10 rounded-full flex items-center justify-center text-white text-3xl group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-500"><i class="fa-brands fa-react"></i></div>
                        <span class="text-white text-[10px] font-bold uppercase tracking-widest">React Native</span>
                    </div>
                    <div class="flex flex-col items-center gap-4 group">
                        <div class="w-20 h-20 bg-white/5 border border-white/10 rounded-full flex items-center justify-center text-white text-3xl group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-500"><i class="fa-brands fa-node-js"></i></div>
                        <span class="text-white text-[10px] font-bold uppercase tracking-widest">Node.js</span>
                    </div>
                    <div class="flex flex-col items-center gap-4 group">
                        <div class="w-20 h-20 bg-white/5 border border-white/10 rounded-full flex items-center justify-center text-white text-3xl group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-500"><i class="fa-brands fa-aws"></i></div>
                        <span class="text-white text-[10px] font-bold uppercase tracking-widest">AWS Cloud</span>
                    </div>
                    <div class="flex flex-col items-center gap-4 group">
                        <div class="w-20 h-20 bg-white/5 border border-white/10 rounded-full flex items-center justify-center text-white text-3xl group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-500"><i class="fa-brands fa-python"></i></div>
                        <span class="text-white text-[10px] font-bold uppercase tracking-widest">Python AI</span>
                    </div>
                    <div class="flex flex-col items-center gap-4 group">
                        <div class="w-20 h-20 bg-white/5 border border-white/10 rounded-full flex items-center justify-center text-white text-3xl group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-500"><i class="fa-brands fa-swift"></i></div>
                        <span class="text-white text-[10px] font-bold uppercase tracking-widest">Swift iOS</span>
                    </div>
                    <div class="flex flex-col items-center gap-4 group">
                        <div class="w-20 h-20 bg-white/5 border border-white/10 rounded-full flex items-center justify-center text-white text-3xl group-hover:bg-blue-600 group-hover:border-blue-600 transition-all duration-500"><i class="fa-brands fa-google"></i></div>
                        <span class="text-white text-[10px] font-bold uppercase tracking-widest">GoLang</span>
                    </div>
                </div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-white/5 text-[300px] font-black pointer-events-none select-none">APPSPINE</div>
            </div>
        </section>

        <section id="process" class="bg-slate-950 py-40 rounded-[5rem] overflow-hidden">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-10">
                    <div class="max-w-2xl text-left">
                        <h2 class="text-blue-500 font-black uppercase tracking-[0.4em] text-xs mb-6">Execution Excellence</h2>
                        <h3 class="text-white text-6xl font-black">How We Deliver <span class="text-blue-400 italic">Success.</span></h3>
                    </div>
                    <div class="text-slate-400 text-lg max-w-sm">A rigorous, four-stage development cycle designed to minimize risk and maximize velocity.</div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 relative">
                    <div class="group relative">
                        <h4 class="text-white text-2xl font-bold mb-6">Discovery</h4>
                        <p class="text-slate-400 text-sm leading-relaxed">Deep dive into market research, user persona definition, and technical feature mapping.</p>
                    </div>
                    <div class="group relative">
                        <h4 class="text-white text-2xl font-bold mb-6">Architecture</h4>
                        <p class="text-slate-400 text-sm leading-relaxed">Designing scalable cloud backends, security protocols, and intuitive logic flows.</p>
                    </div>
                    <div class="group relative">
                        <h4 class="text-white text-2xl font-bold mb-6">Sprint</h4>
                        <p class="text-slate-400 text-sm leading-relaxed">Agile development cycles with bi-weekly live staging updates and QA testing.</p>
                    </div>
                    <div class="group relative">
                        <h4 class="text-white text-2xl font-bold mb-6">Launch</h4>
                        <p class="text-slate-400 text-sm leading-relaxed">Seamless deployment and 24/7 post-launch hyper-care to ensure immediate ROI.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="portfolio" class="max-w-[1400px] mx-auto px-6 py-40">
            <div class="flex flex-col lg:flex-row gap-12">
                <aside class="w-full lg:w-1/4">
                    <div class="sticky top-32 space-y-8">
                        <div class="relative mb-10">
                            <input type="text" placeholder="Search projects.." class="w-full bg-slate-50 border border-slate-200 py-4 px-6 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            <button class="absolute right-4 top-1/2 -translate-y-1/2 text-blue-600"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                        <nav class="flex flex-wrap lg:flex-col gap-2">
                            <button class="text-left px-6 py-3 rounded-xl bg-blue-600 text-white font-bold text-sm">ALL</button>
                            <button class="text-left px-6 py-3 rounded-xl hover:bg-slate-50 text-slate-600 font-semibold text-sm transition-colors">Education App</button>
                            <button class="text-left px-6 py-3 rounded-xl hover:bg-slate-50 text-slate-600 font-semibold text-sm transition-colors">Logistics App</button>
                            <button class="text-left px-6 py-3 rounded-xl hover:bg-slate-50 text-slate-600 font-semibold text-sm transition-colors">Healthcare App</button>
                        </nav>
                    </div>
                </aside>

                <div class="flex-1 space-y-10">
                    <div class="bg-gradient-to-br from-orange-50 to-rose-50 rounded-[3rem] p-10 md:p-16 border border-orange-100/50 flex flex-col md:flex-row items-center gap-12 group transition-transform hover:-translate-y-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-6">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/e/ee/Isuzu_logo.svg" alt="Isuzu" class="h-6">
                                <span class="text-2xl font-black text-slate-900">— ERP</span>
                            </div>
                            <p class="text-slate-600 leading-relaxed mb-10">Isuzu Motors Ltd., a renowned Japanese automobile manufacturer, has long been a global leader in the production and sale of commercial vehicles.</p>
                            <a href="#" class="inline-flex items-center gap-3 bg-white border border-slate-200 py-4 px-8 rounded-full font-bold text-sm hover:shadow-xl transition-all">View Case Study <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                        <div class="flex-1">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80" class="rounded-3xl shadow-2xl border border-white group-hover:scale-105 transition-transform duration-700" alt="ERP Screen">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-black py-40 rounded-[5rem] overflow-hidden relative">
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="text-center mb-24">
                    <h2 class="text-5xl md:text-7xl font-black text-white mb-8 tracking-tighter">Reasons to Partner with <br> Our <span class="text-blue-500">Development Agency</span></h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="rounded-[3rem] overflow-hidden aspect-[4/5] border border-white/10 relative">
                        <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=800&q=80" class="w-full h-full object-cover opacity-60">
                        <div class="absolute top-10 right-10 bg-white/10 backdrop-blur-xl p-6 rounded-3xl border border-white/20 shadow-2xl">
                            <i class="fa-solid fa-chart-line text-blue-500 text-3xl mb-4"></i>
                            <p class="text-white font-bold">+140% Efficiency</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-16">
                        <div>
                            <span class="text-blue-500 font-black text-4xl opacity-20 block mb-4">01</span>
                            <h4 class="text-white text-xl font-bold mb-4">Streamline Business Process</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Our custom web application development firm simplifies complex operations.</p>
                        </div>
                        <div>
                            <span class="text-blue-500 font-black text-4xl opacity-20 block mb-4">02</span>
                            <h4 class="text-white text-xl font-bold mb-4">Gain a Competitive Edge</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Set yourself apart from the competition by offering advanced features.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>