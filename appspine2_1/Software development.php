<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Development | YourBrand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        .animate-float { animation: float 5s ease-in-out infinite; }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans">

    <?php include 'components/header.php'; ?>

    <section class="pt-24 pb-12 px-6 bg-slate-50">
        <div class="max-w-6xl mx-auto text-center">
            <span class="text-blue-600 text-[10px] font-black uppercase tracking-[4px] mb-4 inline-block">Service Excellence</span>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 mb-6">Custom Software <span class="text-blue-600">Engineering</span></h1>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed">We don't just write code; we build high-performance digital assets designed to scale with your business goals.</p>
        </div>
    </section>

    <section class="py-24 px-6">
        <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
            
            <div class="relative">
                <div class="w-full h-[450px] bg-blue-600 rounded-[40px] shadow-2xl overflow-hidden flex items-center justify-center animate-float">
                    <i class="fa-solid fa-laptop-code text-white text-[120px] opacity-20"></i>
                </div>
                <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-yellow-400 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
                
                <div class="absolute top-10 -left-8 bg-white p-6 rounded-2xl shadow-xl border border-slate-100 hidden md:block">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 text-green-600 p-2 rounded-lg"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Code Quality</p>
                            <p class="text-sm font-black text-slate-900">Standardized & Secure</p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-3xl font-bold mb-8">Why Choose Our Development Team?</h2>
                
                <div class="space-y-8">
                    <div class="flex gap-4">
                        <div class="w-12 h-12 shrink-0 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Full-Stack Solutions</h4>
                            <p class="text-slate-500 text-sm">From front-end interfaces to robust back-end architectures, we handle the entire lifecycle.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="w-12 h-12 shrink-0 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Enterprise Security</h4>
                            <p class="text-slate-500 text-sm">Security is baked into our code from day one, ensuring your data and users remain protected.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="w-12 h-12 shrink-0 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                            <i class="fa-solid fa-gauge-high"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Agile Methodology</h4>
                            <p class="text-slate-500 text-sm">We work in sprints, providing you with regular updates and the flexibility to pivot when needed.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12">
                    <a href="contact.php" class="bg-blue-600 text-white px-10 py-4 rounded-full font-bold hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 inline-block">
                        Start Your Project
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-900 text-white px-6">
        <div class="max-w-6xl mx-auto text-center mb-16">
            <h2 class="text-3xl font-bold mb-4">Our Technology Stack</h2>
            <p class="text-slate-400">We use the latest tools to ensure speed, security, and scalability.</p>
        </div>
        <div class="max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="p-8 bg-slate-800 rounded-3xl border border-slate-700 hover:border-blue-500 transition-all">
                <i class="fa-brands fa-react text-4xl text-blue-400 mb-4"></i>
                <p class="font-bold">React.js</p>
            </div>
            <div class="p-8 bg-slate-800 rounded-3xl border border-slate-700 hover:border-blue-500 transition-all">
                <i class="fa-brands fa-node-js text-4xl text-green-400 mb-4"></i>
                <p class="font-bold">Node.js</p>
            </div>
            <div class="p-8 bg-slate-800 rounded-3xl border border-slate-700 hover:border-blue-500 transition-all">
                <i class="fa-brands fa-python text-4xl text-yellow-400 mb-4"></i>
                <p class="font-bold">Python</p>
            </div>
            <div class="p-8 bg-slate-800 rounded-3xl border border-slate-700 hover:border-blue-500 transition-all">
                <i class="fa-brands fa-aws text-4xl text-orange-400 mb-4"></i>
                <p class="font-bold">Cloud Ops</p>
            </div>
        </div>
    </section>

    <section class="py-24 px-6 bg-white">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-16 text-center text-slate-900">Our Development Process</h2>
            <div class="grid md:grid-cols-3 gap-12">
                <div class="group">
                    <div class="text-[60px] font-black text-slate-100 group-hover:text-blue-50 transition-colors mb-[-40px]">01</div>
                    <div class="relative pl-4">
                        <h4 class="font-bold text-xl mb-4 text-slate-900">Strategy</h4>
                        <p class="text-slate-500 text-sm leading-relaxed">Defining the roadmap, user personas, and technical requirements for your project.</p>
                    </div>
                </div>
                <div class="group">
                    <div class="text-[60px] font-black text-slate-100 group-hover:text-blue-50 transition-colors mb-[-40px]">02</div>
                    <div class="relative pl-4">
                        <h4 class="font-bold text-xl mb-4 text-slate-900">Execution</h4>
                        <p class="text-slate-500 text-sm leading-relaxed">Clean code development following Agile sprints and continuous testing.</p>
                    </div>
                </div>
                <div class="group">
                    <div class="text-[60px] font-black text-slate-100 group-hover:text-blue-50 transition-colors mb-[-40px]">03</div>
                    <div class="relative pl-4">
                        <h4 class="font-bold text-xl mb-4 text-slate-900">Launch</h4>
                        <p class="text-slate-500 text-sm leading-relaxed">Seamless deployment and post-launch support to ensure everything runs perfectly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>

</body>
</html>