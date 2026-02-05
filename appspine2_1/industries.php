<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Industries | Digital Excellence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        .industry-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .industry-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 40px 80px -15px rgba(15, 23, 42, 0.08);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .scroll-reveal {
            animation: reveal linear forwards;
            animation-timeline: view();
            animation-range: entry 100px;
        }
        @keyframes reveal {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-white text-slate-900">

    <?php include 'components/header.php'; ?>

    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <span class="inline-block bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-[5px] px-4 py-2 rounded-full mb-8">Expertise & Domains</span>
            <h1 class="text-5xl lg:text-8xl font-extrabold text-slate-900 tracking-tight mb-8">
                Innovating across <br><span class="text-blue-600">every vertical.</span>
            </h1>
            <p class="text-slate-500 text-lg lg:text-xl max-w-3xl mx-auto leading-relaxed mb-12">
                We don't just write code; we master domains. From high-frequency fintech to HIPAA-compliant healthcare, we build the digital backbone of industry leaders.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <button class="bg-slate-900 text-white px-10 py-5 rounded-full font-bold hover:bg-blue-600 transition-all text-sm uppercase tracking-widest shadow-xl">Start a project</button>
                <button class="bg-white text-slate-900 border border-slate-200 px-10 py-5 rounded-full font-bold hover:bg-slate-50 transition-all text-sm uppercase tracking-widest">View Portfolio</button>
            </div>
        </div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-0">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-100 rounded-full blur-[120px] opacity-40"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-100 rounded-full blur-[120px] opacity-40"></div>
        </div>
    </section>

    <section class="py-12 border-y border-slate-100 bg-slate-50/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-3xl font-bold text-slate-900 mb-1">120+</div>
                    <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Projects Delivered</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-slate-900 mb-1">15+</div>
                    <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Global Industries</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-slate-900 mb-1">99.9%</div>
                    <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Uptime Guaranteed</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-slate-900 mb-1">$500M+</div>
                    <div class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Client Revenue Managed</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 lg:py-40">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-20">
                <h2 class="text-4xl font-bold tracking-tight mb-4">Core Specializations</h2>
                <div class="w-20 h-1.5 bg-blue-600 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="industry-card bg-white p-12 rounded-[50px] border border-slate-100 shadow-sm group">
                    <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-3xl mb-10 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                        <i class="fa-solid fa-staff-snake"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Healthcare</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-8">Building secure, HIPAA-compliant patient portals, EMR integrations, and AI diagnostic tools.</p>
                    <ul class="space-y-4 mb-10">
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-700 uppercase tracking-wide"><i class="fa-solid fa-circle-check text-blue-500"></i> Telemedicine</li>
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-700 uppercase tracking-wide"><i class="fa-solid fa-circle-check text-blue-500"></i> HL7/FHIR Integration</li>
                    </ul>
                    <a href="#" class="inline-flex items-center gap-2 text-blue-600 font-bold text-[10px] uppercase tracking-[2px] group/btn">
                        Learn More <i class="fa-solid fa-arrow-right transition-transform group-hover/btn:translate-x-2"></i>
                    </a>
                </div>

                <div class="industry-card bg-white p-12 rounded-[50px] border border-slate-100 shadow-sm group">
                    <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-3xl mb-10 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Fintech</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-8">Secure payment gateways, blockchain solutions, and automated financial reporting dashboards.</p>
                    <ul class="space-y-4 mb-10">
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-700 uppercase tracking-wide"><i class="fa-solid fa-circle-check text-blue-500"></i> Neobanking</li>
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-700 uppercase tracking-wide"><i class="fa-solid fa-circle-check text-blue-500"></i> Crypto Exchange</li>
                    </ul>
                    <a href="#" class="inline-flex items-center gap-2 text-blue-600 font-bold text-[10px] uppercase tracking-[2px] group/btn">
                        Learn More <i class="fa-solid fa-arrow-right transition-transform group-hover/btn:translate-x-2"></i>
                    </a>
                </div>

                <div class="industry-card bg-white p-12 rounded-[50px] border border-slate-100 shadow-sm group">
                    <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-3xl mb-10 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                        <i class="fa-solid fa-boxes-packing"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Supply Chain</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-8">Real-time GPS tracking, warehouse automation, and last-mile delivery optimization software.</p>
                    <ul class="space-y-4 mb-10">
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-700 uppercase tracking-wide"><i class="fa-solid fa-circle-check text-blue-500"></i> Fleet Monitoring</li>
                        <li class="flex items-center gap-3 text-xs font-bold text-slate-700 uppercase tracking-wide"><i class="fa-solid fa-circle-check text-blue-500"></i> Inventory AI</li>
                    </ul>
                    <a href="#" class="inline-flex items-center gap-2 text-blue-600 font-bold text-[10px] uppercase tracking-[2px] group/btn">
                        Learn More <i class="fa-solid fa-arrow-right transition-transform group-hover/btn:translate-x-2"></i>
                    </a>
                </div>

                </div>
        </div>
    </section>

    <section class="py-24 bg-slate-900 text-white rounded-[60px] mx-6 mb-24 overflow-hidden relative">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-20">
                <span class="text-blue-400 text-[10px] font-bold uppercase tracking-[4px]">Our Methodology</span>
                <h2 class="text-4xl lg:text-5xl font-bold mt-4">How we deliver value.</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
                <div class="relative">
                    <div class="text-6xl font-black text-white/5 absolute -top-10 left-0">01</div>
                    <h4 class="text-xl font-bold mb-4 text-blue-400">Discovery</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">We analyze your industry landscape and technical requirements to define the roadmap.</p>
                </div>
                <div class="relative">
                    <div class="text-6xl font-black text-white/5 absolute -top-10 left-0">02</div>
                    <h4 class="text-xl font-bold mb-4 text-blue-400">Architecture</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Designing scalable systems and data models that handle enterprise-level traffic.</p>
                </div>
                <div class="relative">
                    <div class="text-6xl font-black text-white/5 absolute -top-10 left-0">03</div>
                    <h4 class="text-xl font-bold mb-4 text-blue-400">Development</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Agile execution with bi-weekly sprints and continuous integration / deployment.</p>
                </div>
                <div class="relative">
                    <div class="text-6xl font-black text-white/5 absolute -top-10 left-0">04</div>
                    <h4 class="text-xl font-bold mb-4 text-blue-400">Optimization</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Post-launch monitoring and scaling as your user base grows across the globe.</p>
                </div>
            </div>
        </div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-600 rounded-full blur-[150px] opacity-20"></div>
    </section>

    <section class="py-24 max-w-4xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold tracking-tight">Common Questions</h2>
        </div>
        <div class="space-y-6">
            <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100">
                <h4 class="text-slate-900 font-bold mb-3">Do you handle compliance for specific industries?</h4>
                <p class="text-slate-500 text-sm leading-relaxed">Yes. We specialize in HIPAA (Healthcare), PCI-DSS (Fintech), and GDPR (Global) compliance frameworks to ensure your data is always protected.</p>
            </div>
            <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100">
                <h4 class="text-slate-900 font-bold mb-3">Can you integrate with existing legacy systems?</h4>
                <p class="text-slate-500 text-sm leading-relaxed">Absolutely. Our middleware solutions bridge the gap between your modern cloud infrastructure and older on-premise databases.</p>
            </div>
        </div>
    </section>

    <section class="py-24 text-center">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-8">Ready to lead your industry?</h2>
            <p class="text-slate-500 mb-12">Join 100+ brands building the future with our technical expertise.</p>
            <a href="contact.php" class="inline-block bg-blue-600 text-white px-12 py-6 rounded-full font-bold shadow-2xl shadow-blue-200 hover:scale-105 transition-all uppercase tracking-widest text-xs">Get a free consultation</a>
        </div>
    </section>
    
    <?php include 'components/footer.php'; ?>

    
</body>
</html>