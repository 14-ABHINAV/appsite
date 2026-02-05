<?php
session_start();
// In a real scenario, you'd use: $id = $_GET['id'];
// For now, we use the sample data below.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Detail | Appspine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
    </style>
</head>
<body class="bg-white text-slate-900">

    <?php include 'components/header.php'; ?>

    <main class="pt-32">
        <section class="px-6 mb-20">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end gap-8">
                    <div class="max-w-3xl">
                        <span class="text-blue-600 font-black text-[10px] uppercase tracking-[5px] mb-4 block">Case Study</span>
                        <h1 class="text-5xl md:text-8xl font-black tracking-tighter leading-tight">PayMaster App.</h1>
                        <p class="text-xl text-slate-500 mt-6 font-medium leading-relaxed">A seamless Fintech solution for global digital payments and wallet management.</p>
                    </div>
                    <div class="pb-4">
                         <div class="flex gap-3">
                            <span class="px-5 py-2 bg-slate-100 rounded-full text-[10px] font-bold uppercase">Mobile App</span>
                            <span class="px-5 py-2 bg-slate-100 rounded-full text-[10px] font-bold uppercase">2026</span>
                         </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="px-6 mb-20">
            <div class="max-w-7xl mx-auto">
                <div class="aspect-[16/9] w-full bg-slate-100 rounded-[3rem] overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1200" class="w-full h-full object-cover" alt="Project Banner">
                </div>
            </div>
        </section>

        <section class="px-6 pb-32">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16">
                <div class="lg:col-span-8">
                    <h2 class="text-3xl font-black mb-8 italic">The Vision.</h2>
                    <p class="text-lg text-slate-600 leading-loose mb-10">
                        We developed a robust mobile architecture that prioritizes security without sacrificing speed. The goal was to create a "zero-friction" environment where users could transfer funds globally in under three taps.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-16">
                        <div class="p-8 bg-slate-50 rounded-[2rem]">
                            <h4 class="font-bold text-blue-600 mb-4 tracking-widest uppercase text-[10px]">The Challenge</h4>
                            <p class="text-sm text-slate-500 leading-relaxed">Handling high-concurrency transactions during peak hours while maintaining sub-second latency.</p>
                        </div>
                        <div class="p-8 bg-slate-50 rounded-[2rem]">
                            <h4 class="font-bold text-blue-600 mb-4 tracking-widest uppercase text-[10px]">The Result</h4>
                            <p class="text-sm text-slate-500 leading-relaxed">A 40% increase in user retention and a 4.9-star rating on the App Store within the first month.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <div class="bg-slate-900 text-white p-10 rounded-[3rem] sticky top-32">
                        <h4 class="text-xs font-black uppercase tracking-[4px] text-blue-400 mb-8">Project Specs</h4>
                        
                        <div class="space-y-8">
                            <div>
                                <p class="text-[9px] font-bold uppercase text-slate-500 tracking-widest mb-1">Client</p>
                                <p class="font-bold">Nexus Global</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold uppercase text-slate-500 tracking-widest mb-1">Services</p>
                                <p class="font-bold">iOS, Android, Backend</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold uppercase text-slate-500 tracking-widest mb-1">Tech Stack</p>
                                <div class="flex flex-wrap gap-2 mt-2">
                                    <span class="text-[10px] bg-white/10 px-3 py-1 rounded-md">React Native</span>
                                    <span class="text-[10px] bg-white/10 px-3 py-1 rounded-md">AWS</span>
                                    <span class="text-[10px] bg-white/10 px-3 py-1 rounded-md">Node.js</span>
                                </div>
                            </div>
                        </div>

                        <a href="#" class="mt-12 w-full bg-blue-600 py-5 rounded-2xl flex items-center justify-center gap-3 font-black uppercase tracking-widest text-[10px] hover:bg-white hover:text-slate-900 transition-all">
                            View Live <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

</body>
</html>