<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    /* 1. Base State (Earlier/Light) */
    .nav-item {
        background: transparent !important;
        color: #94a3b8 !important;
        transition: all 0.3s ease;
        position: relative;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.2rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
    }

    /* 2. HOLD STATE: When an item is clicked */
    /* This class forces the background and text color to stay */
    .nav-item.active-bar {
        background-color: #0f172a !important; /* Dark Navy */
        color: #ffffff !important;           /* Pure White */
    }

    /* The Blue Bar - tied to the active-bar class */
    .nav-item.active-bar::after {
        content: "";
        position: absolute;
        right: 0;
        top: 25%;
        height: 50%;
        width: 4px;
        background: #3b82f6 !important;
        border-radius: 4px;
        box-shadow: -2px 0 10px rgba(59, 130, 246, 0.5);
    }

    /* 3. Hover (Only for non-selected items) */
    .nav-item:not(.active-bar):hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
        color: #f1f5f9 !important;
    }

    .custom-sidebar::-webkit-scrollbar { width: 4px; }
    .custom-sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    
    .tech-card { 
        background: #f8fafc; 
        display: flex; 
        align-items: center; 
        gap: 1.5rem; 
        padding: 1.5rem; 
        border-radius: 20px; 
        animation: cardFadeIn 0.3s ease-out forwards;
    }

    @keyframes cardFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<section id="tech-stack" class="relative py-32 bg-[#f8fafd]">
    <div class="max-w-[1400px] mx-auto px-8 lg:px-24">
        <div class="flex flex-col lg:flex-row bg-white rounded-[40px] shadow-2xl overflow-hidden min-h-[650px]">
            
            <div class="w-full lg:w-[320px] bg-[#132130] p-6 py-12 custom-sidebar">
                <ul id="sidebar-nav" class="space-y-3">
                    <?php
                    $cats = [['frontend','Frontend','fa-window-maximize'],['backend','Backend','fa-code'],['mobile','Mobile','fa-mobile-screen-button'],['platforms','Platforms','fa-layer-group'],['database','Databases','fa-database'],['cloud','Cloud DB','fa-cloud'],['devops','DevOps','fa-code-branch'],['ai','AI','fa-microchip']];
                    foreach ($cats as $i => $c): ?>
                    <li id="btn-<?= $c[0] ?>" class="nav-item" onclick="filterTech('<?= $c[0] ?>', this)">
                        <i class="fa-solid <?= $c[2] ?> w-5 text-lg"></i>
                        <span><?= $c[1] ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="flex-1 p-10 lg:p-16 bg-white overflow-y-auto h-[650px]">
                <div id="techGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6"></div>
            </div>
        </div>
    </div>
</section>

<script>
const db = {
    frontend: [{n:'AngularJS',i:'angularjs'},{n:'ReactJS',i:'react'},{n:'Vue.js',i:'vuejs'},{n:'JavaScript',i:'javascript'},{n:'Tailwind',i:'tailwindcss'},{n:'HTML5',i:'html5'}],
    backend: [{n:'Node.js',i:'nodejs'},{n:'PHP',i:'php'},{n:'Python',i:'python'},{n:'Laravel',i:'laravel'}],
    mobile: [{n:'Flutter',i:'flutter'},{n:'React Native',i:'react'},{n:'Swift',i:'swift'}],
    database: [{n:'MySQL',i:'mysql'},{n:'PostgreSQL',i:'postgresql'}]
};

function filterTech(cat, el) {
    // 1. CLEAR ALL: Remove the active class from every item
    const allBtns = document.querySelectorAll('.nav-item');
    allBtns.forEach(btn => {
        btn.classList.remove('active-bar');
    });

    // 2. HOLD COLOR: Add active class to the clicked element
    el.classList.add('active-bar');

    // 3. UPDATE GRID
    const grid = document.getElementById('techGrid');
    grid.innerHTML = ''; 

    const list = db[cat] || db.frontend;
    grid.innerHTML = list.map(t => `
        <div class="tech-card">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/${t.i}/${t.i}-original.svg" 
                 onerror="this.src='https://cdn.jsdelivr.net/gh/devicons/devicon/icons/${t.i}/${t.i}-plain.svg'"
                 class="w-12 h-12 object-contain">
            <span class="font-bold text-slate-700 text-lg">${t.n}</span>
        </div>`).join('');
}

// Ensure the first category is selected on load
window.addEventListener('load', function() {
    const first = document.getElementById('btn-frontend');
    if(first) filterTech('frontend', first);
});
</script>