<?php
/**
 * Makers Community Section & Department Collaboration Portal
 */
require_once __DIR__ . '/includes/header.php';

$posts = [];
$groups = [];

$departments = [
    'Computer Engineering' => 'fa-laptop-code',
    'Mechanical Engineering' => 'fa-gears',
    'Electrical Engineering' => 'fa-bolt-lightning',
    'Civil Engineering' => 'fa-trowel-bricks',
    'Electronics' => 'fa-microchip',
    'Design/UI-UX' => 'fa-palette'
];

if ($conn) {
    try {
        // Fetch community posts
        $stmt = $conn->prepare("SELECT p.*, u.name as user_name FROM community_posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
        $stmt->execute();
        $posts = $stmt->fetchAll();

        // Fetch project groups
        $stmt = $conn->prepare("SELECT g.*, u.name as owner_name FROM project_groups g JOIN users u ON g.created_by = u.id ORDER BY g.created_at DESC");
        $stmt->execute();
        $groups = $stmt->fetchAll();
    } catch (Exception $e) {}
}

// Fallback placeholds if empty
if (empty($posts)) {
    $posts = [
        [
            'id' => 1,
            'title' => 'Calibrating PID controls on CNC Router stepper motor',
            'content' => 'We are having trouble keeping the Z-axis consistent during 3D carvings. The motor gets hot and drifts by ~1.2mm over a 30-min routing session. Looking for someone with mechanical/electronics experience to review our current setup.',
            'department' => 'Mechanical Engineering',
            'type' => 'problem',
            'user_name' => 'Aarav Mehta',
            'created_at' => '2026-06-20 14:32:00'
        ],
        [
            'id' => 2,
            'title' => 'Web App for monitoring agricultural IoT node grids',
            'content' => 'I have built a mesh network of Arduino soil moisture and solar charge sensors. Now looking for a Computer Engineering student to help build a React/Tailwind frontend telemetry dashboard.',
            'department' => 'Computer Engineering',
            'type' => 'collaboration',
            'user_name' => 'Sneha Patel',
            'created_at' => '2026-06-22 09:15:00'
        ]
    ];
}

if (empty($groups)) {
    $groups = [
        [
            'id' => 1,
            'title' => 'Autonomous Robo-Cleaner Team',
            'description' => 'A multi-disciplinary group designing a smart floor sweeping bot integrating lidar, Arduino, and custom fiberglass casing.',
            'department' => 'Robotics',
            'owner_name' => 'Dev Shah',
            'created_at' => '2026-06-15'
        ],
        [
            'id' => 2,
            'title' => 'Smart Solar Grid Prototyping',
            'description' => 'Working on automated solar trackers with feedback telemetry using ESP32. Collaborating on code and schematic designs.',
            'department' => 'Electrical Engineering',
            'owner_name' => 'Ishita Vyas',
            'created_at' => '2026-06-18'
        ]
    ];
}
?>

<!-- Hero Banner -->
<section class="relative py-20 overflow-hidden" style="background-color:#f0fdf4; border-bottom:1px solid rgba(141,198,63,0.15);">
  <div class="absolute top-0 right-0 w-80 h-80 rounded-full pointer-events-none" style="background:radial-gradient(circle,rgba(141,198,63,0.12) 0%,transparent 70%);"></div>
  <div class="absolute bottom-0 left-0 w-60 h-60 rounded-full pointer-events-none" style="background:radial-gradient(circle,rgba(141,198,63,0.07) 0%,transparent 70%);"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full mb-2" style="border:1px solid rgba(141,198,63,0.35); background:rgba(141,198,63,0.1);">
      <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background:#8DC63F;"></span>
      <span class="text-[11px] font-bold tracking-widest uppercase" style="color:#8DC63F;">Maker Community</span>
    </div>
    <h1 class="text-4xl sm:text-5xl font-extrabold font-['Outfit'] tracking-tight" style="color:#111111;">Department Collaboration Portal</h1>
    <p class="text-sm sm:text-base max-w-xl mx-auto" style="color:#4B5563;">
      Team up across disciplines to solve real-world problems. Share ideas, request teammates, and build groups.
    </p>
  </div>
</section>

<!-- Main Page Body -->
<section class="py-16" style="background-color:#ffffff;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

    <!-- 1. Department Cards -->
    <div class="space-y-6">
      <div class="text-left pl-4" style="border-left:4px solid #8DC63F;">
        <h2 class="text-xl font-bold font-['Outfit']" style="color:#111111;">Collaboration Departments</h2>
        <p class="text-xs mt-0.5" style="color:#6B7280;">Explore active challenges and groups sorted by academic channels.</p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
        <?php foreach ($departments as $name => $icon): ?>
          <div class="rounded-2xl p-5 text-center flex flex-col items-center justify-center gap-3 transition-all cursor-pointer hover:-translate-y-1" style="background:#ffffff; border:1px solid rgba(0,0,0,0.08); box-shadow:0 2px 12px rgba(0,0,0,0.05);" onmouseover="this.style.borderColor='rgba(141,198,63,0.4)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.08)'">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-lg" style="background:rgba(141,198,63,0.1); color:#6DA52A;">
              <i class="fa-solid <?php echo $icon; ?>"></i>
            </div>
            <span class="text-[10px] font-bold font-['Outfit']" style="color:#374151;"><?php echo htmlspecialchars($name); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- 2. Workflow Timeline -->
    <div class="rounded-[32px] p-8 sm:p-10 space-y-8" style="background:#f8f9fa; border:1px solid rgba(0,0,0,0.07);">
      <div class="text-center max-w-lg mx-auto space-y-2">
        <h3 class="text-xl font-extrabold font-['Outfit']" style="color:#111111;">Project Workflow</h3>
        <p class="text-xs" style="color:#6B7280;">How cross-department hardware engineering concepts scale up at Yuvalay MakerSpace.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-left relative">
        <div class="space-y-2">
          <div class="text-xs font-bold" style="color:#8DC63F;">STEP 01</div>
          <h4 class="font-bold text-sm" style="color:#111111;">Post a Problem / Idea</h4>
          <p class="text-xs" style="color:#6B7280;">Define your engineering challenge or hardware prototype concept in the community board.</p>
        </div>
        <div class="space-y-2">
          <div class="text-xs font-bold" style="color:#8DC63F;">STEP 02</div>
          <h4 class="font-bold text-sm" style="color:#111111;">Assemble a Teammate Grid</h4>
          <p class="text-xs" style="color:#6B7280;">Recruit members from electronics, design, coding, or machining channels to assist.</p>
        </div>
        <div class="space-y-2">
          <div class="text-xs font-bold" style="color:#8DC63F;">STEP 03</div>
          <h4 class="font-bold text-sm" style="color:#111111;">Register a Project Group</h4>
          <p class="text-xs" style="color:#6B7280;">Form a dedicated co-working team to get access to custom workspace dashboards and locks.</p>
        </div>
        <div class="space-y-2">
          <div class="text-xs font-bold" style="color:#8DC63F;">STEP 04</div>
          <h4 class="font-bold text-sm" style="color:#111111;">Calibrate &amp; Showcase</h4>
          <p class="text-xs" style="color:#6B7280;">Fabricate products, test circuits, and showcase working modules at Yuvalay MakerFest.</p>
        </div>
      </div>
    </div>

    <!-- 3. Collaboration Grid (Board & Project Groups) -->
    <div class="grid grid-cols-1 lg:grid-cols-[1.6fr_1.2fr] gap-12">

      <!-- LEFT side: Problems Board -->
      <div class="space-y-6">
        <div class="flex justify-between items-center">
          <div class="text-left pl-4" style="border-left:4px solid #8DC63F;">
            <h3 class="text-lg font-bold font-['Outfit']" style="color:#111111;">Community Board</h3>
            <p class="text-xs mt-0.5" style="color:#6B7280;">Problems posted by makers looking for solutions and teammates.</p>
          </div>
          <?php if ($is_logged_in): ?>
            <button onclick="openPostModal()" class="px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition-all" style="background:#f3f4f6; border:1px solid rgba(0,0,0,0.1); color:#111111;" onmouseover="this.style.background='rgba(141,198,63,0.1)'; this.style.borderColor='rgba(141,198,63,0.3)'; this.style.color='#6DA52A'" onmouseout="this.style.background='#f3f4f6'; this.style.borderColor='rgba(0,0,0,0.1)'; this.style.color='#111111'">
              <i class="fa-solid fa-plus text-[10px]"></i> Post Challenge
            </button>
          <?php endif; ?>
        </div>

        <div class="space-y-4">
          <?php foreach ($posts as $p): ?>
            <div class="p-6 rounded-2xl text-left space-y-3 transition-all" style="background:#ffffff; border:1px solid rgba(0,0,0,0.08); box-shadow:0 2px 12px rgba(0,0,0,0.05);">
              <div class="flex justify-between items-start flex-wrap gap-2">
                <div>
                  <span class="inline-block px-2.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider mb-2" style="background:rgba(141,198,63,0.1); border:1px solid rgba(141,198,63,0.25); color:#6DA52A;"><?php echo htmlspecialchars($p['department']); ?></span>
                  <h4 class="font-bold text-sm leading-snug" style="color:#111111;"><?php echo htmlspecialchars($p['title']); ?></h4>
                </div>
                <span class="text-[9px] font-mono" style="color:#9CA3AF;"><?php echo date('M d, h:i A', strtotime($p['created_at'])); ?></span>
              </div>
              <p class="text-xs leading-relaxed" style="color:#4B5563;"><?php echo htmlspecialchars($p['content']); ?></p>
              <div class="pt-3 flex justify-between items-center text-[10px]" style="border-top:1px solid rgba(0,0,0,0.07); color:#6B7280;">
                <span>Posted by: <strong style="color:#374151;"><?php echo htmlspecialchars($p['user_name']); ?></strong></span>
                <span class="capitalize px-2 py-0.5 rounded font-bold" style="background:rgba(141,198,63,0.08); color:#6DA52A; border:1px solid rgba(141,198,63,0.2);"><?php echo htmlspecialchars($p['type']); ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- RIGHT side: Active Project Groups -->
      <div class="space-y-6">
        <div class="flex justify-between items-center">
          <div class="text-left pl-4" style="border-left:4px solid #3B82F6;">
            <h3 class="text-lg font-bold font-['Outfit']" style="color:#111111;">Project Teams</h3>
            <p class="text-xs mt-0.5" style="color:#6B7280;">Active engineering teams working on prototypes.</p>
          </div>
          <?php if ($is_logged_in): ?>
            <button onclick="openGroupModal()" class="px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition-all" style="background:#f3f4f6; border:1px solid rgba(0,0,0,0.1); color:#111111;" onmouseover="this.style.background='rgba(59,130,246,0.08)'; this.style.borderColor='rgba(59,130,246,0.3)'; this.style.color='#3B82F6'" onmouseout="this.style.background='#f3f4f6'; this.style.borderColor='rgba(0,0,0,0.1)'; this.style.color='#111111'">
              <i class="fa-solid fa-people-group text-[10px]"></i> Create Group
            </button>
          <?php endif; ?>
        </div>

        <div class="space-y-4">
          <?php foreach ($groups as $g): ?>
            <div class="p-5 rounded-2xl text-left space-y-3 relative" style="background:#ffffff; border:1px solid rgba(0,0,0,0.08); box-shadow:0 2px 12px rgba(0,0,0,0.05);">
              <div class="flex justify-between items-start">
                <h4 class="font-bold text-sm leading-snug" style="color:#111111;"><?php echo htmlspecialchars($g['title']); ?></h4>
                <span class="px-2 py-0.5 text-[8px] font-bold uppercase rounded" style="background:rgba(59,130,246,0.08); border:1px solid rgba(59,130,246,0.2); color:#3B82F6;"><?php echo htmlspecialchars($g['department']); ?></span>
              </div>
              <p class="text-xs leading-relaxed" style="color:#4B5563;"><?php echo htmlspecialchars($g['description']); ?></p>
              <div class="pt-2 flex justify-between items-center text-[9px]" style="border-top:1px solid rgba(0,0,0,0.07); color:#6B7280;">
                <span>Lead: <strong style="color:#374151;"><?php echo htmlspecialchars($g['owner_name']); ?></strong></span>
                <button class="px-2.5 py-1 rounded font-bold text-[8px] transition-all" style="background:#f3f4f6; border:1px solid rgba(0,0,0,0.1); color:#374151;">Request Join</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- MODALS -->

<!-- Post Challenge Modal -->
<div id="postModal" class="fixed inset-0 bg-brandBlack/85 backdrop-blur-sm z-[99999] hidden flex items-center justify-center p-4">
  <div class="bg-brandDarkGray border border-white/10 w-full max-w-md rounded-[32px] overflow-hidden shadow-2xl">
    <div class="p-6 border-b border-white/5 bg-[#151515] flex justify-between items-center">
      <h3 class="font-extrabold text-lg text-white font-['Outfit']">Post a Challenge</h3>
      <button onclick="closePostModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    </div>
    <form id="postChallengeForm" onsubmit="submitChallenge(event)" class="p-6 space-y-4 text-sm text-left">
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Challenge Title</label>
        <input type="text" id="post_title" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="e.g. DRIFT in CNC Router Stepper Motor">
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Department</label>
        <select id="post_dept" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen">
          <?php foreach (array_keys($departments) as $dept): ?>
            <option value="<?php echo htmlspecialchars($dept); ?>"><?php echo htmlspecialchars($dept); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Type</label>
        <select id="post_type" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen">
          <option value="problem">Problem (Need help solving)</option>
          <option value="idea">Idea (Looking to bounce concepts)</option>
          <option value="collaboration">Teammates (Looking for recruits)</option>
        </select>
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Content / Description</label>
        <textarea id="post_content" required rows="4" class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="Describe the problem, tools required, or help needed..."></textarea>
      </div>
      <div class="pt-4 flex justify-end gap-3">
        <button type="button" onclick="closePostModal()" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 font-bold text-xs">Cancel</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brandGreen text-brandBlack font-extrabold text-xs shadow-lg shadow-brandGreen/10">Publish Challenge</button>
      </div>
    </form>
  </div>
</div>

<!-- Create Project Group Modal -->
<div id="groupModal" class="fixed inset-0 bg-brandBlack/85 backdrop-blur-sm z-[99999] hidden flex items-center justify-center p-4">
  <div class="bg-brandDarkGray border border-white/10 w-full max-w-md rounded-[32px] overflow-hidden shadow-2xl">
    <div class="p-6 border-b border-white/5 bg-[#151515] flex justify-between items-center">
      <h3 class="font-extrabold text-lg text-white font-['Outfit']">Create Project Group</h3>
      <button onclick="closeGroupModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    </div>
    <form id="projectGroupForm" onsubmit="submitGroup(event)" class="p-6 space-y-4 text-sm text-left">
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Group / Project Title</label>
        <input type="text" id="group_title" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="e.g. Smart Solar Grid tracker">
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Department Tag</label>
        <select id="group_dept" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen">
          <?php foreach (array_keys($departments) as $dept): ?>
            <option value="<?php echo htmlspecialchars($dept); ?>"><?php echo htmlspecialchars($dept); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Short Description</label>
        <textarea id="group_desc" required rows="3" class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="Describe the project goal, scope, and teammate target roles..."></textarea>
      </div>
      <div class="pt-4 flex justify-end gap-3">
        <button type="button" onclick="closeGroupModal()" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 font-bold text-xs">Cancel</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brandGreen text-brandBlack font-extrabold text-xs shadow-lg shadow-brandGreen/10">Assemble Group</button>
      </div>
    </form>
  </div>
</div>

<script>
    function openPostModal() {
        document.getElementById("postChallengeForm").reset();
        document.getElementById("postModal").classList.remove("hidden");
    }
    function closePostModal() {
        document.getElementById("postModal").classList.add("hidden");
    }

    function openGroupModal() {
        document.getElementById("projectGroupForm").reset();
        document.getElementById("groupModal").classList.remove("hidden");
    }
    function closeGroupModal() {
        document.getElementById("groupModal").classList.add("hidden");
    }

    function submitChallenge(e) {
        e.preventDefault();
        const fd = new FormData();
        fd.append("title", document.getElementById("post_title").value);
        fd.append("department", document.getElementById("post_dept").value);
        fd.append("type", document.getElementById("post_type").value);
        fd.append("content", document.getElementById("post_content").value);

        fetch("/api.php?action=submit-community-post", {
            method: "POST",
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                alert("Challenge published successfully!");
                closePostModal();
                window.location.reload();
            } else {
                alert("Error: " + data.message);
            }
        });
    }

    function submitGroup(e) {
        e.preventDefault();
        const fd = new FormData();
        fd.append("title", document.getElementById("group_title").value);
        fd.append("department", document.getElementById("group_dept").value);
        fd.append("description", document.getElementById("group_desc").value);

        fetch("/api.php?action=submit-project-group", {
            method: "POST",
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                alert("Project group created!");
                closeGroupModal();
                window.location.reload();
            } else {
                alert("Error: " + data.message);
            }
        });
    }
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
