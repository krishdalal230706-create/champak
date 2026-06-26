<?php
/**
 * Home Page Template - Expanded with Premium High-Fidelity Sections
 */
require_once __DIR__ . '/includes/header.php';

// Fetch Homepage Slides
$slides = [];
$hero_title = "EMPOWERING MAKERS. BUILDING A BETTER TOMORROW.";
$hero_description = "A collaborative space for innovators, students, creators and communities to access tools, mentorship and resources for building impactful solutions.";

if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM homepage_slides ORDER BY display_order ASC");
        $stmt->execute();
        $slides = $stmt->fetchAll();
        
        // Fetch CMS settings overrides
        $stmtSet = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'hero_title'");
        $stmtSet->execute();
        $resTitle = $stmtSet->fetch();
        if ($resTitle) $hero_title = $resTitle['setting_value'];

        $stmtSet = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'hero_description'");
        $stmtSet->execute();
        $resDesc = $stmtSet->fetch();
        if ($resDesc) $hero_description = $resDesc['setting_value'];
    } catch (PDOException $e) {
        // Fallback to static slides if table doesn't load
    }
}

// Fallback slides in case DB has none
if (empty($slides)) {
    $slides = [
        ['image_url' => 'https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=1200&q=80', 'title' => 'Advanced Robotics Lab', 'subtitle' => 'Build high-performance automation hardware with expert guidance.'],
        ['image_url' => 'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=1200&q=80', 'title' => 'Electronics Workbench', 'subtitle' => 'Design, solder, and debug custom circuit boards.'],
        ['image_url' => 'https://images.unsplash.com/photo-1615840287214-7fe58a8f3685?auto=format&fit=crop&w=1200&q=80', 'title' => '3D Printing Zone', 'subtitle' => 'Turn digital CAD files into tangible objects in hours.'],
        ['image_url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80', 'title' => 'Student Collaborations', 'subtitle' => 'Share ideas, learn together, and build impactful systems.']
    ];
}

// Fetch Upcoming Events (top 1)
$upcoming_events = [];
if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 1");
        $stmt->execute();
        $upcoming_events = $stmt->fetchAll();
    } catch (Exception $e) {}
}

if (empty($upcoming_events)) {
    $upcoming_events = [
        [
            'id' => 1,
            'title' => 'KiCad 7 PCB Design Masterclass',
            'category' => 'Workshops',
            'event_date' => date('Y-m-d', strtotime('+3 days')),
            'event_time' => '10:00:00',
            'location' => 'Electronics Lab, Bay 2',
            'available_seats' => 8,
            'price' => '₹499.00',
            'banner_image' => 'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=800&q=80'
        ]
    ];
}

// Mock Projects for Recent Projects section
$featured_projects = [
    [
        'title' => 'Smart Solar Irrigation Controller',
        'desc' => 'An IoT-enabled feedback system that regulates water pumps based on real-time soil moisture telemetry and weather forecasts.',
        'image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=600&q=80',
        'creator' => 'Rohan Sharma, Student Member',
        'tag' => 'Agriculture IoT'
    ],
    [
        'title' => 'Closed-Loop Desktop CNC Router',
        'desc' => 'Built with high-resolution magnetic encoders, this router detects and corrects missed steps in real-time under high torque.',
        'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80',
        'creator' => 'Elena Geller, Workstation Member',
        'tag' => 'Robotics'
    ],
    [
        'title' => 'Haptic Feedback Rehabilitation Glove',
        'desc' => 'A custom flex-sensor glove utilizing micro-vibration motors to help stroke patients regain motor controls through simulated VR tasks.',
        'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=600&q=80',
        'creator' => 'Dr. Vikram Patel, Pro Member',
        'tag' => 'Healthcare'
    ]
];

// Fetch Testimonials
$testimonials = [];
if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM testimonials ORDER BY id ASC");
        $stmt->execute();
        $testimonials = $stmt->fetchAll();
    } catch (Exception $e) {}
}

if (empty($testimonials)) {
    $testimonials = [
        [
            'id' => 1,
            'name' => 'Aarav Mehta',
            'role' => 'Founder, GreenVolt Tech',
            'text' => 'Yuvalay MakerSpace gave us the tools, PCB reflow ovens, and mentors to pivot our startup concept. We went from a breadboard schematic to a manufactured pre-seed prototype in under two months!',
            'image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80'
        ],
        [
            'id' => 2,
            'name' => 'Sneha Patel',
            'role' => 'Mechanical Engineering Student',
            'text' => 'As a college student, accessing CNC laser cutters and high-grade 3D printers for free was a dream come true. The safety induction programs taught me proper lab etiquette and assembly rules.',
            'image_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&h=150&q=80'
        ],
        [
            'id' => 3,
            'name' => 'Kabir Sen',
            'role' => 'Robotics Architect',
            'text' => 'The workstation membership is outstanding. The dedicated desk, project drawers, and high-speed network let us coordinate our drone automation experiments in a highly professional environment.',
            'image_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&h=150&q=80'
        ]
    ];
}
?>

<!-- Hero Section -->
<section class="relative min-h-[calc(100vh-80px)] flex items-center bg-[#090909] overflow-hidden py-10 sm:py-16 lg:py-20">
  <div class="absolute top-1/4 left-1/10 w-96 h-96 rounded-full bg-brandGreen/10 filter blur-[100px] pointer-events-none"></div>
  <div class="absolute bottom-1/4 right-1/10 w-96 h-96 rounded-full bg-brandDarkGreen/5 filter blur-[120px] pointer-events-none"></div>

  <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 w-full relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1fr] gap-12 lg:gap-16 items-center">
      
      <!-- LEFT SIDE: Hero Description -->
      <div class="space-y-6 text-left w-full overflow-visible">
        <h1 class="text-4xl sm:text-6xl lg:text-[76px] xl:text-[88px] font-extrabold tracking-tight leading-[1.08] font-['Outfit'] w-full px-2 py-1 overflow-visible" data-cms-key="hero_title" data-cms-value="<?php echo htmlspecialchars($hero_title); ?>">
          <?php
            $title_html = htmlspecialchars($hero_title);
            $title_html = str_ireplace("MAKERS", "<span class='text-brandGreen text-gradient'>MAKERS</span>", $title_html);
            $title_html = str_ireplace("TOMORROW", "<span class='text-brandGreen text-gradient'>TOMORROW</span>", $title_html);
            echo $title_html;
          ?>
        </h1>

        <p class="text-gray-400 text-base sm:text-lg leading-relaxed max-w-2xl" data-cms-key="hero_description">
          <?php echo htmlspecialchars($hero_description); ?>
        </p>

        <div class="flex flex-wrap items-center gap-4 pt-2">
          <a href="/events.php" class="px-6 py-3.5 rounded-xl font-bold bg-brandGreen text-brandBlack hover:bg-brandDarkGreen hover:-translate-y-0.5 shadow-lg shadow-brandGreen/10 hover:shadow-brandGreen/20 transition-all duration-300 flex items-center gap-2 text-sm">
            Explore Our Space <i class="fa-solid fa-arrow-right"></i>
          </a>
          <a href="/get-involved.php" class="px-6 py-3.5 rounded-xl font-bold bg-brandDarkGray border border-white/10 hover:bg-white/5 hover:border-white/20 transition-all duration-300 text-sm">
            Get Involved
          </a>
        </div>
      </div>

      <!-- RIGHT SIDE: Premium Autoslideshow -->
      <div class="w-full">
        <div class="relative w-full aspect-[1.15] hero-image-container overflow-hidden group">
          <div class="absolute inset-0 bg-[#090909]">
            <?php foreach ($slides as $index => $slide): ?>
              <div class="absolute inset-0 transition-all duration-1000 ease-in-out slide-container <?php echo $index === 0 ? 'slide-active z-10' : 'slide-inactive z-0'; ?>" id="hero_slide_<?php echo $index; ?>">
                <img src="<?php echo htmlspecialchars(format_url($slide['image_url'])); ?>" class="w-full h-full object-cover zoom-image" alt="Yuvalay Slideshow Image">
                <div class="absolute bottom-6 left-6 right-6 z-20 p-5 rounded-2xl glass text-left shadow-lg border border-white/10">
                  <h3 class="text-white font-bold text-xl sm:text-2xl font-['Outfit'] mb-1.5"><?php echo htmlspecialchars($slide['title']); ?></h3>
                  <p class="text-gray-300 text-sm sm:text-base leading-normal"><?php echo htmlspecialchars($slide['subtitle'] ?? ''); ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <button onclick="prevHeroSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-brandGreen/80 border border-white/10 hover:border-brandGreen text-white hover:text-brandBlack flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 z-30">
            <i class="fa-solid fa-chevron-left text-sm"></i>
          </button>
          <button onclick="nextHeroSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-brandGreen/80 border border-white/10 hover:border-brandGreen text-white hover:text-brandBlack flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 z-30">
            <i class="fa-solid fa-chevron-right text-sm"></i>
          </button>

          <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2 z-30">
            <?php foreach ($slides as $index => $slide): ?>
              <button onclick="setHeroSlide(<?php echo $index; ?>)" class="w-2.5 h-2.5 rounded-full transition-all duration-300 hero-slide-dot <?php echo $index === 0 ? 'bg-brandGreen w-6' : 'bg-white/40 hover:bg-white/60'; ?>" id="hero_dot_<?php echo $index; ?>"></button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Upcoming Events & Workshops Section -->
<section class="py-20 bg-[#0a0a0a] border-t border-white/5 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Section Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 mb-12">
      <div class="text-left space-y-3">
        <span class="text-xs font-bold tracking-widest text-[#8DC63F] uppercase">JOIN A SESSION</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit']">Upcoming Workshop &amp; Event</h2>
        <p class="text-gray-400 text-sm leading-relaxed">Reserve your seat for the next hands-on hardware bootcamp led by industry experts.</p>
      </div>
      <a href="/events.php" class="shrink-0 px-5 py-2.5 bg-white/5 hover:bg-white/10 border border-white/10 text-white rounded-xl font-bold text-xs flex items-center gap-2 transition-all">
        View All Events <i class="fa-solid fa-angle-right"></i>
      </a>
    </div>

    <?php if (!empty($upcoming_events)): ?>
      <?php $evt = $upcoming_events[0]; ?>
      <?php
        $evt_location = $evt['location'] ?? $evt['venue'] ?? 'Yuvalay MakerSpace';
        $evt_price_raw = $evt['price'] ?? null;
        $evt_price_display = empty($evt_price_raw) || $evt_price_raw == '0' || strtolower($evt_price_raw) === 'free' ? 'FREE' : htmlspecialchars($evt_price_raw);
        $evt_banner = $evt['banner_image'] ?? $evt['image_url'] ?? 'https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?auto=format&fit=crop&w=1200&q=80';
        $evt_time_raw = $evt['event_time'] ?? $evt['time'] ?? '10:00:00';
      ?>
      <!-- Single Event Card - Wide horizontal layout -->
      <div class="glass rounded-3xl border border-white/8 overflow-hidden group hover:border-[#8DC63F]/30 transition-all duration-500 shadow-2xl p-6 lg:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <!-- Image Side -->
          <div class="lg:col-span-5 relative overflow-hidden w-full aspect-video rounded-2xl border border-white/5">
            <img src="<?php echo htmlspecialchars($evt_banner); ?>" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                 alt="Event Banner">
            <!-- Category Badge -->
            <span class="absolute top-4 left-4 text-[10px] font-extrabold uppercase px-3 py-1.5 rounded-lg bg-[#8DC63F] text-[#0a0a0a] shadow-lg">
              <?php echo htmlspecialchars($evt['category'] ?? 'Event'); ?>
            </span>
          </div>
          <!-- Content Side -->
          <div class="lg:col-span-7 flex flex-col justify-between gap-6">
            <div class="space-y-5">
              <!-- Meta row -->
              <div class="flex flex-wrap items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5 text-[#8DC63F] font-semibold">
                  <i class="fa-regular fa-calendar"></i>
                  <?php echo date('l, F j, Y', strtotime($evt['event_date'])); ?>
                </span>
                <span class="flex items-center gap-1.5 text-gray-400">
                  <i class="fa-regular fa-clock text-[#8DC63F]"></i>
                  <?php echo date('h:i A', strtotime($evt_time_raw)); ?>
                </span>
                <span class="flex items-center gap-1.5 text-gray-400">
                  <i class="fa-solid fa-location-dot text-[#8DC63F]"></i>
                  <?php echo htmlspecialchars($evt_location); ?>
                </span>
              </div>
              <!-- Title -->
              <h3 class="text-2xl sm:text-3xl font-extrabold font-['Outfit'] text-white group-hover:text-[#8DC63F] transition-colors leading-tight">
                <?php echo htmlspecialchars($evt['title']); ?>
              </h3>
              <!-- Description if available -->
              <?php if (!empty($evt['description'])): ?>
                <p class="text-gray-400 text-sm leading-relaxed line-clamp-3">
                  <?php echo htmlspecialchars($evt['description']); ?>
                </p>
              <?php else: ?>
                <p class="text-gray-400 text-sm leading-relaxed">
                  Join this exclusive hands-on session with expert mentors. Limited seats available — register now to secure your spot.
                </p>
              <?php endif; ?>
            </div>
            <!-- Footer Row -->
            <div class="flex flex-wrap items-center justify-between gap-4 pt-5 border-t border-white/8">
              <div class="flex items-center gap-6">
                <div class="text-center">
                  <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-0.5">Available Seats</p>
                  <p class="text-2xl font-extrabold text-white font-['Outfit']"><?php echo (int)($evt['available_seats'] ?? 0); ?></p>
                </div>
                <div class="w-px h-10 bg-white/10"></div>
                <div class="text-center">
                  <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-0.5">Entry</p>
                  <p class="text-2xl font-extrabold text-[#8DC63F] font-['Outfit']"><?php echo $evt_price_display; ?></p>
                </div>
              </div>
              <a href="/events.php?id=<?php echo (int)($evt['id'] ?? 0); ?>" 
                 class="inline-flex items-center gap-2 px-7 py-3 rounded-xl bg-[#8DC63F] text-[#0a0a0a] font-bold text-sm hover:bg-[#73a11c] transition-all shadow-lg shadow-[#8DC63F]/20 hover:shadow-[#8DC63F]/30 hover:-translate-y-0.5">
                Book Your Seat <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php else: ?>
      <!-- No Upcoming Events State -->
      <div class="glass rounded-3xl border border-white/8 p-12 text-center space-y-4">
        <div class="w-16 h-16 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto">
          <i class="fa-regular fa-calendar-xmark text-2xl text-gray-500"></i>
        </div>
        <h3 class="text-xl font-bold text-white font-['Outfit']">No upcoming events currently scheduled.</h3>
        <p class="text-gray-400 text-sm max-w-md mx-auto">Check back soon — new workshops and events are being planned. Visit the full events page for the latest schedule.</p>
        <a href="/events.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-white/10 text-white text-sm font-bold hover:bg-white/5 transition-all mt-2">
          Browse Events <i class="fa-solid fa-angle-right"></i>
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>


<!-- Stats counters Section -->
<section class="py-16 bg-[#0c0c0c] border-y border-white/5 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
      
      <!-- Members Card -->
      <div class="glass p-6 sm:p-8 rounded-2xl border border-white/5 hover:border-brandGreen/20 text-center relative overflow-hidden group stats-editable-card">
        <div class="w-12 h-12 rounded-xl bg-brandGreen/10 flex items-center justify-center mx-auto mb-4 text-brandGreen">
          <i class="fa-solid fa-users text-lg"></i>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white flex items-center justify-center">
          <span class="count-value" data-target="<?php echo htmlspecialchars(getSetting('stats_members_count', '500')); ?>" data-cms-key="stats_members_count"><?php echo htmlspecialchars(getSetting('stats_members_count', '500')); ?></span>+
        </div>
        <p class="text-xs sm:text-sm font-semibold tracking-wider text-gray-500 uppercase mt-2" data-cms-key="stats_members_label"><?php echo htmlspecialchars(getSetting('stats_members_label', 'Community Members')); ?></p>
      </div>

      <!-- Tools Card -->
      <div class="glass p-6 sm:p-8 rounded-2xl border border-white/5 hover:border-brandGreen/20 text-center relative overflow-hidden group stats-editable-card">
        <div class="w-12 h-12 rounded-xl bg-brandGreen/10 flex items-center justify-center mx-auto mb-4 text-brandGreen">
          <i class="fa-solid fa-screwdriver-wrench text-lg"></i>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white flex items-center justify-center">
          <span class="count-value" data-target="<?php echo htmlspecialchars(getSetting('stats_tools_count', '100')); ?>" data-cms-key="stats_tools_count"><?php echo htmlspecialchars(getSetting('stats_tools_count', '100')); ?></span>+
        </div>
        <p class="text-xs sm:text-sm font-semibold tracking-wider text-gray-500 uppercase mt-2" data-cms-key="stats_tools_label"><?php echo htmlspecialchars(getSetting('stats_tools_label', 'Tools & Equipment')); ?></p>
      </div>

      <!-- Events Card -->
      <div class="glass p-6 sm:p-8 rounded-2xl border border-white/5 hover:border-brandGreen/20 text-center relative overflow-hidden group stats-editable-card">
        <div class="w-12 h-12 rounded-xl bg-brandGreen/10 flex items-center justify-center mx-auto mb-4 text-brandGreen">
          <i class="fa-solid fa-calendar-check text-lg"></i>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white flex items-center justify-center">
          <span class="count-value" data-target="<?php echo htmlspecialchars(getSetting('stats_events_count', '50')); ?>" data-cms-key="stats_events_count"><?php echo htmlspecialchars(getSetting('stats_events_count', '50')); ?></span>+
        </div>
        <p class="text-xs sm:text-sm font-semibold tracking-wider text-gray-500 uppercase mt-2" data-cms-key="stats_events_label"><?php echo htmlspecialchars(getSetting('stats_events_label', 'Events & Workshops')); ?></p>
      </div>

      <!-- Volunteers Card -->
      <div class="glass p-6 sm:p-8 rounded-2xl border border-white/5 hover:border-brandGreen/20 text-center relative overflow-hidden group stats-editable-card">
        <div class="w-12 h-12 rounded-xl bg-brandGreen/10 flex items-center justify-center mx-auto mb-4 text-brandGreen">
          <i class="fa-solid fa-handshake text-lg"></i>
        </div>
        <div class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white flex items-center justify-center">
          <span class="count-value" data-target="<?php echo htmlspecialchars(getSetting('stats_volunteers_count', '20')); ?>" data-cms-key="stats_volunteers_count"><?php echo htmlspecialchars(getSetting('stats_volunteers_count', '20')); ?></span>+
        </div>
        <p class="text-xs sm:text-sm font-semibold tracking-wider text-gray-500 uppercase mt-2" data-cms-key="stats_volunteers_label"><?php echo htmlspecialchars(getSetting('stats_volunteers_label', 'Active Volunteers')); ?></p>
      </div>

    </div>
  </div>
</section>







<!-- Recent Projects / Maker Showcase Section -->
<section class="py-24 relative" style="background-color:#ffffff; border-top: 1px solid rgba(0,0,0,0.07);">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
    <div class="text-center max-w-3xl mx-auto space-y-4">
      <span class="text-xs font-bold tracking-widest uppercase" style="color:#8DC63F;" data-cms-key="projects_section_subtitle"><?php echo htmlspecialchars(getSetting('projects_section_subtitle', 'INNOVATION LOGS')); ?></span>
      <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit']" style="color:#111111;" data-cms-key="projects_section_title"><?php echo htmlspecialchars(getSetting('projects_section_title', 'Developed in the Space')); ?></h2>
      <p class="text-sm sm:text-base leading-relaxed" style="color:#4B5563;" data-cms-key="projects_section_desc"><?php echo htmlspecialchars(getSetting('projects_section_desc', 'Take a look at recent hardware assemblies, IoT modules, and robotic nodes built by our active community members.')); ?></p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Card 1 -->
        <div class="rounded-3xl overflow-hidden flex flex-col justify-between group transition-all duration-300 text-left" style="background:#ffffff; border:1px solid rgba(0,0,0,0.08); box-shadow: 0 2px 16px rgba(0,0,0,0.06);">
          <div class="aspect-video w-full overflow-hidden relative" style="background:#f3f4f6;">
            <img src="<?php echo htmlspecialchars(format_url(getSetting('project_1_image', 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=600&q=80'))); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Project Image" data-cms-key="project_1_image" data-cms-value="<?php echo htmlspecialchars(getSetting('project_1_image', 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=600&q=80')); ?>">
            <span class="absolute top-4 left-4 text-[10px] font-extrabold uppercase px-2.5 py-1 rounded" style="background:rgba(141,198,63,0.15); color:#6DA52A; border:1px solid rgba(141,198,63,0.3);" data-cms-key="project_1_tag"><?php echo htmlspecialchars(getSetting('project_1_tag', 'Agriculture IoT')); ?></span>
          </div>
          <div class="p-6 space-y-3 flex-grow flex flex-col justify-between">
            <div class="space-y-2">
              <h3 class="font-bold text-base sm:text-lg font-['Outfit'] transition-colors" style="color:#111111;" data-cms-key="project_1_title"><?php echo htmlspecialchars(getSetting('project_1_title', 'Smart Solar Irrigation Controller')); ?></h3>
              <p class="text-xs sm:text-sm leading-relaxed" style="color:#4B5563;" data-cms-key="project_1_desc"><?php echo htmlspecialchars(getSetting('project_1_desc', 'An IoT-enabled feedback system that regulates water pumps based on real-time soil moisture telemetry and weather forecasts.')); ?></p>
            </div>
            <div class="pt-4 mt-4 flex items-center justify-between" style="border-top:1px solid rgba(0,0,0,0.07);">
              <span class="text-[11px] font-medium" style="color:#6B7280;">By: <span style="color:#374151; font-weight:600;" data-cms-key="project_1_creator"><?php echo htmlspecialchars(getSetting('project_1_creator', 'Rohan Sharma, Student Member')); ?></span></span>
              <a href="/community.php" class="text-xs font-bold flex items-center gap-1 hover:underline" style="color:#8DC63F;">Details <i class="fa-solid fa-chevron-right text-[10px]"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="rounded-3xl overflow-hidden flex flex-col justify-between group transition-all duration-300 text-left" style="background:#ffffff; border:1px solid rgba(0,0,0,0.08); box-shadow: 0 2px 16px rgba(0,0,0,0.06);">
          <div class="aspect-video w-full overflow-hidden relative" style="background:#f3f4f6;">
            <img src="<?php echo htmlspecialchars(format_url(getSetting('project_2_image', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80'))); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Project Image" data-cms-key="project_2_image" data-cms-value="<?php echo htmlspecialchars(getSetting('project_2_image', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80')); ?>">
            <span class="absolute top-4 left-4 text-[10px] font-extrabold uppercase px-2.5 py-1 rounded" style="background:rgba(141,198,63,0.15); color:#6DA52A; border:1px solid rgba(141,198,63,0.3);" data-cms-key="project_2_tag"><?php echo htmlspecialchars(getSetting('project_2_tag', 'Robotics')); ?></span>
          </div>
          <div class="p-6 space-y-3 flex-grow flex flex-col justify-between">
            <div class="space-y-2">
              <h3 class="font-bold text-base sm:text-lg font-['Outfit'] transition-colors" style="color:#111111;" data-cms-key="project_2_title"><?php echo htmlspecialchars(getSetting('project_2_title', 'Closed-Loop Desktop CNC Router')); ?></h3>
              <p class="text-xs sm:text-sm leading-relaxed" style="color:#4B5563;" data-cms-key="project_2_desc"><?php echo htmlspecialchars(getSetting('project_2_desc', 'Built with high-resolution magnetic encoders, this router detects and corrects missed steps in real-time under high torque.')); ?></p>
            </div>
            <div class="pt-4 mt-4 flex items-center justify-between" style="border-top:1px solid rgba(0,0,0,0.07);">
              <span class="text-[11px] font-medium" style="color:#6B7280;">By: <span style="color:#374151; font-weight:600;" data-cms-key="project_2_creator"><?php echo htmlspecialchars(getSetting('project_2_creator', 'Elena Geller, Workstation Member')); ?></span></span>
              <a href="/community.php" class="text-xs font-bold flex items-center gap-1 hover:underline" style="color:#8DC63F;">Details <i class="fa-solid fa-chevron-right text-[10px]"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="rounded-3xl overflow-hidden flex flex-col justify-between group transition-all duration-300 text-left" style="background:#ffffff; border:1px solid rgba(0,0,0,0.08); box-shadow: 0 2px 16px rgba(0,0,0,0.06);">
          <div class="aspect-video w-full overflow-hidden relative" style="background:#f3f4f6;">
            <img src="<?php echo htmlspecialchars(format_url(getSetting('project_3_image', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=600&q=80'))); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Project Image" data-cms-key="project_3_image" data-cms-value="<?php echo htmlspecialchars(getSetting('project_3_image', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=600&q=80')); ?>">
            <span class="absolute top-4 left-4 text-[10px] font-extrabold uppercase px-2.5 py-1 rounded" style="background:rgba(141,198,63,0.15); color:#6DA52A; border:1px solid rgba(141,198,63,0.3);" data-cms-key="project_3_tag"><?php echo htmlspecialchars(getSetting('project_3_tag', 'Healthcare')); ?></span>
          </div>
          <div class="p-6 space-y-3 flex-grow flex flex-col justify-between">
            <div class="space-y-2">
              <h3 class="font-bold text-base sm:text-lg font-['Outfit'] transition-colors" style="color:#111111;" data-cms-key="project_3_title"><?php echo htmlspecialchars(getSetting('project_3_title', 'Haptic Feedback Rehabilitation Glove')); ?></h3>
              <p class="text-xs sm:text-sm leading-relaxed" style="color:#4B5563;" data-cms-key="project_3_desc"><?php echo htmlspecialchars(getSetting('project_3_desc', 'A custom flex-sensor glove utilizing micro-vibration motors to help stroke patients regain motor controls through simulated VR tasks.')); ?></p>
            </div>
            <div class="pt-4 mt-4 flex items-center justify-between" style="border-top:1px solid rgba(0,0,0,0.07);">
              <span class="text-[11px] font-medium" style="color:#6B7280;">By: <span style="color:#374151; font-weight:600;" data-cms-key="project_3_creator"><?php echo htmlspecialchars(getSetting('project_3_creator', 'Dr. Vikram Patel, Pro Member')); ?></span></span>
              <a href="/community.php" class="text-xs font-bold flex items-center gap-1 hover:underline" style="color:#8DC63F;">Details <i class="fa-solid fa-chevron-right text-[10px]"></i></a>
            </div>
          </div>
        </div>
    </div>
  </div>
</section>



<!-- Contribute Section -->
<section class="py-16 bg-brandBlack border-t border-white/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 rounded-3xl overflow-hidden border border-white/8 shadow-2xl">

      <!-- Left: Image -->
      <div class="relative h-64 lg:h-auto min-h-[280px] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1565688534245-05d6b5be184a?auto=format&fit=crop&w=900&q=80"
             alt="Makers working at Yuvalay MakerSpace"
             class="w-full h-full object-cover">
        <div class="absolute inset-0" style="background:linear-gradient(to right, transparent 60%, #0a0a0a);"></div>
      </div>

      <!-- Right: Tabbed content -->
      <div class="glass p-8 sm:p-10 flex flex-col justify-center space-y-5">

        <!-- Tab buttons -->
        <div class="flex gap-1 border-b border-white/10 pb-0 -mb-px">
          <button id="ctab-contribute"
                  onclick="switchContribTab('contribute')"
                  class="px-5 py-2.5 text-sm font-bold border-b-2 border-brandGreen text-white transition-all">
            Contribute
          </button>
          <button id="ctab-donate"
                  onclick="switchContribTab('donate')"
                  class="px-5 py-2.5 text-sm font-bold border-b-2 border-transparent text-gray-400 hover:text-white transition-all">
            Donate
          </button>
        </div>

        <!-- Tab: Contribute -->
        <div id="cpanel-contribute" class="space-y-4">
          <p class="text-gray-400 text-sm leading-relaxed">
            Without volunteers, Yuvalay MakerSpace wouldn't be able to function. Please help us by <strong class="text-white">teaching workshops</strong>, <strong class="text-white">donating equipment</strong>, organizing events, or assisting with general upkeep of the space.
          </p>
          <a href="/contribute.php"
             class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-brandGreen text-[#0a0a0a] font-bold text-sm hover:bg-brandDarkGreen transition-all shadow-lg shadow-brandGreen/20 hover:-translate-y-0.5">
            Learn More <i class="fa-solid fa-arrow-right text-xs"></i>
          </a>
        </div>

        <!-- Tab: Donate -->
        <div id="cpanel-donate" class="space-y-4 hidden">
          <p class="text-gray-400 text-sm leading-relaxed">
            Your tax-deductible contributions help keep Yuvalay MakerSpace running. Donate tools, machinery, components, or resources. If you would like to receive a <strong class="text-white">Letter of Acknowledgement</strong>, please contact us at
            <a href="mailto:info@yuvalaymakerspace.org" class="text-brandGreen hover:underline">info@yuvalaymakerspace.org</a>.
          </p>
          <div class="flex flex-wrap gap-3">
            <a href="/contribute.php#donate"
               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-brandGreen text-[#0a0a0a] font-bold text-sm hover:bg-brandDarkGreen transition-all shadow-lg shadow-brandGreen/20 hover:-translate-y-0.5">
              <i class="fa-solid fa-box-open text-xs"></i> Donate Resources
            </a>
            <a href="/contact.php?subject=Financial+Contribution"
               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-sm transition-all hover:-translate-y-0.5">
              <i class="fa-solid fa-envelope text-xs"></i> Contact Us
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<script>
function switchContribTab(tab) {
  ['contribute','donate'].forEach(t => {
    document.getElementById('cpanel-' + t).classList.toggle('hidden', t !== tab);
    const btn = document.getElementById('ctab-' + t);
    btn.classList.toggle('border-brandGreen', t === tab);
    btn.classList.toggle('text-white', t === tab);
    btn.classList.toggle('border-transparent', t !== tab);
    btn.classList.toggle('text-gray-400', t !== tab);
  });
}
</script>

<!-- Page Builder Custom Blocks -->
<?php
try {
    $stmt = $conn->prepare("SELECT * FROM page_blocks WHERE page_name = 'home' AND is_active = 1 ORDER BY display_order ASC");
    $stmt->execute();
    $custom_blocks = $stmt->fetchAll();
    foreach ($custom_blocks as $block) {
        $content = json_decode($block['block_content'], true) ?: [];
        $type = $block['block_type'];
        $title = $block['block_title'];
        
        if ($type === 'rich_text') {
            ?>
            <section class="py-20 bg-brandBlack">
              <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
                <?php if (!empty($title)): ?>
                  <h2 class="text-3xl font-extrabold font-['Outfit']"><?php echo htmlspecialchars($title); ?></h2>
                <?php endif; ?>
                <div class="text-gray-400 leading-relaxed text-sm sm:text-base">
                  <?php echo $content['html'] ?? ''; ?>
                </div>
              </div>
            </section>
            <?php
        } elseif ($type === 'text_image') {
            $is_right = ($content['image_align'] ?? 'right') === 'right';
            ?>
            <section class="py-20 bg-brandBlack border-t border-white/5">
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                  <div class="lg:col-span-7 space-y-6 text-left <?php echo !$is_right ? 'lg:order-2' : ''; ?>">
                    <?php if (!empty($title)): ?>
                      <h2 class="text-3xl font-extrabold font-['Outfit']"><?php echo htmlspecialchars($title); ?></h2>
                    <?php endif; ?>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
                      <?php echo htmlspecialchars($content['text'] ?? ''); ?>
                    </p>
                    <?php if (!empty($content['btn_text'])): ?>
                      <div class="pt-2">
                        <a href="<?php echo htmlspecialchars($content['btn_link'] ?? '#'); ?>" class="inline-block px-5 py-2.5 bg-brandGreen text-brandBlack font-bold text-xs rounded-xl hover:bg-brandDarkGreen transition-all">
                          <?php echo htmlspecialchars($content['btn_text']); ?>
                        </a>
                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="lg:col-span-5 <?php echo !$is_right ? 'lg:order-1' : ''; ?>">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border border-white/5 aspect-video">
                      <img src="<?php echo htmlspecialchars($content['image_url'] ?? 'https://placehold.co/600x400'); ?>" class="w-full h-full object-cover">
                    </div>
                  </div>
                </div>
              </div>
            </section>
            <?php
        } elseif ($type === 'features_grid') {
            $cards = $content['cards'] ?? [];
            ?>
            <section class="py-20 bg-[#0c0c0c] border-y border-white/5">
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <?php if (!empty($title)): ?>
                  <div class="text-center max-w-xl mx-auto">
                    <h2 class="text-3xl font-extrabold font-['Outfit']"><?php echo htmlspecialchars($title); ?></h2>
                  </div>
                <?php endif; ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <?php foreach ($cards as $c): ?>
                    <div class="glass p-8 rounded-3xl border border-white/5 space-y-4 text-left">
                      <div class="w-10 h-10 rounded-lg bg-brandGreen/10 border border-brandGreen/25 text-brandGreen flex items-center justify-center">
                        <i class="<?php echo htmlspecialchars($c['icon'] ?? 'fa-solid fa-cube'); ?> text-lg"></i>
                      </div>
                      <h3 class="text-base font-bold text-white font-['Outfit']"><?php echo htmlspecialchars($c['title'] ?? 'Feature'); ?></h3>
                      <p class="text-gray-500 text-xs sm:text-sm leading-normal"><?php echo htmlspecialchars($c['desc'] ?? ''); ?></p>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </section>
            <?php
        } elseif ($type === 'cta_banner') {
            ?>
            <section class="py-20 bg-brandBlack">
              <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="glass border border-white/10 p-8 sm:p-12 rounded-[32px] space-y-6 shadow-2xl relative overflow-hidden">
                  <?php if (!empty($title)): ?>
                    <h2 class="text-2xl sm:text-4xl font-extrabold font-['Outfit']"><?php echo htmlspecialchars($title); ?></h2>
                  <?php endif; ?>
                  <p class="text-gray-400 text-sm sm:text-base leading-relaxed max-w-xl mx-auto">
                    <?php echo htmlspecialchars($content['text'] ?? ''); ?>
                  </p>
                  <?php if (!empty($content['btn_text'])): ?>
                    <div class="pt-2">
                      <a href="<?php echo htmlspecialchars($content['btn_link'] ?? '#'); ?>" class="px-6 py-3 bg-brandGreen text-brandBlack font-bold text-sm rounded-xl hover:bg-brandDarkGreen transition-all">
                        <?php echo htmlspecialchars($content['btn_text']); ?>
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </section>
            <?php
        }
    }
} catch (Exception $e) {}
?>

<!-- Call to Action Section -->
<section class="py-24 bg-[#090909] border-t border-white/5 relative">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <div class="glass border border-white/10 p-10 sm:p-16 rounded-[40px] space-y-6 shadow-2xl relative overflow-hidden">
      <div class="absolute -top-1/2 -left-1/2 w-full h-full bg-brandGreen/5 filter blur-[60px] pointer-events-none"></div>
      
      <span class="text-xs font-bold tracking-widest text-[#8DC63F] uppercase" data-cms-key="cta_tag"><?php echo htmlspecialchars(getSetting('cta_tag', 'JOIN THE COMMUNITY')); ?></span>
      <h2 class="text-3xl sm:text-5xl font-extrabold font-['Outfit'] tracking-tight" data-cms-key="cta_title"><?php echo htmlspecialchars(getSetting('cta_title', 'Ready to build your first hardware prototype?')); ?></h2>
      <p class="text-gray-400 text-sm sm:text-base leading-relaxed max-w-xl mx-auto" data-cms-key="cta_desc">
        <?php echo htmlspecialchars(getSetting('cta_desc', 'Join as a member today to access equipment, register for certification training programs, and seek expert PCBs and embedded systems reviews.')); ?>
      </p>
      <div class="pt-4 flex flex-wrap justify-center gap-4">
        <a href="<?php echo htmlspecialchars(getSetting('cta_btn1_link', '/membership.php')); ?>" class="px-7 py-4 rounded-xl font-bold bg-[#8DC63F] text-brandBlack hover:bg-[#73a11c] transition-all shadow-lg shadow-[#8DC63F]/10 hover:shadow-[#8DC63F]/20 hover:-translate-y-0.5 text-sm" data-cms-key="cta_btn1_text"><?php echo htmlspecialchars(getSetting('cta_btn1_text', 'Become a Member')); ?></a>
        <a href="<?php echo htmlspecialchars(getSetting('cta_btn2_link', '/contact.php')); ?>" class="px-7 py-4 rounded-xl font-bold bg-transparent border border-white/10 hover:bg-white/5 hover:border-white/20 transition-all text-sm" data-cms-key="cta_btn2_text"><?php echo htmlspecialchars(getSetting('cta_btn2_text', 'Schedule a Visit')); ?></a>
      </div>
    </div>
  </div>
</section>

<!-- Home Page Slideshow Controller Script -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll(".slide-container");
    const dots = document.querySelectorAll(".hero-slide-dot");
    const totalSlides = slides.length;
    let slideInterval;

    function showSlide(index) {
        if (totalSlides === 0) return;
        
        if (index >= totalSlides) currentSlide = 0;
        else if (index < 0) currentSlide = totalSlides - 1;
        else currentSlide = index;

        slides.forEach((slide, i) => {
            if (i === currentSlide) {
                slide.classList.remove("slide-inactive", "z-0");
                slide.classList.add("slide-active", "z-10");
            } else {
                slide.classList.remove("slide-active", "z-10");
                slide.classList.add("slide-inactive", "z-0");
            }
        });

        dots.forEach((dot, i) => {
            if (i === currentSlide) {
                dot.classList.add("bg-brandGreen", "w-6");
                dot.classList.remove("bg-white/40");
            } else {
                dot.classList.remove("bg-brandGreen", "w-6");
                dot.classList.add("bg-white/40");
            }
        });
    }

    function nextHeroSlide() {
        showSlide(currentSlide + 1);
        resetSlideInterval();
    }

    function prevHeroSlide() {
        showSlide(currentSlide - 1);
        resetSlideInterval();
    }

    function setHeroSlide(index) {
        showSlide(index);
        resetSlideInterval();
    }

    function startSlideInterval() {
        slideInterval = setInterval(() => {
            showSlide(currentSlide + 1);
        }, 4000);
    }

    function resetSlideInterval() {
        clearInterval(slideInterval);
        startSlideInterval();
    }

    startSlideInterval();

    // GSAP Scroll Counter Animation
    gsap.utils.toArray('.count-value').forEach(counter => {
        const target = parseFloat(counter.getAttribute('data-target'));
        gsap.to(counter, {
            innerText: target,
            duration: 1.8,
            snap: { innerText: 1 },
            scrollTrigger: {
                trigger: counter,
                start: 'top 90%',
                toggleActions: 'play none none none'
            }
        });
    });
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
