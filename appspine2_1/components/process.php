<section id="process" class="relative py-32 bg-[#0b0d11] text-white overflow-hidden">
    <div class="absolute inset-0 pointer-events-none opacity-40" 
         style="background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px), 
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px); 
                background-size: 40px 40px;">
    </div>

    <div class="max-w-[1400px] mx-auto px-8 md:px-16 lg:px-24 relative z-10">
        <div class="text-center mb-24">
            <span class="text-[12px] font-bold text-blue-500 uppercase tracking-[0.3em] mb-4 block">The Blueprint</span>
            <h2 class="font-heading text-4xl md:text-6xl font-extrabold tracking-tight mb-4 uppercase">
                How We <span class="text-blue-600">Build the Future</span>
            </h2>
            <p class="text-slate-400 text-lg max-w-2xl mx-auto opacity-70">A transparent, agile workflow designed for speed and precision.</p>
        </div>

        <div class="relative max-w-5xl mx-auto py-10">
            <div class="absolute left-1/2 top-0 bottom-0 w-[2px] bg-white/10 -translate-x-1/2 hidden md:block">
                <div id="lineProgress" class="absolute top-0 left-0 w-full h-0 bg-blue-600 shadow-[0_0_20px_#0a5ed7] transition-all duration-150 ease-linear"></div>
            </div>

            <?php
            $steps = [
                ['num' => '01', 'icon' => '🔍', 'title' => 'Discovery & Strategy', 'desc' => 'We deep-dive into your business logic, define personas, and create a roadmap that aligns tech with ROI.', 'tags' => ['Market Analysis', 'Feasibility']],
                ['num' => '02', 'icon' => '✨', 'title' => 'Design & UX', 'desc' => 'Transforming complex logic into intuitive interfaces. We create prototypes so you can feel the product before we code.', 'tags' => ['Wireframing', 'Design Systems']],
                ['num' => '03', 'icon' => '⚙️', 'title' => 'Agile Development', 'desc' => 'Code that scales. We run two-week sprints with clear deliverables, ensuring you see progress constantly.', 'tags' => ['Sprint Planning', 'Clean Code']],
                ['num' => '04', 'icon' => '🚀', 'title' => 'Launch & Deploy', 'desc' => 'Zero downtime. We rigorously test for security and performance before deploying to scalable cloud infrastructure.', 'tags' => ['CI/CD Pipelines', 'Load Testing']],
                ['num' => '05', 'icon' => '📈', 'title' => 'Scale & Growth', 'desc' => 'Launch is just Day 1. We monitor user behavior, optimize performance, and implement new features.', 'tags' => ['Analytics', 'Feature Iteration']]
            ];

            foreach($steps as $i => $step):
                $isLeft = ($i % 2 == 0);
            ?>
                <div class="relative flex flex-col md:flex-row items-center mb-24 last:mb-0 group scroll-trigger">
                    
                    <div class="absolute left-[-45px] md:left-1/2 w-12 h-12 rounded-full bg-[#0b0d11] border-2 border-white/20 flex items-center justify-center font-heading font-extrabold text-sm z-20 md:-translate-x-1/2 transition-all duration-500 group-[.in-view]:border-blue-600 group-[.in-view]:bg-blue-600 group-[.in-view]:shadow-[0_0_20px_#0a5ed7]">
                        <?php echo $step['num']; ?>
                    </div>

                    <div class="w-full md:w-1/2 <?php echo $isLeft ? 'md:pr-24 md:text-right' : 'md:pl-24 md:text-left md:ml-auto'; ?>">
                        <div class="process-card p-10 rounded-[32px] bg-white/[0.03] backdrop-blur-xl border border-white/10 relative overflow-hidden transition-all duration-700 opacity-0 group-[.in-view]:opacity-100 group-[.in-view]:translate-y-0 translate-y-10 hover:border-blue-600/50 hover:bg-white/[0.07] hover:-translate-y-2">
                            
                            <div class="text-4xl mb-6 filter drop-shadow-[0_0_15px_rgba(10,94,215,0.3)]"><?php echo $step['icon']; ?></div>
                            <h3 class="font-heading text-2xl font-bold mb-4 tracking-tight"><?php echo $step['title']; ?></h3>
                            <p class="text-slate-400 leading-relaxed mb-8 text-sm md:text-base"><?php echo $step['desc']; ?></p>
                            
                            <div class="flex flex-wrap gap-2 <?php echo $isLeft ? 'md:justify-end' : 'md:justify-start'; ?>">
                                <?php foreach($step['tags'] as $tag): ?>
                                    <span class="px-4 py-1.5 bg-blue-600/10 text-blue-400 border border-blue-600/20 rounded-full text-[10px] font-bold uppercase tracking-widest">
                                        <?php echo $tag; ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>