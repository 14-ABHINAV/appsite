<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insights | Appspine Technologies</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style type="text/tailwindcss">
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .blog-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .blog-card:hover { transform: translateY(-10px); }
        .glass-nav { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .gradient-text { background: linear-gradient(90deg, #3b82f6, #2563eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        .floating-island-bg { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .dropdown-menu { visibility: hidden; opacity: 0; transform: translateY(20px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); background: #ffffff; border: 1px solid rgba(0,0,0,0.05); position: absolute; z-index: 1100; }
        .group { position: relative; } 
        .group.static { position: static; }
        .group::after { content: ""; position: absolute; bottom: -20px; left: 0; width: 100%; height: 20px; }
        .group:hover .dropdown-menu { visibility: visible; opacity: 1; transform: translateY(15px); }
        .mega-menu-container { width: 95vw; max-width: 1200px; left: 50% !important; transform: translateX(-50%) translateY(20px) !important; padding: 3rem; border-radius: 40px; }
        .group:hover .mega-menu-container { transform: translateX(-50%) translateY(15px) !important; }
        .about-dropdown, .insights-dropdown { width: 350px; left: 0; padding: 1.5rem; border-radius: 25px; }
        .menu-item:hover h4, .menu-item:hover span { color: #3b82f6; transition: 0.3s ease; }
    </style>
</head>
<body class="overflow-x-hidden">

    <?php include 'components/header.php'; ?>

    <main class="max-w-[1400px] mx-auto px-6 pt-44 pb-20">
        
        <div class="text-center mb-16 animate__animated animate__fadeInDown">
            <span class="text-blue-600 font-bold uppercase tracking-[3px] text-[10px]">Knowledge Hub</span>
            <h1 class="text-5xl lg:text-6xl font-black mt-4 mb-6">Latest <span class="gradient-text">Insights</span> & Tech</h1>
            <p class="text-slate-500 max-w-2xl mx-auto text-lg">Exploring the intersection of design, code, and enterprise scalability in 2026.</p>
        </div>

        <section class="mb-20 animate__animated animate__fadeIn">
            <div class="relative group overflow-hidden rounded-[40px] bg-white shadow-2xl flex flex-col lg:flex-row items-center border border-slate-100">
                <div class="lg:w-1/2 overflow-hidden h-[400px]">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Featured">
                </div>
                <div class="lg:w-1/2 p-12 lg:p-16">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="bg-blue-50 text-blue-600 px-4 py-1 rounded-full text-xs font-bold uppercase">Enterprise</span>
                        <span class="text-slate-400 text-xs font-medium">January 20, 2026</span>
                    </div>
                    <h2 class="text-3xl font-bold mb-4 group-hover:text-blue-600 transition-colors">The Future of SaaS Architecture in the Era of Edge Computing</h2>
                    <p class="text-slate-500 mb-8 leading-relaxed">Discover how we are building low-latency enterprise tools that scale globally without compromising on security.</p>
                    <a href="#" class="flex items-center gap-2 font-bold text-slate-900 group-hover:gap-4 transition-all uppercase text-[11px] tracking-widest">
                        Read Story <i class="fa-solid fa-arrow-right text-blue-600"></i>
                    </a>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            
            <div class="blog-card bg-white rounded-[35px] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover" alt="Blog 1">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <span class="text-blue-600 font-bold text-[10px] uppercase tracking-wider mb-3">Development</span>
                    <h3 class="text-xl font-bold mb-3">React Native vs Flutter: Who Wins in 2026?</h3>
                    <p class="text-slate-500 text-sm mb-6 flex-1">Deep dive into performance metrics and developer experience for cross-platform apps.</p>
                    <div class="flex justify-between items-center pt-6 border-t border-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100"></div>
                            <span class="text-xs font-bold">Appspine Team</span>
                        </div>
                        <a href="#" class="text-blue-600 hover:mr-[-5px] transition-all"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="blog-card bg-white rounded-[35px] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1586717791821-3f44a563dc4c?auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover" alt="Blog 2">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <span class="text-purple-600 font-bold text-[10px] uppercase tracking-wider mb-3">Design</span>
                    <h3 class="text-xl font-bold mb-3">Neumorphism is Back: Modern UI Trends</h3>
                    <p class="text-slate-500 text-sm mb-6 flex-1">How subtle shadows and "Floating Island" elements are defining this year's top apps.</p>
                    <div class="flex justify-between items-center pt-6 border-t border-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-purple-100"></div>
                            <span class="text-xs font-bold">Design Lead</span>
                        </div>
                        <a href="#" class="text-purple-600 hover:mr-[-5px] transition-all"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="blog-card bg-white rounded-[35px] overflow-hidden border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover" alt="Blog 3">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <span class="text-emerald-600 font-bold text-[10px] uppercase tracking-wider mb-3">Business</span>
                    <h3 class="text-xl font-bold mb-3">Scaling from MVP to Million Users</h3>
                    <p class="text-slate-500 text-sm mb-6 flex-1">Practical strategies for handling rapid growth without service interruptions.</p>
                    <div class="flex justify-between items-center pt-6 border-t border-slate-50">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100"></div>
                            <span class="text-xs font-bold">CEO Insight</span>
                        </div>
                        <a href="#" class="text-emerald-600 hover:mr-[-5px] transition-all"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

        </div>

        <section class="mt-32 p-16 rounded-[50px] bg-slate-900 text-center text-white relative overflow-hidden animate__animated animate__fadeIn">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                <i class="fa-solid fa-bolt absolute -top-10 -left-10 text-[200px]"></i>
            </div>
            <h2 class="text-3xl font-bold mb-4">Never miss an update.</h2>
            <p class="text-slate-400 mb-10 max-w-lg mx-auto">Get exclusive tech insights and engineering tips delivered straight to your inbox.</p>
            <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto relative z-10">
                <input type="email" placeholder="Enter your email" class="flex-1 bg-white/10 border border-white/20 px-6 py-4 rounded-full text-sm focus:outline-none focus:border-blue-500">
                <button class="bg-blue-600 hover:bg-blue-700 px-8 py-4 rounded-full font-bold text-sm transition-all shadow-xl shadow-blue-500/20">Subscribe</button>
            </form>
        </section>

    </main>

    <?php include 'components/footer.php'; ?>

</body>