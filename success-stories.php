<?php
/**
 * Success Stories from Our Lab Page Template
 */
require_once __DIR__ . '/includes/header.php';

// Fetch testimonials from database
$testimonials = [];
try {
    $stmt = $conn->query("SELECT * FROM testimonials ORDER BY id ASC");
    $testimonials = $stmt->fetchAll();
} catch (Exception $e) {}

// Fallback if empty
if (empty($testimonials)) {
    $testimonials = [
        ['id' => 1, 'name' => 'Amit Sharma', 'role' => 'Mechanical Engineering Student', 'text' => 'Yuvalay MakerSpace changed my academic path. I went from reading diagrams to printing actual functional gearboxes for our formula student team.', 'image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80', 'rating' => 5],
        ['id' => 2, 'name' => 'Priya Patel', 'role' => 'IoT Hardware Startup Founder', 'text' => 'We bootstrapped our entire smart-agriculture device prototyping at Yuvalay. The oscilloscope benches and PCB reflow tools saved us months of development expenses.', 'image_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=120&q=80', 'rating' => 5]
    ];
}
?>

<!-- Hero Banner Section -->
<section class="relative bg-[#090909] py-20 border-b border-white/5 overflow-hidden">
  <div class="absolute top-0 right-0 w-80 h-80 rounded-full bg-brandGreen/5 filter blur-[80px]"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
    <span class="text-xs font-bold tracking-widest text-[#8DC63F] uppercase" data-cms-key="success_stories_subtitle"><?php echo htmlspecialchars(getSetting('success_stories_subtitle', 'SUCCESS STORIES')); ?></span>
    <h1 class="text-4xl sm:text-5xl font-extrabold font-['Outfit'] tracking-tight" data-cms-key="success_stories_title"><?php echo htmlspecialchars(getSetting('success_stories_title', 'Success Stories from Our Lab')); ?></h1>
    <p class="text-gray-400 text-sm sm:text-base max-w-xl mx-auto" data-cms-key="success_stories_desc">
      <?php echo htmlspecialchars(getSetting('success_stories_desc', 'Read how makers, innovators, and hardware entrepreneurs in Vadodara have scaled their designs using our workspaces.')); ?>
    </p>
  </div>
</section>

<!-- Success Stories Grid Section -->
<section class="py-24 bg-brandBlack">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" data-cms-list="testimonials">
      <?php foreach ($testimonials as $t): ?>
        <div class="glass p-8 rounded-3xl border border-white/5 relative flex flex-col justify-between hover:border-brandGreen/25 transition-all duration-300 group" data-cms-item-id="<?php echo $t['id']; ?>">
          <!-- Decorative quote mark -->
          <span class="absolute top-5 right-7 text-6xl font-serif select-none pointer-events-none text-brandGreen/10 leading-none">&ldquo;</span>
          <p class="text-gray-400 text-sm italic leading-relaxed mb-6 z-10 relative">
            &ldquo;<span class="cms-field-text"><?php echo htmlspecialchars($t['text']); ?></span>&rdquo;
          </p>
          <div class="flex items-center gap-4 pt-4 border-t border-white/5">
            <img src="<?php echo htmlspecialchars(format_url($t['image_url'] ?? 'https://placehold.co/120')); ?>" class="w-12 h-12 rounded-full object-cover border border-white/10 cms-field-image_url" alt="Avatar">
            <div>
              <h4 class="text-sm font-bold text-white cms-field-name"><?php echo htmlspecialchars($t['name']); ?></h4>
              <span class="text-xs text-brandGreen font-medium cms-field-role"><?php echo htmlspecialchars($t['role']); ?></span>
            </div>
          </div>
          <span class="hidden cms-field-rating"><?php echo htmlspecialchars($t['rating'] ?? '5'); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
