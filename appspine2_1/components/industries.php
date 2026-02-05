<section id="industries" class="relative py-32 bg-[#f8fafd] transition-colors duration-1000 overflow-hidden">
    <div id="industryBg" class="absolute inset-0 opacity-30 blur-[120px] pointer-events-none transition-all duration-1000"></div>

    <div class="max-w-[1400px] mx-auto px-8 md:px-16 lg:px-24 relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-end gap-8 mb-16">
            <div class="max-w-2xl">
                <span class="text-[12px] font-bold text-blue-600 uppercase tracking-[0.3em] mb-4 block">Domain Expertise</span>
                <h2 class="font-heading text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    Industries We <span class="text-blue-600">Transform</span>
                </h2>
            </div>
            <button id="viewAllBtn" class="group flex items-center gap-4 px-8 py-3 rounded-full border border-slate-200 bg-white/50 backdrop-blur-md hover:border-blue-600 transition-all text-sm font-bold tracking-widest uppercase text-slate-600 hover:text-blue-600">
                <span>View All Industries</span>
                <span class="transition-transform group-hover:translate-x-2">➜</span>
            </button>
        </div>

        <div id="industryTrack" class="flex gap-8 overflow-x-auto pb-8 scroll-smooth no-scrollbar snap-x snap-mandatory">
            <?php
            $industries = [
                ['icon' => '🚀', 'title' => 'Startups & MVP', 'color' => '#0a5ed7', 'desc' => 'Launch faster with scalable foundations. We build investment-ready MVPs.', 'tags' => ['Investor Demos', 'Prototyping']],
                ['icon' => '🛍️', 'title' => 'E-Commerce', 'color' => '#ff6b6b', 'desc' => 'High-conversion storefronts and headless commerce engines.', 'tags' => ['Payment', 'Inventory AI']],
                ['icon' => '🏙️', 'title' => 'Real Estate', 'color' => '#cca43b', 'desc' => 'Digital property ecosystems and VR tour platforms.', 'tags' => ['VR Tours', 'Agent CRM']],
                ['icon' => '❤️', 'title' => 'Healthcare', 'color' => '#00d2d3', 'desc' => 'Secure, HIPAA compliant patient portals and telemedicine apps.', 'tags' => ['Telemedicine', 'Data Security']],
                ['icon' => '🎓', 'title' => 'EdTech', 'color' => '#10ac84', 'desc' => 'Interactive LMS platforms and gamified learning experiences.', 'tags' => ['LMS', 'Gamification']],
                ['icon' => '🛎️', 'title' => 'Hospitality', 'color' => '#ff9f43', 'desc' => 'Guest-first experiences from booking engines to loyalty apps.', 'tags' => ['Booking', 'Loyalty']],
                ['icon' => '📍', 'title' => 'On-Demand', 'color' => '#2e86de', 'desc' => 'Logistics at speed with real-time tracking for delivery fleets.', 'tags' => ['Geotracking', 'Logistics']]
            ];

            foreach($industries as $ind):
            ?>
            <div class="industry-card flex-shrink-0 w-[320px] md:w-[400px] snap-center bg-white p-10 rounded-[40px] border border-slate-100 relative group transition-all duration-500 hover:shadow-2xl hover:shadow-blue-100/20" 
                 data-color="<?php echo $ind['color']; ?>">
                
                <div class="absolute inset-0 rounded-[40px] opacity-0 group-hover:opacity-[0.03] transition-opacity duration-500 pointer-events-none" 
                     style="background-color: <?php echo $ind['color']; ?>;"></div>
                
                <div class="mb-8 relative">
                    <div class="text-5xl mb-4 transition-transform duration-500 group-hover:scale-110 drop-shadow-lg"><?php echo $ind['icon']; ?></div>
                </div>

                <div class="relative z-10">
                    <h3 class="font-heading text-2xl font-bold text-slate-900 mb-4"><?php echo $ind['title']; ?></h3>
                    <p class="text-slate-500 leading-relaxed mb-8 opacity-80 text-sm md:text-base"><?php echo $ind['desc']; ?></p>
                    
                    <div class="flex flex-wrap gap-2">
                        <?php foreach($ind['tags'] as $tag): ?>
                        <span class="px-4 py-2 bg-slate-50 border border-slate-100 rounded-full text-[10px] font-bold text-slate-400 uppercase tracking-widest group-hover:border-blue-100 group-hover:text-blue-500 transition-colors">
                            <?php echo $tag; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>