<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appspine Technologies | Premium Digital Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style type="text/tailwindcss">
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .floating-island-bg { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .dropdown-menu { visibility: hidden; opacity: 0; transform: translateY(20px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); background: #ffffff; border: 1px solid rgba(0,0,0,0.05); position: absolute; z-index: 1100; }
        .group { position: relative; } .group.static { position: static; }
        .group::after { content: ""; position: absolute; bottom: -20px; left: 0; width: 100%; height: 20px; }
        .group:hover .dropdown-menu { visibility: visible; opacity: 1; transform: translateY(15px); }
        .mega-menu-container { width: 95vw; max-width: 1200px; left: 50% !important; transform: translateX(-50%) translateY(20px) !important; padding: 3rem; border-radius: 40px; }
        .group:hover .mega-menu-container { transform: translateX(-50%) translateY(15px) !important; }
        .about-dropdown, .insights-dropdown { width: 350px; left: 0; padding: 1.5rem; border-radius: 25px; }
        .menu-item:hover h4, .menu-item:hover span { color: #3b82f6; transition: 0.3s ease; }
    </style>
</head>
<body>
<header id="header" class="fixed top-6 left-1/2 -translate-x-1/2 w-[95%] max-w-[1400px] px-8 py-3 z-[1000] floating-island-bg shadow-xl shadow-slate-200/50 rounded-full flex items-center border border-slate-200">
    <div class="flex justify-between items-center w-full relative">
        <a href="index.php" class="flex items-center gap-2 no-underline"><img src="../assets/appspine.png" alt="Logo" class="h-10 w-auto"><span class="text-slate-900 text-2xl font-bold tracking-tight"></span></a>
        <nav class="hidden lg:block">
            <ul class="flex items-center gap-7 list-none m-0 p-0">
                <li class="group py-2"><a href="about.php" class="text-slate-600 hover:text-blue-600 transition-all text-[12px] font-semibold uppercase tracking-wider flex items-center gap-1 cursor-pointer">About Us <i class="fa-solid fa-chevron-down text-[9px] transition-transform group-hover:rotate-180"></i></a>
                    <div class="dropdown-menu about-dropdown shadow-2xl"><div class="space-y-6"><a href="about.php" class="menu-item flex items-start gap-4 cursor-pointer no-underline group/item"><div class="text-blue-500 text-lg transition-transform group-hover/item:scale-110"><i class="fa-solid fa-circle-info"></i></div><div><h4 class="text-slate-900 text-[14px] font-bold mb-1 transition-colors group-hover/item:text-blue-600">About Us</h4><p class="text-slate-500 text-[11px]">Our mission, vision, and values.</p></div></a><div class="menu-item flex items-start gap-4 cursor-pointer"><div class="text-blue-500 text-lg"><i class="fa-solid fa-circle-question"></i></div><div><h4 class="text-slate-900 text-[14px] font-bold mb-1">FAQs</h4><p class="text-slate-500 text-[11px]">Get quick answers with clarity.</p></div></div></div></div>
                </li>
                <li class="group static py-2">
    <a href="industries.php" class="text-slate-600 hover:text-blue-600 transition-all text-[12px] font-semibold uppercase tracking-wider flex items-center gap-1 cursor-pointer">
        Industries <i class="fa-solid fa-chevron-down text-[9px] transition-transform group-hover:rotate-180"></i>
    </a>
    
    <div class="dropdown-menu mega-menu-container shadow-2xl p-10">
        <p class="text-[10px] uppercase tracking-[3px] text-slate-400 mb-8 font-bold">Industries</p>
        <div class="grid grid-cols-3 gap-y-6 gap-x-12 mb-12">
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-graduation-cap text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Education</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-mobile text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Fitness</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-heart-pulse text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Healthcare</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-truck-fast text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Logistics</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-comments text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Dating App Development</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-users text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Social Networking</span>
            </div>
            
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-person-running text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Sports Betting</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-cart-shopping text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Ecommerce</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-house-chimney text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Real Estate</span>
            </div>
        </div>

        <p class="text-[10px] uppercase tracking-[3px] text-slate-400 mb-8 font-bold">On Demand Apps</p>
        <div class="grid grid-cols-3 gap-y-6 gap-x-12">
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-burger text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Food Delivery</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-bag-shopping text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Grocery Delivery</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-truck-ramp-box text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Pickup & Delivery</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-taxi text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Taxi Booking</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-broom text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Home Services</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-sparkles text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Beauty & Salon Booking</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-shirt text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Laundry Service</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-utensils text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Restaurant Management</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-car-side text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Carpooling Apps</span>
            </div>
            <div class="menu-item flex items-center gap-3 cursor-pointer">
                <i class="fa-solid fa-shop text-blue-500 w-5"></i> 
                <span class="text-slate-700 text-sm font-medium">Marketplace Solutions</span>
            </div>
        </div>
    </div>
</li>
<li class="group static py-2">
    <a href="services.php" class="text-slate-600 hover:text-blue-600 transition-all text-[12px] font-semibold uppercase tracking-wider flex items-center gap-1 cursor-pointer">
        Services <i class="fa-solid fa-chevron-down text-[9px] transition-transform group-hover:rotate-180"></i>
    </a>
    
    <div class="dropdown-menu mega-menu-container shadow-2xl flex flex-col lg:flex-row gap-12">
        <div class="flex-1">
            <p class="text-[10px] uppercase tracking-[3px] text-slate-400 mb-10 font-bold">Services we provide</p>
            
            <div class="grid grid-cols-2 gap-y-6 gap-x-10">
                
                <a href="Software development.php" class="menu-item flex items-start gap-4 p-3 rounded-xl transition-colors hover:bg-slate-50">
                    <div class="text-blue-500 text-2xl"><i class="fa-solid fa-laptop-code"></i></div>
                    <div>
                        <h4 class="text-slate-900 text-[15px] font-bold mb-1">Software Development</h4>
                        <p class="text-slate-500 text-[11px]">Bespoke solutions for complex needs.</p>
                    </div>
                </a>

                <a href="Mobile App Development.php" class="menu-item flex items-start gap-4 p-3 rounded-xl transition-colors hover:bg-slate-50">
                    <div class="text-blue-500 text-2xl"><i class="fa-solid fa-mobile-screen-button"></i></div>
                    <div>
                        <h4 class="text-slate-900 text-[15px] font-bold mb-1">Mobile App Development</h4>
                        <p class="text-slate-500 text-[11px]">iOS and Android native experiences.</p>
                    </div>
                </a>

                <a href="Web App Development.php" class="menu-item flex items-start gap-4 p-3 rounded-xl transition-colors hover:bg-slate-50">
                    <div class="text-blue-500 text-2xl"><i class="fa-solid fa-globe"></i></div>
                    <div>
                        <h4 class="text-slate-900 text-[15px] font-bold mb-1">Web App Development</h4>
                        <p class="text-slate-500 text-[11px]">Scalable and responsive web systems.</p>
                    </div>
                </a>

                <a href="Enterprise Software.php" class="menu-item flex items-start gap-4 p-3 rounded-xl transition-colors hover:bg-slate-50">
                    <div class="text-blue-500 text-2xl"><i class="fa-solid fa-building-shield"></i></div>
                    <div>
                        <h4 class="text-slate-900 text-[15px] font-bold mb-1">Enterprise Software</h4>
                        <p class="text-slate-500 text-[11px]">Robust tools for large organizations.</p>
                    </div>
                </a>

                <a href="MVP Development.php" class="menu-item flex items-start gap-4 p-3 rounded-xl transition-colors hover:bg-slate-50">
                    <div class="text-blue-500 text-2xl"><i class="fa-solid fa-rocket"></i></div>
                    <div>
                        <h4 class="text-slate-900 text-[15px] font-bold mb-1">MVP Development</h4>
                        <p class="text-slate-500 text-[11px]">Validate your idea with speed.</p>
                    </div>
                </a>

                <a href="UX Designing.php" class="menu-item flex items-start gap-4 p-3 rounded-xl transition-colors hover:bg-slate-50">
                    <div class="text-blue-500 text-2xl"><i class="fa-solid fa-pen-nib"></i></div>
                    <div>
                        <h4 class="text-slate-900 text-[15px] font-bold mb-1">UI/UX Designing</h4>
                        <p class="text-slate-500 text-[11px]">Intuitive and modern design flows.</p>
                    </div>
                </a>

            </div>
        </div>

        <div class="w-full lg:w-[350px] border-l border-slate-100 pl-12">
            <p class="text-[10px] uppercase tracking-[3px] text-slate-400 mb-10 font-bold">Featured Resource</p>
            <div class="bg-blue-50 p-6 rounded-[30px] text-center border border-blue-100">
                <h4 class="text-slate-900 text-[14px] font-bold mb-4">App Monetization Strategies 2026</h4>
                <a href="download-resource.php" class="bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold px-8 py-3 rounded-full inline-block transition-all shadow-lg shadow-blue-200">Download Now</a>
            </div>
        </div>
    </div>
</li>

                <li class="py-2">
                    <a href="Portfolio.php" class="text-slate-600 hover:text-blue-600 transition-all text-[12px] font-semibold uppercase tracking-wider flex items-center gap-1 cursor-pointer">
                        Portfolio
                    </a>
                </li>

                <li class="group py-2"><a href="#" class="text-slate-600 hover:text-blue-600 transition-all text-[12px] font-semibold uppercase tracking-wider flex items-center gap-1 cursor-pointer">Insights <i class="fa-solid fa-chevron-down text-[9px] transition-transform group-hover:rotate-180"></i></a>
                    <div class="dropdown-menu insights-dropdown shadow-2xl"><div class="space-y-5"><div class="menu-item flex items-start gap-4 cursor-pointer"><div class="text-blue-500 text-lg mt-1"><i class="fa-solid fa-file-lines"></i></div><div><h4 class="text-slate-900 text-[14px] font-bold">Blogs</h4><p class="text-slate-500 text-[11px]">Trends, tips, and industry insights.</p></div></div><div class="menu-item flex items-start gap-4 cursor-pointer"><div class="text-blue-500 text-lg mt-1"><i class="fa-solid fa-bullhorn"></i></div><div><h4 class="text-slate-900 text-[14px] font-bold">Press Releases</h4><p class="text-slate-500 text-[11px]">Latest Market Updates</p></div></div></div></div>
                </li>
            </ul>
        </nav>
        <a href="#contact" class="bg-[#007bff] hover:bg-blue-600 text-white px-7 py-2.5 rounded-full text-[11px] font-bold uppercase tracking-wide transition-all flex items-center gap-2 shadow-lg shadow-blue-200">Let's Connect <i class="fa-solid fa-chevron-right text-[9px]"></i></a>
    </div>
</header>
</body>
</html>