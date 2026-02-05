<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVP Development | YourBrand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes rocket-pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        .animate-pulse-slow { animation: rocket-pulse 3s ease-in-out infinite; }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans">

    <?php include 'components/header.php'; ?>

    <header class="pt-32 pb-24 px-6 bg-gradient-to-br from-indigo-50 via-white to-blue-50 relative overflow-hidden">
        <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-block bg-indigo-600 text-white text-[10px] font-bold uppercase tracking-[3px] px-3 py-1 rounded-full mb-6">
                    Launch in 6-8 Weeks
                </div>
                <h1 class="text-5xl md:text-7xl font-black text-slate-900 mb-6 leading-[1.1]">
                    From Idea to <br><span class="text-indigo-600 italic">Market Reality.</span>
                </h1>
                <p class="text-slate-500 text-lg mb-8 leading-relaxed">
                    We help founders and innovators validate their core concepts by building high-quality, scalable MVPs focused on the features that matter most to your users.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="contact.php" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black hover:bg-slate-900 transition-all shadow-xl shadow-indigo-100 uppercase text-xs tracking-widest">Start My Sprint</a>
                    <a href="#lean" class="bg-white text-slate-600 border border-slate-200 px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition-all text-xs uppercase tracking-widest">Learn Lean Method</a>
                </div>
            </div>

            <div class="relative flex justify-center">
                <div class="w-72 h-72 bg-indigo-600 rounded-[60px] flex items-center justify-center shadow-2xl animate-pulse-slow relative z-10">
                    <i class="fa-solid fa-rocket text-white text-[120px]"></i>
                </div>
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            </div>
        </div>
    </header>

    <section id="lean" class="py-24 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4">The Lean Startup Framework</h2>
                <p class="text-slate-500 max-w-xl mx-auto text-sm">We cut the noise and focus on the "Must-Have" features to ensure you don't waste time or capital.</p>
            </div>
            
            

            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-10 border border-slate-100 rounded-[40px] hover:shadow-2xl hover:shadow-indigo-50 transition-all">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-hammer"></i>
                    </div>
                    <h4 class="font-bold text-xl mb-4">1. Build</h4>
                    <p class="text-slate-500 text-sm leading-relaxed">Rapid prototyping and development of the core value proposition using modern frameworks.</p>
                </div>

                <div class="p-10 border border-slate-100 rounded-[40px] hover:shadow-2xl hover:shadow-indigo-50 transition-all">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h4 class="font-bold text-xl mb-4">2. Measure</h4>
                    <p class="text-slate-500 text-sm leading-relaxed">Integration of analytics to track user behavior, retention, and conversion from day one.</p>
                </div>

                <div class="p-10 border border-slate-100 rounded-[40px] hover:shadow-2xl hover:shadow-indigo-50 transition-all">
                    <div class="w-14 h-14 bg-yellow-50 text-yellow-600 rounded-2xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <h4 class="font-bold text-xl mb-4">3. Learn</h4>
                    <p class="text-slate-500 text-sm leading-relaxed">Gathering qualitative feedback to decide whether to pivot or persevere with the strategy.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-900 text-white px-6">
        <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold mb-8 leading-tight">Scale-Ready from <br><span class="text-indigo-400 italic">Day Zero.</span></h2>
                <div class="space-y-6">
                    <div class="flex gap-6">
                        <i class="fa-solid fa-check-circle text-indigo-500 text-2xl mt-1"></i>
                        <div>
                            <h5 class="font-bold text-lg">Scalable Codebase</h5>
                            <p class="text-slate-400 text-sm">We don't "hack" things together. Your MVP is built on an architecture that grows with you.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <i class="fa-solid fa-check-circle text-indigo-500 text-2xl mt-1"></i>
                        <div>
                            <h5 class="font-bold text-lg">Investor-Ready Pitch Deck Support</h5>
                            <p class="text-slate-400 text-sm">We provide the technical documentation you need to show investors you're ready for Series A.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <i class="fa-solid fa-check-circle text-indigo-500 text-2xl mt-1"></i>
                        <div>
                            <h5 class="font-bold text-lg">Rapid Deployment</h5>
                            <p class="text-slate-400 text-sm">Continuous delivery means you can see progress in real-time, every single week.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-indigo-600 p-12 rounded-[50px] text-center">
                <p class="text-indigo-200 uppercase tracking-widest text-xs font-bold mb-4">Our Track Record</p>
                <h4 class="text-5xl font-black mb-8">45+</h4>
                <p class="text-xl font-bold mb-8 italic">Successful Startups Launched Since 2020</p>
                <div class="h-1 bg-indigo-400/30 w-full mb-8"></div>
                <p class="text-sm text-indigo-100">"They turned our napkin sketch into a $2M seed-funded platform in 10 weeks."</p>
            </div>
        </div>
    </section>

    <section class="py-24 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-4xl font-black mb-6">Stop Guessing. <br>Start Building.</h2>
            <p class="text-slate-500 mb-10">Don't spend months on features nobody wants. Build the core, test the market, and win.</p>
            <a href="contact.php" class="bg-slate-900 text-white px-12 py-5 rounded-full font-black uppercase tracking-widest text-xs hover:bg-indigo-600 transition-all inline-block shadow-2xl">Book Your Strategy Session</a>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>

</body>
</html>