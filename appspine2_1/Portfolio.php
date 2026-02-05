<?php
// 1. Correct path to your root database configuration
require_once 'config/db.php'; 

try {
    $stmt = $pdo->query("SELECT * FROM portfolio_projects ORDER BY id DESC");
    $projects_db = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $projects_db = [];
    $error_msg = "Database Error: " . $e->getMessage();
}

// Get unique categories for the filter buttons dynamically
$categories = array_unique(array_column($projects_db, 'project_category'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Appspine Technologies</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;400;600;800&family=Space+Grotesk:wght@300;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style type="text/tailwindcss">
        :root { --accent: #2563eb; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; @apply bg-white text-black overflow-x-hidden; }
        
        .project-img { @apply w-full h-72 object-cover transition-all duration-700 group-hover:scale-105; }
        
        /* Ensures cards stay same height even with different text lengths */
        .project-card { @apply flex flex-col h-full; }
        
        .filter-btn.active { @apply bg-blue-600 text-white border-blue-600 shadow-lg shadow-blue-200; }
        
        /* Line clamp to prevent text overlap */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-white">

<?php include 'components/header.php'; ?>

<section class="pt-40 pb-20 text-center px-6">
  <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-6">
    Our Digital <span class="text-blue-600">Success Stories</span>
  </h1>
  <p class="max-w-3xl mx-auto text-gray-500 text-lg">
    Explore our latest work across Fintech, Healthcare, and Web3.
  </p>
</section>

<section class="pb-12">
  <div class="max-w-5xl mx-auto flex flex-wrap justify-center gap-3 px-6">
    <button data-filter="all" class="filter-btn active px-6 py-2 border border-gray-200 rounded-full text-sm font-bold transition-all">
      All
    </button>
    <?php foreach($categories as $cat): ?>
      <?php if(!empty($cat)): ?>
        <button data-filter="<?php echo htmlspecialchars($cat); ?>" 
                class="filter-btn px-6 py-2 border border-gray-200 rounded-full text-sm font-bold transition-all">
          <?php echo htmlspecialchars($cat); ?>
        </button>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="pb-32">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">
    
    <?php if(!empty($projects_db)): ?>
      <?php foreach($projects_db as $project): ?>
        <div class="project-card group" data-category="<?php echo htmlspecialchars($project['project_category'] ?? ''); ?>">
          <div class="overflow-hidden rounded-[2.5rem] bg-gray-100 shadow-sm border border-gray-100">
            <img src="<?php echo htmlspecialchars($project['project_image'] ?? 'assets/placeholder.jpg'); ?>" 
                 alt="Project Image" 
                 class="project-img">
          </div>
          
          <div class="mt-6 px-2">
            <span class="text-blue-600 text-xs font-bold uppercase tracking-widest">
                <?php echo htmlspecialchars($project['project_category'] ?? 'General'); ?>
            </span>
            <h3 class="mt-1 font-extrabold text-2xl group-hover:text-blue-600 transition-colors">
                <?php echo htmlspecialchars($project['project_title'] ?? 'Untitled Project'); ?>
            </h3>
            
            <p class="text-gray-500 text-sm mt-2 line-clamp-2 min-h-[3rem]">
                <?php echo htmlspecialchars($project['project_desc'] ?? 'No description available for this project.'); ?>
            </p>

            <div class="mt-4 flex flex-wrap gap-2">
                <?php 
                $raw_tech = $project['tech_stack'] ?? ''; // Fix: Set to empty string if NULL
                if (!empty($raw_tech)) {
                    $techs = explode(',', $raw_tech);
                    foreach($techs as $tech) {
                        if(trim($tech) != '') {
                            echo '<span class="bg-gray-100 text-gray-600 text-[10px] px-2 py-1 rounded-md font-bold uppercase">' . htmlspecialchars(trim($tech)) . '</span>';
                        }
                    }
                } else {
                    // Placeholder so the card layout stays balanced
                    echo '<span class="text-gray-300 text-[10px] italic">No stack listed</span>';
                }
                ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-span-3 text-center py-20">
        <p class="text-gray-400 italic">We are currently updating our portfolio. Check back soon!</p>
      </div>
    <?php endif; ?>

  </div>
</section>

<script>
  const filterBtns = document.querySelectorAll('.filter-btn');
  const projects = document.querySelectorAll('.project-card');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.dataset.filter;

      projects.forEach(card => {
        if (filter === 'all' || card.dataset.category === filter) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
</script>

<?php include 'components/footer.php'; ?>

</body>
</html>