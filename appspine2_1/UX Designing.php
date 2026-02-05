<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI/UX Design Services | YourBrand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cursor-glow {
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
        }
        .text-gradient {
            background: linear-gradient(to right, #3b82f6, #8b5cf6, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans">

    <?php include 'components/header.php'; ?>

    <header class="pt-32 pb-24 px-6 relative cursor-glow">
        <div class="max-w-6xl mx-auto text-center">
            <span class="text-[10px] font-black uppercase tracking-[5px] text-pink-500 mb-6 inline-block">Aesthetics meets Logic</span>
            <h1 class="text-6xl md:text-8xl font-black text-slate-900 mb-8 tracking-tighter">
                Designed for <br><span class="text-gradient underline decoration-slate-100">Humans.</span>
            </h1>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed mb-12 italic">
                "Design is not just what it looks like and feels like. Design is how it works." — We craft intuitive interfaces that reduce friction and delight users.
            </p>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="contact.php" class="bg-slate-900 text-white px-10 py-4 rounded-full font-bold hover:shadow-2xl hover:bg-blue-600 transition-all">Start Your Design Journey</a>
            </div>
        </div>
    </header>

    <section class="py-24 px-6 bg-slate-50">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-20 text-center">Our Design Thinking Process</h2>
            
            

            <div class="grid md:grid-cols-4 gap-4">
                <div class="bg-white p-8 rounded-[30px] shadow-sm hover:-translate-y-2 transition-transform">
                    <div class="text-blue-500 mb-6 text-2xl"><i class="fa-solid fa-ear-listen"></i></div>
                    <h4 class="font-bold text-lg mb-2 text-slate-900">1. Empathize</h4>
                    <p class="text-slate-500 text-xs leading-relaxed">Understanding user pain points through interviews and research.</p>
                </div>
                <div class="bg-white p-8 rounded-[30px] shadow-sm hover:-translate-y-2 transition-transform">
                    <div class="text-purple-500 mb-6 text-2xl"><i class="fa-solid fa-bezier-curve"></i></div>
                    <h4 class="font-bold text-lg mb-2 text-slate-900">2. Wireframe</h4>
                    <p class="text-slate-500 text-xs leading-relaxed">Mapping out the skeleton of the interface to focus on usability.</p>
                </div>
                <div class="bg-white p-8 rounded-[30px] shadow-sm hover:-translate-y-2 transition-transform">
                    <div class="text-pink-500 mb-6 text-2xl"><i class="fa-solid fa-palette"></i></div>
                    <h4 class="font-bold text-lg mb-2 text-slate-900">3. Visual UI</h4>
                    <p class="text-slate-500 text-xs leading-relaxed">Applying colors, typography, and imagery to create a brand identity.</p>
                </div>
                <div class="bg-white p-8 rounded-[30px] shadow-sm hover:-translate-y-2 transition-transform">
                    <div class="text-orange-500 mb-6 text-2xl"><i class="fa-solid fa-vial-circle-check"></i></div>
                    <h4 class="font-bold text-lg mb-2 text-slate-900">4. Prototype</h4>
                    <p class="text-slate-500 text-xs leading-relaxed">Interactive high-fidelity mockups for testing and validation.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 px-6 overflow-hidden">
        <div class="max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div class="relative">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="aspect-square bg-white border border-slate-100 rounded-3xl shadow-xl flex items-center justify-center text-5xl">
                            <img src="https://cdn.worldvectorlogo.com/logos/figma-1.svg" class="w-16 h-16" alt="Figma">
                        </div>
                        <div class="aspect-square bg-slate-900 rounded-3xl shadow-xl flex items-center justify-center text-5xl mt-12">
                             <img src="https://cdn.worldvectorlogo.com/logos/adobe-xd-2.svg" class="w-16 h-16" alt="Adobe XD">
                        </div>
                    </div>
                    <div class="absolute -z-10 top-0 left-0 w-full h-full bg-pink-100 rounded-full filter blur-[100px] opacity-40"></div>
                </div>

                <div>
                    <h2 class="text-4xl font-bold mb-8">What We Deliver</h2>
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div class="w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0 mt-1"><i class="fa-solid fa-check text-[10px]"></i></div>
                            <div>
                                <span class="font-bold block">User Experience (UX) Audit</span>
                                <span class="text-slate-500 text-sm">Identifying bottlenecks in your current user journey and fixing them.</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0 mt-1"><i class="fa-solid fa-check text-[10px]"></i></div>
                            <div>
                                <span class="font-bold block">Responsive Web Design</span>
                                <span class="text-slate-500 text-sm">Interfaces that adapt perfectly to mobile, tablet, and desktop.</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0 mt-1"><i class="fa-solid fa-check text-[10px]"></i></div>
                            <div>
                                <span class="font-bold block">Design Systems (Atomic Design)</span>
                                <span class="text-slate-500 text-sm">Reusable component libraries for faster, consistent future development.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-900 text-white px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-12">The ROI of Great Design</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-8 border border-slate-700 rounded-2xl text-left">
                    <p class="text-slate-500 uppercase text-[10px] font-bold mb-4">Poor Design</p>
                    <p class="text-lg text-slate-300">Confused users, high bounce rates, and high support costs.</p>
                </div>
                <div class="p-8 border border-blue-500 bg-blue-600/10 rounded-2xl text-left">
                    <p class="text-blue-400 uppercase text-[10px] font-bold mb-4">Our Design</p>
                    <p class="text-lg text-white">400% higher conversion rates, brand loyalty, and intuitive navigation.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 px-6">
        <div class="max-w-6xl mx-auto bg-gradient-to-r from-blue-600 to-purple-600 rounded-[50px] p-16 text-center text-white relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-4xl font-black mb-6">Ready to make a lasting impression?</h2>
                <p class="text-blue-100 mb-10 max-w-xl mx-auto opacity-80">Every click matters. Let's make sure your users enjoy every single one of them.</p>
                <a href="contact.php" class="bg-white text-slate-900 px-12 py-4 rounded-full font-black uppercase tracking-widest text-xs hover:scale-110 transition-transform inline-block">Request a Design Quote</a>
            </div>
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>

</body>
</html>