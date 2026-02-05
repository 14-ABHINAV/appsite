<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Appspine | Engineering Scalable Digital Solutions</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;900&family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    <style type="text/tailwindcss">
        :root { --brand-blue: #007bff; --brand-dark: #0f172a; --text-slate: #64748b; }
        body { font-family: 'Montserrat', sans-serif; scroll-behavior: smooth; }

        .floating-island-bg { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .dropdown-menu {
            visibility: hidden; opacity: 0; transform: translateY(20px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff; border: 1px solid rgba(0,0,0,0.05);
            position: absolute; z-index: 1100;
        }
        .group { position: relative; }
        .group.static { position: static; }
        .group::after { content: ""; position: absolute; bottom: -20px; left: 0; width: 100%; height: 20px; }
        .group:hover .dropdown-menu { visibility: visible; opacity: 1; transform: translateY(15px); }
        .mega-menu-container { width: 95vw; max-width: 1200px; left: 50% !important; transform: translateX(-50%) translateY(20px) !important; padding: 3rem; border-radius: 40px; }
        .group:hover .mega-menu-container { transform: translateX(-50%) translateY(15px) !important; }
        .about-dropdown, .insights-dropdown { width: 350px; left: 0; padding: 1.5rem; border-radius: 25px; }
        .menu-item:hover h4, .menu-item:hover span { color: #3b82f6; transition: 0.3s ease; }

        @keyframes marquee-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .animate-marquee { display: flex; animation: marquee-scroll 25s linear infinite; width: max-content; }
        .logo-item { width: 14vw; min-width: 150px; flex-shrink: 0; }
        .marquee-wrapper { mask-image: linear-gradient(to right, transparent 0, black 10%, black 90%, transparent 100%); -webkit-mask-image: linear-gradient(to right, transparent 0, black 10%, black 90%, transparent 100%); }
        .marquee-wrapper:hover .animate-marquee { animation-play-state: paused; }

        @layer components {
            .footer-link { @apply text-slate-400 hover:text-blue-500 transition-all duration-300 text-[13px] leading-6 block; }
            .footer-head { @apply text-white font-bold text-sm mb-6 tracking-wide uppercase; }
            .social-icon { @apply w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all; }
            .address-card { @apply bg-[#0b0d11] border border-white/10 rounded-[2.5rem] p-8 transition-all hover:border-white/20 w-full max-w-[380px]; }
            .flag-circle { @apply w-12 h-12 rounded-full overflow-hidden flex-shrink-0 border-2 border-white/10 shadow-lg; }
            .watermark-text { font-family: 'Inter', sans-serif; -webkit-text-stroke: 1px rgba(255, 255, 255, 0.1); color: transparent; }
            .leader-img-wrapper { @apply relative overflow-hidden rounded-[1.5rem] bg-[#e2e8f0]; }
            .glass-card { @apply bg-white/90 backdrop-blur-[12px] border border-slate-200/50 transition-all duration-300; }
        }

        .leader-img-wrapper img { filter: grayscale(100%) contrast(1.1); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .leader-card:hover img { filter: grayscale(0%) contrast(1); transform: scale(1.03); }
        .glass-card:hover { border-color: var(--brand-blue); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08); }
        .watermark { position: absolute; bottom: -2rem; left: 50%; transform: translateX(-50%); font-size: 12vw; font-weight: 900; color: rgba(15, 23, 42, 0.03); pointer-events: none; z-index: 0; }
    </style>
</head>
<body class="bg-white text-slate-900">

    <?php include 'components/header.php'; ?>

<section class="relative pt-48 pb-20 px-6 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-blue-50 via-white to-transparent overflow-hidden">
        <div class="max-w-7xl mx-auto text-center">
            <nav class="mb-8 flex justify-center space-x-2 text-xs font-bold uppercase tracking-widest text-blue-600">
                <span>Home</span> <span class="text-slate-300">/</span> <span class="text-slate-900">About Us</span>
            </nav>
            <h1 class="text-5xl md:text-8xl font-black tracking-tight mb-6 leading-none">Delivering <span class="text-blue-600">Excellence</span> <br>Since Day One.</h1>
            <p class="text-slate-500 text-xl max-w-4xl mx-auto font-light leading-relaxed">Appspine Technologies is a solution company dedicated to building scalable digital products that help businesses grow, automate operations, and adapt to an evolving digital landscape.</p>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="w-full">
            <div class="text-center mb-12 px-4"> 
                <h2 class="text-4xl font-black text-slate-900 mb-4 tracking-tight">Trusted by <span class="text-blue-600">Leading Brands</span></h2>
                <p class="text-lg text-slate-500 max-w-2xl mx-auto font-medium">Powering the digital growth of our global partners through engineering excellence.</p>
            </div>
            <div class="marquee-wrapper w-full overflow-hidden relative py-4"> 
                <div class="animate-marquee items-center">
                    <?php 
                        $logos = ["/assets/Satrod.png", "/assets/Biztura.jpeg", "/assets/Abroadleap.jpeg", "/assets/Doclogbook.png", "/assets/Kraftspace.png", "/assets/Germanleaf.jpg", "/assets/THHP Society.png", "/assets/krishna.png", "/assets/truelabel.svg", "/assets/upptizer.png", "/assets/dealalead.png", "/assets/Ecovision.svg"];
                        foreach(array_merge($logos, $logos) as $url): 
                    ?>
                        <div class="logo-item flex items-center justify-center px-4">
                            <img src="<?php echo $url; ?>" alt="Partner Logo" class="h-14 md:h-20 w-auto object-contain grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
                        </div>
                        <div class="text-blue-100 text-3xl font-extralight opacity-30">/</div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 px-6 bg-slate-50">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-black mb-6">About the <span class="text-blue-600">Firm.</span></h2>
                <p class="text-slate-600 mb-6 leading-relaxed italic">"We do not just build software—we solve business problems using technology."</p>
                <p class="text-slate-500 mb-8 leading-relaxed">We specialize in mobile app development, web development, custom CRM and management software, AI-driven automation, and SaaS product development.</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="glass-card p-6 rounded-2xl border-l-4 border-l-blue-600">
                        <h4 class="font-bold text-slate-900">20+</h4>
                        <p class="text-xs text-slate-500 uppercase tracking-widest">Tech Experts</p>
                    </div>
                    <div class="glass-card p-6 rounded-2xl border-l-4 border-l-blue-600">
                        <h4 class="font-bold text-slate-900">300+</h4>
                        <p class="text-xs text-slate-500 uppercase tracking-widest">Apps Delivered</p>
                    </div>
                </div>
            </div>
            <div class="bg-slate-900 p-12 rounded-[3rem] shadow-2xl">
                <h3 class="text-white text-2xl font-bold mb-8">Why Choose Us</h3>
                <ul class="space-y-6">
                    <li class="flex gap-4 items-start"><i class="fa-solid fa-circle-check text-blue-500 mt-1"></i> <span class="text-slate-300 text-sm">Business-first technology approach</span></li>
                    <li class="flex gap-4 items-start"><i class="fa-solid fa-circle-check text-blue-500 mt-1"></i> <span class="text-slate-300 text-sm">Scalable and secure development practices</span></li>
                    <li class="flex gap-4 items-start"><i class="fa-solid fa-circle-check text-blue-500 mt-1"></i> <span class="text-slate-300 text-sm">Transparent communication & reliable delivery</span></li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-24 px-6">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-8">
            <div class="p-12 rounded-[2.5rem] bg-slate-900 text-white">
                <i class="fa-solid fa-eye text-blue-500 text-4xl mb-6 block"></i>
                <h3 class="text-3xl font-black mb-4 uppercase tracking-tight">Our Vision</h3>
                <p class="text-slate-400 leading-relaxed">To become a trusted global technology partner for businesses by delivering innovative, scalable, and automation-driven digital solutions.</p>
            </div>
            <div class="p-12 rounded-[2.5rem] border border-slate-200 bg-white">
                <i class="fa-solid fa-rocket text-blue-600 text-4xl mb-6 block"></i>
                <h3 class="text-3xl font-black mb-4 uppercase tracking-tight">Our Mission</h3>
                <ul class="text-slate-500 space-y-3 font-medium">
                    <li>• Simplify business operations through smart tech</li>
                    <li>• Build secure, scalable, and future-ready products</li>
                    <li>• Create long-term partnerships based on trust</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-32 relative overflow-hidden px-6">
        <div class="max-w-5xl mx-auto relative z-10">
            <h2 class="text-4xl md:text-6xl font-black tracking-tighter mb-20">The <span class="text-blue-600">Leadership.</span></h2>
            <div class="grid md:grid-cols-2 gap-20">
                <div class="leader-card">
                    <div class="leader-img-wrapper aspect-square mb-8"><img src="/assets/Prince.jpeg" alt="Prince Kumar" class="w-full h-full object-cover"></div>
                    <h4 class="text-2xl font-bold">Prince Kumar</h4>
                    <p class="text-blue-600 font-bold uppercase tracking-widest text-xs mt-2 mb-4">Founder & CEO</p>
                    <p class="text-slate-500 leading-relaxed border-l-2 border-blue-600 pl-6">Leads Appspine with a focus on business strategy and growth. Ensures solutions align with business needs.</p>
                </div>
                <div class="leader-card">
                    <div class="leader-img-wrapper aspect-square mb-8"><img src="/assets/Rishab.png" alt="Rishab Besoya" class="w-full h-full object-cover"></div>
                    <h4 class="text-2xl font-bold">Rishab Besoya</h4>
                    <p class="text-blue-600 font-bold uppercase tracking-widest text-xs mt-2 mb-4">Co-Founder & CTO</p>
                    <p class="text-slate-500 leading-relaxed border-l-2 border-blue-600 pl-6">Leads technology vision, system architecture, and engineering excellence across all Appspine solutions.</p>
                </div>
            </div>
        </div>
        <div class="watermark">APPSPINE</div>
    </section>

    <section class="py-24 px-6 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div class="max-w-2xl">
                    <h2 class="text-4xl md:text-5xl font-black tracking-tight mb-4">Values that drive <span class="text-blue-600">Innovation.</span></h2>
                    <p class="text-slate-500 text-lg font-light leading-relaxed">Our culture is built on a foundation of technical excellence, transparency, and radical ownership.</p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-12">
                <div class="group p-8 rounded-3xl hover:bg-slate-50 transition-all duration-300">
                    <div class="text-5xl font-black text-slate-100 group-hover:text-blue-100 transition-colors mb-4 italic">01</div>
                    <h4 class="text-xl font-bold mb-3 text-slate-900">Integrity First</h4>
                    <p class="text-slate-500 leading-relaxed text-sm">We believe in honest code and transparent communication. If a strategy doesn't serve your growth, we’ll pivot until it does.</p>
                </div>
                <div class="group p-8 rounded-3xl hover:bg-slate-50 transition-all duration-300">
                    <div class="text-5xl font-black text-slate-100 group-hover:text-blue-100 transition-colors mb-4 italic">02</div>
                    <h4 class="text-xl font-bold mb-3 text-slate-900">Agile Thinking</h4>
                    <p class="text-slate-500 leading-relaxed text-sm">The digital landscape evolves daily. Our engineering team is built to adapt, scale, and deploy at the speed of modern business.</p>
                </div>
                <div class="group p-8 rounded-3xl hover:bg-slate-50 transition-all duration-300">
                    <div class="text-5xl font-black text-slate-100 group-hover:text-blue-100 transition-colors mb-4 italic">03</div>
                    <h4 class="text-xl font-bold mb-3 text-slate-900">Customer Success</h4>
                    <p class="text-slate-500 leading-relaxed text-sm">We don't just deliver products; we build long-term partnerships. Your ROI is the ultimate metric for our engineering success.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 px-6 bg-slate-900 text-white rounded-[3.5rem] mx-4 md:mx-10 mb-12 shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-600/10 blur-[120px] rounded-full"></div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-black mb-4 tracking-tight">Our Development <span class="text-blue-600">Lifecycle.</span></h2>
                <p class="text-slate-400 font-light max-w-xl mx-auto">A proven framework designed to turn complex ideas into high-performance digital products.</p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-6">
                <?php 
                $steps = [
                    "1" => ["Discovery", "Defining project scope, user personas, and core business objectives.", "fa-magnifying-glass"],
                    "2" => ["Architecture", "Mapping the database, UI/UX flows, and selecting the optimal tech stack.", "fa-layer-group"],
                    "3" => ["Development", "Agile sprints with bi-weekly updates and transparent code progress.", "fa-code"],
                    "4" => ["Deployment", "Rigorous QA testing, cloud deployment, and continuous maintenance.", "fa-rocket"]
                ];
                foreach($steps as $num => $info): ?>
                <div class="group relative p-10 bg-slate-800/40 rounded-[2.5rem] border border-slate-700/50 hover:border-blue-600 transition-all duration-500 hover:bg-slate-800/80">
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600/10 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                            <i class="fa-solid <?php echo $info[2]; ?> text-xl"></i>
                        </div>
                        <span class="text-slate-700 font-black text-4xl group-hover:text-blue-600/20 transition-colors"><?php echo $num; ?></span>
                    </div>

                    <h5 class="text-xl font-bold mb-3 text-white group-hover:text-blue-500 transition-colors"><?php echo $info[0]; ?></h5>
                    <p class="text-slate-400 text-sm leading-relaxed group-hover:text-slate-300 transition-colors"><?php echo $info[1]; ?></p>
                    
                    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-1 bg-blue-600 group-hover:w-full transition-all duration-500 rounded-b-[2.5rem]"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-32 text-center px-6 relative overflow-hidden">
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-50 rounded-full opacity-50 blur-3xl"></div>
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-100/30 rounded-full opacity-50 blur-3xl"></div>

        <div class="max-w-4xl mx-auto relative z-10">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 border border-blue-100 mb-8 animate-bounce">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-600"></span>
                </span>
                <span class="text-xs font-bold text-blue-700 uppercase tracking-widest">Available for new projects</span>
            </div>

            <h2 class="text-5xl md:text-8xl font-black mb-8 tracking-tighter leading-tight text-slate-900">Ready to build the <span class="text-blue-600">Future?</span></h2>
            
            <p class="text-slate-500 text-xl md:text-2xl mb-12 font-light max-w-2xl mx-auto">Let’s turn your vision into a scalable reality. Join 300+ brands that trust Appspine.</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-16">
                <a href="#" class="group inline-flex items-center gap-3 bg-blue-600 text-white px-10 py-5 rounded-full font-bold text-lg hover:bg-blue-700 hover:shadow-2xl hover:shadow-blue-200 transition-all duration-300">
                    <span>Start Your Project</span>
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                </a>
                <a href="#" class="inline-block bg-white text-slate-900 border border-slate-200 px-10 py-5 rounded-full font-bold text-lg hover:bg-slate-50 transition-all duration-300">View Our Work</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border-t border-slate-100 pt-12 max-w-3xl mx-auto">
                <div class="text-center">
                    <p class="text-slate-900 font-bold">100%</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest">Secure Code</p>
                </div>
                <div class="text-center">
                    <p class="text-slate-900 font-bold">24/7</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest">Global Support</p>
                </div>
                <div class="text-center">
                    <p class="text-slate-900 font-bold">Rapid</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest">Deployment</p>
                </div>
                <div class="text-center">
                    <p class="text-slate-900 font-bold">Custom</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest">Solutions</p>
                </div>
            </div>
        </div>
    </section>
    <?php include 'components/footer.php'; ?>
</body>
</html>