/**
 * Appspine Core Script
 * Fully Integrated Version - Jan 2026
 */

// --- 1. TECHNOLOGY STACK DATA ---
const techData = {
    frontend: [
        { name: 'HTML5', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg' },
        { name: 'CSS3', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg' },
        { name: 'JavaScript', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg' },
        { name: 'ReactJS', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg' },
        { name: 'Vue.js', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg' },
        { name: 'Angular', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/angularjs/angularjs-original.svg' }
    ],
    backend: [
        { name: 'Node.js', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg' },
        { name: 'Python', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg' },
        { name: 'PHP', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg' },
        { name: 'Laravel', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg' },
        { name: 'Go', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/go/go-original.svg' }
    ],
    mobile: [
        { name: 'Flutter', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/flutter/flutter-original.svg' },
        { name: 'React Native', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg' },
        { name: 'Swift', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/swift/swift-original.svg' },
        { name: 'Kotlin', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/kotlin/kotlin-original.svg' }
    ],
    database: [
        { name: 'MongoDB', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mongodb/mongodb-original.svg' },
        { name: 'MySQL', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg' },
        { name: 'PostgreSQL', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg' },
        { name: 'Redis', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/redis/redis-original.svg' }
    ],
    ai: [
        { name: 'TensorFlow', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tensorflow/tensorflow-original.svg' },
        { name: 'PyTorch', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/pytorch/pytorch-original.svg' },
        { name: 'OpenCV', img: 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/opencv/opencv-original.svg' }
    ]
};

// --- 2. GLOBAL TECH FILTER FUNCTION ---
window.filterTech = function(category, element) {
    const menuItems = document.querySelectorAll('.tech-sidebar li');
    menuItems.forEach(item => item.classList.remove('active'));
    element.classList.add('active');

    const grid = document.getElementById('techGrid');
    if (!grid) return;

    grid.style.opacity = '0';
    grid.style.transform = 'translateY(15px)';

    setTimeout(() => {
        const selectedTech = techData[category] || techData['frontend'];
        
        grid.innerHTML = selectedTech.map(tech => `
            <div class="flex items-center gap-4 p-6 bg-slate-50 border border-slate-100 rounded-[24px] hover:bg-white hover:border-blue-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <img src="${tech.img}" alt="${tech.name}" class="w-10 h-10 object-contain group-hover:scale-110 transition-transform">
                <span class="font-bold text-slate-700 uppercase tracking-tighter text-sm">${tech.name}</span>
            </div>
        `).join('');

        grid.style.opacity = '1';
        grid.style.transform = 'translateY(0)';
    }, 300);
};

document.addEventListener('DOMContentLoaded', () => {

    // --- 3. CUSTOM ELITE CURSOR ---
    const cursorDot = document.querySelector('.cursor-dot');
    const cursorCircle = document.querySelector('.cursor-circle');

    if (cursorDot && cursorCircle && matchMedia('(pointer:fine)').matches) {
        let mouseX = 0, mouseY = 0;
        let cursorX = 0, cursorY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            cursorDot.style.left = mouseX + 'px';
            cursorDot.style.top = mouseY + 'px';
        });

        const animateCursor = () => {
            cursorX += (mouseX - cursorX) * 0.15;
            cursorY += (mouseY - cursorY) * 0.15;
            cursorCircle.style.left = cursorX + 'px';
            cursorCircle.style.top = cursorY + 'px';
            requestAnimationFrame(animateCursor);
        };
        animateCursor();

        const interactives = document.querySelectorAll('a, button, .group, .industry-card, .tech-sidebar li, .value-card, .process-card');
        interactives.forEach(el => {
            el.addEventListener('mouseenter', () => cursorCircle.classList.add('active'));
            el.addEventListener('mouseleave', () => cursorCircle.classList.remove('active'));
        });
    }

    // --- 4. HEADER SCROLL EFFECT ---
    const header = document.getElementById('header');
    if (header) {
        window.addEventListener('scroll', () => {
            const isScrolled = window.scrollY > 50;
            header.classList.toggle('bg-white/95', isScrolled);
            header.classList.toggle('shadow-xl', isScrolled);
            header.classList.toggle('py-4', isScrolled);
            header.classList.toggle('py-6', !isScrolled);
        }, { passive: true });
    }

    // --- 5. INDUSTRY SECTION LOGIC (Merged & Corrected) ---
    const track = document.getElementById('industryTrack');
    const bgMesh = document.getElementById('industryBg');

    if (track && bgMesh) {
        const cards = document.querySelectorAll('.industry-card');

        // Color Observer for Background Mesh
        const colorObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.intersectionRatio > 0.6) {
                    const activeColor = entry.target.getAttribute('data-color');
                    bgMesh.style.background = `radial-gradient(circle at center, ${activeColor} 0%, transparent 70%)`;
                    bgMesh.style.opacity = '0.4';
                }
            });
        }, {
            root: track,
            threshold: 0.6
        });

        cards.forEach(card => colorObserver.observe(card));

        // Industry Section Reset Logic
        const industriesSection = document.getElementById('industries');
        if (industriesSection) {
            const sectionObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) {
                        bgMesh.style.background = 'transparent';
                    }
                });
            }, { threshold: 0.1 });
            sectionObserver.observe(industriesSection);
        }
    }

    // --- 6. TIMELINE PROGRESS (THE BLUE SPINE) ---
    const processSection = document.getElementById('process');
    const lineProgress = document.getElementById('lineProgress');

    if (processSection && lineProgress) {
        window.addEventListener('scroll', () => {
            const sectionTop = processSection.offsetTop;
            const sectionHeight = processSection.clientHeight;
            const scrollPos = window.scrollY + (window.innerHeight / 1.5);
            
            let percentage = ((scrollPos - sectionTop) / sectionHeight) * 100;
            lineProgress.style.height = `${Math.max(0, Math.min(100, percentage))}%`;
        }, { passive: true });
    }

    // --- 7. SCROLL REVEAL OBSERVER ---
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.scroll-trigger').forEach(el => revealObserver.observe(el));

   // --- 8. ELITE STATUS ROTATION ---
const originalTitle = document.title;
let statusInterval;

window.addEventListener('blur', () => {
    const statuses = [
        "Engineering Innovation...",
        "Building the Future...",
        "Systems: Operational",
        "Appspine | Ready to Scale"
    ];
    let index = 0;

    // Change status every 3 seconds - slower than a "blink" to feel more stable
    statusInterval = setInterval(() => {
        document.title = statuses[index];
        index = (index + 1) % statuses.length;
    }, 3000); 
});

window.addEventListener('focus', () => {
    clearInterval(statusInterval);
    document.title = originalTitle;
});

});
