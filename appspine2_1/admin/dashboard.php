<?php
session_start();

// Security Check
if(!isset($_SESSION['admin'])){
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Command Center | Appspine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style type="text/tailwindcss">
        body { font-family: 'Plus Jakarta Sans', sans-serif; @apply bg-slate-50 text-slate-900; }
        .nav-link { @apply flex items-center gap-4 px-6 py-4 text-slate-500 font-semibold rounded-2xl transition-all hover:bg-blue-50 hover:text-blue-600; }
        .nav-link.active { @apply bg-blue-600 text-white shadow-lg shadow-blue-200 hover:bg-blue-700 hover:text-white; }
        .stat-card { @apply bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500; }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-80 bg-white border-r border-slate-100 flex flex-col fixed h-full z-20">
        <div class="p-10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-s"></i>
                </div>
                <h1 class="text-2xl font-black tracking-tighter italic">APPS<span class="text-blue-600">PINE</span></h1>
            </div>
            <div class="mt-2 px-1">
                <span class="text-[9px] font-black uppercase tracking-[4px] text-slate-400">Management Suite</span>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <a href="dashboard.php" class="nav-link active">
                <i class="fa-solid fa-grid-2"></i> Dashboard
            </a>
            <a href="manage-portfolio.php" class="nav-link">
                <i class="fa-solid fa-briefcase text-lg"></i> Portfolio
            </a>
            <a href="manage-blogs.php" class="nav-link">
                <i class="fa-solid fa-pen-nib text-lg"></i> Blog Management
            </a>
            <a href="enquiries.php" class="nav-link">
                <i class="fa-solid fa-envelope-open-text text-lg"></i> Enquiries
            </a>
        </nav>

        <div class="p-6 border-t border-slate-50">
            <div class="bg-slate-900 rounded-[2rem] p-6 text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Active Session</p>
                    <p class="font-bold text-sm mb-4">Master Admin</p>
                    <a href="logout.php" class="flex items-center gap-2 text-red-400 hover:text-red-300 transition-colors font-black text-[10px] uppercase tracking-widest">
                        <i class="fa-solid fa-power-off"></i> Terminate
                    </a>
                </div>
                <i class="fa-solid fa-shield absolute -bottom-4 -right-4 text-white/5 text-6xl group-hover:scale-110 transition-transform"></i>
            </div>
        </div>
    </aside>

    <main class="flex-1 ml-80 p-12">
        <header class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-4xl font-black tracking-tight">System Console</h2>
                <p class="text-slate-500 font-medium mt-1">Direct access to Appspine content infrastructure.</p>
            </div>
            <div class="flex gap-4">
                <button class="w-12 h-12 rounded-2xl bg-white border border-slate-100 flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                    <i class="fa-solid fa-bell"></i>
                </button>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <a href="add-project.php" class="group relative bg-blue-600 p-10 rounded-[3rem] overflow-hidden shadow-2xl shadow-blue-200 transition-all hover:-translate-y-2">
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-white text-2xl mb-8">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-white leading-none">New Portfolio<br>Project</h3>
                        <p class="text-blue-100/60 mt-4 text-sm font-medium">Add Mobile Apps or Web builds.</p>
                    </div>
                </div>
                <i class="fa-solid fa-rocket absolute -bottom-10 -right-10 text-white/10 text-[12rem] group-hover:rotate-12 transition-transform duration-700"></i>
            </a>

            <a href="add-blog.php" class="group relative bg-slate-900 p-10 rounded-[3rem] overflow-hidden shadow-2xl shadow-slate-200 transition-all hover:-translate-y-2">
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-blue-500 text-2xl mb-8">
                        <i class="fa-solid fa-pen-fancy"></i>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-white leading-none">Write New<br>Article</h3>
                        <p class="text-slate-500 mt-4 text-sm font-medium">Publish to the Appspine blog.</p>
                    </div>
                </div>
                <i class="fa-solid fa-newspaper absolute -bottom-10 -right-10 text-white/5 text-[12rem] group-hover:-rotate-12 transition-transform duration-700"></i>
            </a>
        </div>

        <h4 class="text-xs font-black uppercase tracking-[4px] text-slate-400 mb-6">Portfolio Segments</h4>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="stat-card group">
                <div class="flex justify-between items-start">
                    <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-xl group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <i class="fa-solid fa-mobile-screen"></i>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-300">Live on Site</span>
                </div>
                <h4 class="text-xl font-bold mt-6">Mobile Apps</h4>
                <div class="mt-8 flex items-end justify-between">
                    <span class="text-4xl font-black tracking-tighter">12</span>
                    <a href="manage-portfolio.php?cat=mobile" class="text-[10px] font-black uppercase tracking-widest text-blue-600 hover:underline">Manage Category</a>
                </div>
            </div>

            <div class="stat-card group">
                <div class="flex justify-between items-start">
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-xl group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-300">Live on Site</span>
                </div>
                <h4 class="text-xl font-bold mt-6">Web Development</h4>
                <div class="mt-8 flex items-end justify-between">
                    <span class="text-4xl font-black tracking-tighter">08</span>
                    <a href="manage-portfolio.php?cat=web" class="text-[10px] font-black uppercase tracking-widest text-blue-600 hover:underline">Manage Category</a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>