<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web App Development | YourBrand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Modern Web-themed gradient animation */
        @keyframes gradient-bg {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animate-gradient {
            background: linear-gradient(-45deg, #2563eb, #7c3aed, #db2777);
            background-size: 400% 400%;
            animation: gradient-bg 15s ease infinite;
        }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans">

    <?php include 'components/header.php'; ?>

    <header class="pt-28 pb-24 px-6 relative overflow-hidden">
        <div class="max-w-6xl mx-auto flex flex-col items-center text-center">
            <div class="bg-slate-100 text-slate-600 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest mb-6">
                Cloud-Native Solutions
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-slate-900 mb-8 leading-tight">
                Scalable Web <br><span class="text-blue-600 underline decoration-indigo-200 underline-offset-8">Ecosystems.</span>
            </h1>
            <p class="text-slate-500 text-lg max-w-3xl leading-relaxed mb-12">
                We build fast, secure, and SEO-ready web applications that function flawlessly across all modern browsers. From SaaS platforms to complex dashboards, we deliver performance at scale.
            </p>
            <div class="flex gap-4">
                <a href="#features" class="bg-blue-600 text-white px-10 py-4 rounded-full font-bold hover:shadow-2xl hover:shadow-blue-200 transition-all">Launch Your Web App</a>
            </div>
        </div>
        
        <div class="absolute -bottom-1/2 left-1/2 -translate-x-1/2 w-[1200px] h-[600px] bg-slate-50 border border-slate-200 rounded-t-[60px] -z-10 shadow-inner">
             <div class="flex gap-2 p-6 border-b border-slate-100">
                 <div class="w-3 h-3 bg-red-300 rounded-full"></div>
                 <div class="w-3 h-3 bg-yellow-300 rounded-full"></div>
                 <div class="w-3 h-3 bg-green-300 rounded-full"></div>
             </div>
        </div>
    </header>

    <section id="features" class="py-24 px-6 mt-20">
        <div class="max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-2 flex flex-col justify-center">
                    <h2 class="text-4xl font-bold mb-6 text-slate-900 leading-tight">Built for the <br>Modern Browser.</h2>
                    <p class="text-slate-500 mb-8">We focus on the three pillars of web excellence: Accessibility, Scalability, and Speed.</p>
                </div>
                
                <div class="p-8 bg-blue-600 text-white rounded-[40px] shadow-xl shadow-blue-100">
                    <i class="fa-solid fa-bolt-lightning text-3xl mb-6"></i>
                    <h4 class="font-bold text-xl mb-4">PWA Ready</h4>
                    <p class="text-blue-100 text-sm">Progressive Web Apps that look and feel like native applications, even when offline.</p>
                </div>

                <div class="p-8 bg-slate-900 text-white rounded-[40px]">
                    <i class="fa-solid fa-server text-3xl mb-6 text-blue-400"></i>
                    <h4 class="font-bold text-xl mb-4">SaaS Focus</h4>
                    <p class="text-slate-400 text-sm">Multi-tenant architectures designed to handle millions of users and subscriptions.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50 border-y border-slate-100 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row gap-16 items-center">
                <div class="flex-1">
                    <div class="space-y-6">
                        <div class="flex items-center gap-6 p-6 bg-white rounded-3xl shadow-sm border border-slate-100">
                            <div class="text-3xl text-indigo-500"><i class="fa-solid fa-shield-cat"></i></div>
                            <div>
                                <h5 class="font-bold">Zero-Trust Security</h5>
                                <p class="text-xs text-slate-500">End-to-end encryption and OAuth 2.0 protocols.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 p-6 bg-white rounded-3xl shadow-sm border border-slate-100">
                            <div class="text-3xl text-blue-500"><i class="fa-solid fa-cloud"></i></div>
                            <div>
                                <h5 class="font-bold">Elastic Cloud Infrastructure</h5>
                                <p class="text-xs text-slate-500">Auto-scaling servers that adapt to traffic spikes.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6 p-6 bg-white rounded-3xl shadow-sm border border-slate-100">
                            <div class="text-3xl text-green-500"><i class="fa-solid fa-code-merge"></i></div>
                            <div>
                                <h5 class="font-bold">API-First Design</h5>
                                <p class="text-xs text-slate-500">Headless architectures for maximum flexibility.</p>
                            </div>
                        </div>
                    </div>
                </div>

                

                <div class="flex-1">
                    <h3 class="text-3xl font-bold mb-6">Robust Full-Stack <br>Development</h3>
                    <p class="text-slate-500 mb-6 leading-relaxed">
                        Our web apps are built using the **MERN** or **LAMP** stack, depending on your needs. We prioritize "Time to First Byte" (TTFB) and ensure your application scores 90+ on Google Lighthouse.
                    </p>
                    <div class="flex gap-4">
                        <div class="flex items-center gap-2 font-bold text-sm bg-slate-200 px-4 py-2 rounded-full"><i class="fa-brands fa-angular"></i> Angular</div>
                        <div class="flex items-center gap-2 font-bold text-sm bg-slate-200 px-4 py-2 rounded-full"><i class="fa-brands fa-vuejs"></i> Vue.js</div>
                        <div class="flex items-center gap-2 font-bold text-sm bg-slate-200 px-4 py-2 rounded-full"><i class="fa-brands fa-laravel"></i> Laravel</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 px-6">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-16">The Web Development Pipeline</h2>
            <div class="grid md:grid-cols-3 gap-0 border border-slate-100 rounded-[30px] overflow-hidden">
                <div class="p-10 border-r border-slate-100 hover:bg-blue-50 transition-colors">
                    <span class="text-blue-600 font-black text-4xl opacity-20">01</span>
                    <h4 class="font-bold text-lg mt-4 mb-2">System Architecture</h4>
                    <p class="text-slate-500 text-sm italic">Database schemas & API modeling.</p>
                </div>
                <div class="p-10 border-r border-slate-100 hover:bg-blue-50 transition-colors">
                    <span class="text-blue-600 font-black text-4xl opacity-20">02</span>
                    <h4 class="font-bold text-lg mt-4 mb-2">Frontend Engineering</h4>
                    <p class="text-slate-500 text-sm italic">Responsive UI & State Management.</p>
                </div>
                <div class="p-10 hover:bg-blue-50 transition-colors">
                    <span class="text-blue-600 font-black text-4xl opacity-20">03</span>
                    <h4 class="font-bold text-lg mt-4 mb-2">QA & Optimization</h4>
                    <p class="text-slate-500 text-sm italic">Cross-browser testing & SSL setup.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6">
        <div class="max-w-6xl mx-auto animate-gradient rounded-[50px] p-16 text-center text-white">
            <h2 class="text-4xl font-black mb-6 leading-tight">Let's Build the Next <br>Big SaaS Idea.</h2>
            <p class="text-blue-100 mb-10 max-w-xl mx-auto italic text-lg opacity-80">Ready to scale beyond the desktop?</p>
            <a href="contact.php" class="bg-white text-blue-600 px-12 py-4 rounded-full font-black uppercase tracking-widest text-xs hover:scale-105 transition-transform">Get Started Today</a>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>

</body>
</html>