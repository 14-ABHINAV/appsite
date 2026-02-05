<style type="text/tailwindcss">
    @layer components {
        .footer-link { @apply text-slate-400 hover:text-blue-500 transition-all duration-300 text-[13px] leading-6 block; }
        .footer-head { @apply text-white font-bold text-sm mb-6 tracking-wide uppercase; }
        .social-icon { @apply w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all; }
        .address-card { @apply bg-[#0b0d11] border border-white/10 rounded-[2.5rem] p-8 transition-all hover:border-white/20 w-full max-w-[380px]; }
        .flag-circle { @apply w-12 h-12 rounded-full overflow-hidden flex-shrink-0 border-2 border-white/10 shadow-lg; }
        .watermark-text { font-family: 'Inter', sans-serif; -webkit-text-stroke: 1px rgba(255, 255, 255, 0.1); color: transparent; }
    }
</style>

<footer class="bg-black text-white pt-24 pb-12 relative overflow-hidden border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row justify-between items-start gap-12 mb-20 border-b border-white/10 pb-16">
            <div class="lg:max-w-2xl">
                <h2 class="text-blue-500 text-sm font-bold uppercase tracking-[0.3em] mb-4">Ready to build?</h2>
                <a href="mailto:info@appspine.com" class="group text-4xl md:text-6xl font-bold hover:text-blue-400 transition-colors flex items-center gap-4 break-all tracking-tighter">
                    info@appspine.com <span class="text-2xl opacity-0 -translate-x-5 translate-y-5 group-hover:opacity-100 group-hover:translate-x-0 group-hover:translate-y-0 transition-all duration-500 hidden md:inline-block">↗</span>
                </a>
            </div>
            <div class="flex flex-col gap-4">
                <p class="text-slate-400 text-sm uppercase tracking-widest">For sales enquiries:</p>
                <div class="flex items-center gap-3 bg-white/5 px-6 py-3 rounded-full border border-white/10 backdrop-blur-md">
                    <span class="relative flex h-2 w-2"><span class="animate-ping absolute h-full w-full rounded-full bg-green-400 opacity-75"></span><span class="relative rounded-full h-2 w-2 bg-green-500"></span></span>
                    <a href="tel:+919899901083" class="text-lg font-medium">+91 98999 01083</a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-10 mb-20">
            <div><h4 class="footer-head">SITEMAP</h4><ul class="space-y-3"><li><a href="about.php" class="footer-link">About Us</a></li><li><a href="#process" class="footer-link">Our Process</a></li><li><a href="Portfolio.php" class="footer-link">Portfolio</a></li><li><a href="#careers" class="footer-link">Career</a></li><li><a href="#contact" class="footer-link">Contact Us</a></li></ul></div>
            <div><h4 class="footer-head">Services</h4><ul class="space-y-3"><li><a href="#" class="footer-link">Mobile App Development</a></li><li><a href="#" class="footer-link">Web Development</a></li><li><a href="#" class="footer-link">UI/UX Design</a></li><li><a href="#" class="footer-link">Software Development</a></li><li><a href="#" class="footer-link">MVP Development</a></li></ul></div>
            <div><h4 class="footer-head">Expertise</h4><ul class="space-y-3"><li><a href="#" class="footer-link">Healthcare Apps</a></li><li><a href="#" class="footer-link">Fintech Solutions</a></li><li><a href="#" class="footer-link">Ecommerce Development</a></li><li><a href="#" class="footer-link">Logistics Apps</a></li><li><a href="#" class="footer-link">Social Networking</a></li></ul></div>
            <div><h4 class="footer-head">Insights</h4><ul class="space-y-3"><li><a href="blog.php" class="footer-link">Blogs</a></li><li><a href="#" class="footer-link">e-Books</a></li><li><a href="#" class="footer-link">Video Library</a></li><li><a href="#" class="footer-link">Guides</a></li><li><a href="#" class="footer-link">Press Releases</a></li></ul></div>
            <div class="col-span-2 lg:col-span-1"><h4 class="footer-head">Headquarters</h4><div class="address-card mb-8"><div class="flex items-center gap-4 mb-6"><div class="flag-circle"><img src="https://upload.wikimedia.org/wikipedia/en/thumb/4/41/Flag_of_India.svg/1200px-Flag_of_India.svg.png" class="w-full h-full object-cover"></div><h3 class="text-white text-3xl font-bold tracking-tight">India</h3></div><div class="space-y-1"><p class="text-white text-[16px] font-bold leading-tight">Appspine Technologies</p><p class="text-white text-[16px] font-bold leading-tight mb-4">Private Limited</p><p class="text-slate-400 text-[14px] leading-relaxed">D9, Sector 3, Noida - 201301,<br>Delhi-NCR, India</p></div></div>
                <div class="flex gap-4"><a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in text-sm"></i></a><a href="#" class="social-icon"><i class="fa-brands fa-instagram text-sm"></i></a><a href="#" class="social-icon"><i class="fa-brands fa-x-twitter text-sm"></i></a><a href="#" class="social-icon"><i class="fa-brands fa-facebook-f text-sm"></i></a></div>
            </div>
        </div>

        <div class="border-t border-white/5 pt-10 flex flex-col md:flex-row justify-between items-center gap-6 text-slate-500 text-xs text-center">
            <div class="flex flex-col md:flex-row items-center gap-4"><img src="../assets/logo.png" class="h-6 opacity-50 grayscale"><p>&copy; 2026 <span class="text-slate-300 font-medium">Appspine Technologies Pvt Ltd.</span></p></div>
            <div class="flex gap-8"><a href="#" class="hover:text-blue-400 transition-colors">Privacy Policy</a><a href="#" class="hover:text-blue-400 transition-colors">Terms & Conditions</a><a href="#" class="hover:text-blue-400 transition-colors">Terms of Service</a></div>
        </div>
    </div>
    <div class="absolute -bottom-8 md:-bottom-12 left-1/2 -translate-x-1/2 font-black text-[15vw] leading-none select-none pointer-events-none watermark-text uppercase tracking-tighter">APPSPINE</div>
</footer>