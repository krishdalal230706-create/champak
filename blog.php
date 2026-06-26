<?php
/**
 * Professional Blog Page for Yuvalay MakerSpace
 */
require_once __DIR__ . '/includes/header.php';

$blogs = [];
$active_cat = $_GET['category'] ?? 'All';

$categories = ['Project Showcases', 'Workshop Reports', 'Member Stories', 'Technology News', 'MakerFest Updates'];

if ($conn) {
    try {
        $sql = "SELECT * FROM blogs WHERE status = 'published'";
        $params = [];
        if ($active_cat !== 'All') {
            $sql .= " AND category = :cat";
            $params['cat'] = $active_cat;
        }
        $sql .= " ORDER BY created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $blogs = $stmt->fetchAll();
    } catch (Exception $e) {}
}

// Fallback mock articles if empty
if (empty($blogs)) {
    $blogs = [
        [
            'id' => 1,
            'title' => 'Building a Custom CNC Router with PID Feedback Stepper Control',
            'content' => 'Stepping motors are excellent for CNC precision but often suffer from missed steps when loaded. In this project showcase, we detail how our mechanical and electronic engineers integrated magnetic encoders directly onto the shafts to build a real-time closed-loop system for less than ₹5,000.',
            'category' => 'Project Showcases',
            'banner_image' => 'https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=800&q=80',
            'author_name' => 'Amit Patel',
            'created_at' => '2026-06-18 10:00:00'
        ],
        [
            'id' => 2,
            'title' => 'Hands-on Workshop Report: KiCad 7 PCB Design Masterclass',
            'content' => 'Last Saturday, our laboratory hosted a 6-hour masterclass covering KiCad 7. 35 students and startup innovators successfully routed custom USB-to-UART converter schematics, generated Gerber outputs, and practiced manual SMD reflow soldering on our custom ovens.',
            'category' => 'Workshop Reports',
            'banner_image' => 'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=800&q=80',
            'author_name' => 'Nitin Vyas',
            'created_at' => '2026-06-20 14:00:00'
        ],
        [
            'id' => 3,
            'title' => 'MakerFest Vadodara 2026: Preparations and Timeline',
            'content' => 'Makers and tech enthusiasts, mark your calendars! The Yuvalay MakerFest is officially slated for December. Registration guidelines, team slots, booth configurations, and award categories are now online. Read our comprehensive timeline rules here.',
            'category' => 'MakerFest Updates',
            'banner_image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=800&q=80',
            'author_name' => 'Rajesh Patel',
            'created_at' => '2026-06-22 09:30:00'
        ]
    ];
}

// Extract featured article (first one)
$featured_article = reset($blogs);
$other_articles = array_slice($blogs, 1);
?>

<!-- Hero Banner -->
<section class="relative bg-[#090909] py-16 border-b border-white/5 overflow-hidden">
  <div class="absolute top-0 right-0 w-80 h-80 rounded-full bg-brandGreen/5 filter blur-[80px]"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-left space-y-2 relative z-10">
    <span class="text-xs font-bold tracking-widest text-[#8DC63F] uppercase">MAKERS NEWSROOM</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] tracking-tight">Our Blog & Showcases</h1>
    <p class="text-gray-400 text-xs sm:text-sm">Read the latest project updates, event summaries, and maker diaries.</p>
  </div>
</section>

<!-- Main Blog Section -->
<section class="py-12 bg-brandBlack">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    
    <!-- Category Tabs & Search -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-[#0e0e0e] border border-white/5 p-4 rounded-2xl">
      <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-1 scrollbar-none">
        <a href="/blog.php?category=All" class="px-4 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap <?php echo $active_cat === 'All' ? 'bg-brandGreen text-brandBlack' : 'bg-white/2 hover:bg-white/5 text-gray-400'; ?>">All Posts</a>
        <?php foreach ($categories as $cat): ?>
          <a href="/blog.php?category=<?php echo urlencode($cat); ?>" class="px-4 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap <?php echo $active_cat === $cat ? 'bg-brandGreen text-brandBlack' : 'bg-white/2 hover:bg-white/5 text-gray-400'; ?>"><?php echo $cat; ?></a>
        <?php endforeach; ?>
      </div>
      
      <!-- Live Filter search box -->
      <div class="relative w-full sm:max-w-xs">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
        <input type="text" id="blogSearch" oninput="filterBlogs()" placeholder="Search title..." class="w-full bg-brandBlack border border-white/10 rounded-xl pl-9 pr-4 py-2 text-white focus:outline-none focus:border-brandGreen text-xs">
      </div>
    </div>

    <!-- FEATURED ARTICLE -->
    <?php if ($active_cat === 'All' && !empty($featured_article)): ?>
      <div class="glass border border-white/5 rounded-[32px] overflow-hidden grid grid-cols-1 lg:grid-cols-[1.2fr_1fr] hover:border-brandGreen/25 transition-all text-left group" id="featured_blog">
        <div class="relative aspect-video lg:aspect-auto overflow-hidden bg-gray-900 zoom-container">
          <img src="<?php echo htmlspecialchars($featured_article['banner_image'] ?? 'https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=800&q=80'); ?>" class="w-full h-full object-cover zoom-image" alt="Featured">
          <span class="absolute top-4 left-4 bg-brandGreen text-brandBlack text-[10px] font-extrabold uppercase px-3 py-1 rounded-lg">Featured Post</span>
        </div>
        <div class="p-8 sm:p-10 flex flex-col justify-between space-y-6">
          <div class="space-y-4">
            <div class="flex items-center gap-2 text-[10px] text-gray-500 font-semibold font-mono">
              <span class="text-brandGreen uppercase font-bold"><?php echo htmlspecialchars($featured_article['category']); ?></span>
              <span>•</span>
              <span>By <?php echo htmlspecialchars($featured_article['author_name']); ?></span>
              <span>•</span>
              <span><?php echo date('M d, Y', strtotime($featured_article['created_at'])); ?></span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white font-['Outfit'] leading-snug group-hover:text-brandGreen transition-colors"><?php echo htmlspecialchars($featured_article['title']); ?></h2>
            <p class="text-xs text-gray-400 leading-relaxed line-clamp-4"><?php echo htmlspecialchars($featured_article['content']); ?></p>
          </div>
          <button onclick="readArticle(<?php echo $featured_article['id']; ?>)" class="self-start px-5 py-3 rounded-xl font-bold bg-[#1a1a1a] hover:bg-white/5 border border-white/10 text-white text-xs flex items-center gap-1.5 transition-all">Read Showcase <i class="fa-solid fa-arrow-right"></i></button>
        </div>
      </div>
    <?php endif; ?>

    <!-- CARDS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" id="blogsGrid">
      <?php 
        $grid_articles = ($active_cat === 'All' && !empty($featured_article)) ? $other_articles : $blogs;
        if (empty($grid_articles)):
      ?>
        <div class="col-span-full text-center text-gray-500 py-12 glass border border-white/5 rounded-[32px]">No articles found in this category.</div>
      <?php else: ?>
        <?php foreach ($grid_articles as $b): ?>
          <div class="glass border border-white/5 rounded-[32px] overflow-hidden flex flex-col justify-between hover:border-brandGreen/25 transition-all text-left blog-card group" data-title="<?php echo htmlspecialchars(strtolower($b['title'])); ?>">
            <div class="space-y-4">
              <div class="relative aspect-video w-full overflow-hidden bg-gray-900 zoom-container border-b border-white/5">
                <img src="<?php echo htmlspecialchars($b['banner_image'] ?? 'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=800&q=80'); ?>" class="w-full h-full object-cover zoom-image" alt="Thumbnail">
                <span class="absolute top-4 left-4 bg-brandBlack/85 border border-white/10 text-brandGreen text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded-lg"><?php echo htmlspecialchars($b['category']); ?></span>
              </div>
              <div class="px-6 pb-2 space-y-2">
                <div class="flex items-center gap-2 text-[9px] text-gray-500 font-semibold font-mono">
                  <span>By <?php echo htmlspecialchars($b['author_name']); ?></span>
                  <span>•</span>
                  <span><?php echo date('M d, Y', strtotime($b['created_at'])); ?></span>
                </div>
                <h3 class="font-bold text-white text-sm leading-snug group-hover:text-brandGreen transition-colors line-clamp-2"><?php echo htmlspecialchars($b['title']); ?></h3>
                <p class="text-xs text-gray-400 leading-relaxed line-clamp-3"><?php echo htmlspecialchars($b['content']); ?></p>
              </div>
            </div>
            <div class="p-6 border-t border-white/5 mt-6 flex justify-between items-center text-xs">
              <button onclick="readArticle(<?php echo $b['id']; ?>)" class="text-[#8DC63F] hover:text-[#73a11c] font-bold flex items-center gap-1">Read Article <i class="fa-solid fa-chevron-right text-[10px]"></i></button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</section>

<script>
    function filterBlogs() {
        const query = document.getElementById("blogSearch").value.toLowerCase();
        const cards = document.querySelectorAll(".blog-card");
        
        cards.forEach(card => {
            const title = card.getAttribute("data-title");
            if (title.includes(query)) {
                card.style.display = "flex";
            } else {
                card.style.display = "none";
            }
        });
        
        // Hide featured article if query matches it or hide it if query is typed
        const featured = document.getElementById("featured_blog");
        if (featured) {
            if (query.length > 0) {
                featured.style.display = "none";
            } else {
                featured.style.display = "grid";
            }
        }
    }

    function readArticle(id) {
        alert("This opens the full blog article page view! (This page lists the summaries, categories and showcase catalog).");
    }
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
