<style>
    @keyframes marquee-scroll { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    .animate-marquee { display: flex; animation: marquee-scroll 25s linear infinite; width: max-content; }
    .logo-item { width: 14vw; min-width: 150px; flex-shrink: 0; }
    .marquee-container { mask-image: linear-gradient(to right, transparent 0, black 10%, black 90%, transparent 100%); -webkit-mask-image: linear-gradient(to right, transparent 0, black 10%, black 90%, transparent 100%); }
    .marquee-container:hover .animate-marquee { animation-play-state: paused; }
    .partner-section { padding-top: 3rem; padding-bottom: 2rem; margin-bottom: -2rem; }
</style>

<section class="partner-section bg-white">
    <div class="w-full mx-auto">
        <div class="text-center mb-8 px-4"><h2 class="text-4xl font-bold text-[#1a202c] mb-4 tracking-tight">Trusted by Leading Brands & Startups</h2><p class="text-lg text-gray-600 max-w-3xl mx-auto">Powering the digital growth of our global partners.</p></div>
        <div class="marquee-container w-full overflow-hidden relative py-4">
            <div class="animate-marquee items-center">
                <?php 
                $logos = ["/assets/Satrod.png", "/assets/Biztura.jpeg", "/assets/Abroadleap.jpeg", "/assets/Doclogbook.png", "/assets/Kraftspace.png", "/assets/Germanleaf.jpg", "/assets/THHP Society.png", "/assets/krishna.png", "/assets/truelabel.svg", "/assets/upptizer.png", "/assets/dealalead.png", "/assets/Ecovision.svg"];
                foreach(array_merge($logos, $logos) as $url): ?>
                    <div class="logo-item flex items-center justify-center px-4"><img src="<?= $url; ?>" alt="Partner Logo" class="h-14 md:h-20 w-auto object-contain grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300"></div>
                    <div class="text-blue-100 text-3xl font-extralight opacity-30 select-none">/</div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>