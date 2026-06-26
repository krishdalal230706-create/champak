<?php
/**
 * SaaS Workspace Portal for Workstation Members
 */
require_once __DIR__ . '/includes/header.php';

// Check if user is logged in
if (!$is_logged_in) {
    header("Location: /login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Fetch user membership type and status dynamically
$user_membership_type = 'normal';
$user_membership_status = 'active';
if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT membership_type, membership_status FROM users WHERE id = :id");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user_row = $stmt->fetch();
        if ($user_row) {
            $user_membership_type = $user_row['membership_type'] ?: 'normal';
            $user_membership_status = $user_row['membership_status'] ?: 'active';
        }
    } catch (Exception $e) {}
}

// Restrict access to active Workstation members and authorized admin roles
$is_bypass_role = in_array($user_role, ['superadmin', 'admin', 'editor']);
$is_workstation_member = (($user_membership_type === 'workstation_pro' && $user_membership_status === 'active') || $is_bypass_role);

if (!$is_workstation_member):
?>
<!-- Restrict access cover -->
<section class="py-20 bg-brandBlack min-h-[70vh] flex items-center">
  <div class="max-w-md mx-auto px-4 text-center space-y-6">
    <div class="w-16 h-16 bg-blue-500/10 text-blue-400 rounded-2xl flex items-center justify-center text-2xl mx-auto border border-blue-500/20">
      <i class="fa-solid fa-lock"></i>
    </div>
    <div class="space-y-2">
      <h2 class="text-2xl font-extrabold text-white font-['Outfit']">Workstation Portal</h2>
      <p class="text-xs text-gray-500 leading-relaxed">
        This SaaS workspace dashboard is exclusive to **Workstation Members** (Co-working Space tier). Lockers, project tracking, workstation calendars, and collaboration boards reside here.
      </p>
    </div>
    <div class="pt-2">
      <a href="/membership.php" class="inline-block px-6 py-3.5 rounded-xl font-bold bg-blue-600 hover:bg-blue-700 text-white text-xs shadow-lg shadow-blue-500/15 transition-all">
        Explore Workstation Tier <i class="fa-solid fa-arrow-right ml-1"></i>
      </a>
    </div>
  </div>
</section>
<?php
else:
// Load dashboard data
$bookings = [];
$tasks = [];

if ($conn) {
    try {
        // Fetch bookings
        $stmt = $conn->prepare("SELECT * FROM workspace_bookings WHERE user_id = :id ORDER BY booking_date DESC, start_time DESC");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $bookings = $stmt->fetchAll();

        // Fetch tasks
        $stmt = $conn->prepare("SELECT * FROM workspace_tasks WHERE user_id = :id ORDER BY due_date ASC");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $tasks = $stmt->fetchAll();
    } catch (Exception $e) {}
}

// Fallback lists if empty
if (empty($bookings)) {
    $bookings = [
        ['id' => 1, 'booking_date' => '2026-06-25', 'start_time' => '10:00:00', 'end_time' => '13:00:00', 'resource_type' => 'Workstation B4', 'purpose' => 'Solder agricultural IoT node PCBs', 'status' => 'Approved'],
        ['id' => 2, 'booking_date' => '2026-06-27', 'start_time' => '15:00:00', 'end_time' => '17:00:00', 'resource_type' => 'Meeting Room Alpha', 'purpose' => 'Robo-Cleaner team status check-in', 'status' => 'Approved']
    ];
}

if (empty($tasks)) {
    $tasks = [
        ['id' => 1, 'title' => 'Print casing files on Ultimaker 3D printer', 'due_date' => '2026-06-25', 'status' => 'pending'],
        ['id' => 2, 'title' => 'Code I2C sensor reading loops in Arduino', 'due_date' => '2026-06-26', 'status' => 'pending'],
        ['id' => 3, 'title' => 'Submit MakerFest poster draft to lead', 'due_date' => '2026-06-30', 'status' => 'completed']
    ];
}
?>

<!-- SaaS Dashboard Layout -->
<section class="py-12 bg-brandBlack min-h-screen">
  <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 space-y-8">
    
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/5 pb-6">
      <div class="text-left">
        <span class="text-[10px] font-bold text-blue-400 tracking-wider uppercase font-mono">CO-WORKING DASHBOARD</span>
        <h1 class="text-3xl font-extrabold text-white font-['Outfit'] mt-1">Workspace Portal</h1>
        <p class="text-xs text-gray-500">Manage bookings, file uploads, project tasks, and team collaborations.</p>
      </div>
      <div class="flex gap-3">
        <button onclick="openBookingModal()" class="px-4 py-2.5 rounded-xl font-bold bg-blue-600 hover:bg-blue-700 text-white text-xs transition-all shadow-md shadow-blue-500/10 flex items-center gap-1.5">
          <i class="fa-solid fa-calendar-plus"></i> Book Space
        </button>
        <button onclick="openTaskModal()" class="px-4 py-2.5 rounded-xl font-bold bg-[#1a1a1a] hover:bg-white/5 border border-white/10 text-white text-xs transition-all flex items-center gap-1.5">
          <i class="fa-solid fa-circle-plus"></i> Add Task
        </button>
      </div>
    </div>

    <!-- Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-8">
      
      <!-- LEFT COL: Bookings & Projects -->
      <div class="space-y-8">
        
        <!-- Workspace Bookings -->
        <div class="glass border border-white/5 rounded-3xl p-6 text-left space-y-6">
          <div class="flex justify-between items-center border-b border-white/5 pb-3">
            <h3 class="font-bold text-white text-base font-['Outfit'] flex items-center gap-2"><i class="fa-solid fa-calendar-days text-blue-400"></i> Active Bookings</h3>
            <span class="text-[10px] text-gray-500">Workstation & Meeting room reservations</span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-400">
              <thead class="bg-[#151515] text-[10px] text-gray-500 uppercase tracking-wider border-b border-white/5">
                <tr>
                  <th class="px-4 py-3">Resource / Room</th>
                  <th class="px-4 py-3">Date</th>
                  <th class="px-4 py-3">Timing</th>
                  <th class="px-4 py-3">Purpose</th>
                  <th class="px-4 py-3">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-white/5">
                <?php foreach ($bookings as $b): ?>
                  <tr>
                    <td class="px-4 py-3.5 font-bold text-white"><?php echo htmlspecialchars($b['resource_type']); ?></td>
                    <td class="px-4 py-3.5"><?php echo date('M d, Y', strtotime($b['booking_date'])); ?></td>
                    <td class="px-4 py-3.5"><?php echo date('h:i A', strtotime($b['start_time'])); ?> - <?php echo date('h:i A', strtotime($b['end_time'])); ?></td>
                    <td class="px-4 py-3.5 max-w-xs truncate text-gray-400" title="<?php echo htmlspecialchars($b['purpose']); ?>"><?php echo htmlspecialchars($b['purpose']); ?></td>
                    <td class="px-4 py-3.5 font-semibold text-brandGreen"><?php echo htmlspecialchars($b['status']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- My Projects and Teams (Kanban style blocks) -->
        <div class="glass border border-white/5 rounded-3xl p-6 text-left space-y-6">
          <div class="flex justify-between items-center border-b border-white/5 pb-3">
            <h3 class="font-bold text-white text-base font-['Outfit'] flex items-center gap-2"><i class="fa-solid fa-shapes text-blue-400"></i> Active Team Projects</h3>
            <span class="text-[10px] text-gray-500">Workspace collaborations</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Project 1 -->
            <div class="bg-black/25 border border-white/5 p-5 rounded-2xl space-y-3">
              <span class="text-[8px] font-bold text-brandGreen bg-brandGreen/10 border border-brandGreen/20 px-2 py-0.5 rounded uppercase">Hardware Track</span>
              <h4 class="font-bold text-white text-sm">Autonomous Robo-Cleaner</h4>
              <p class="text-[11px] text-gray-500 leading-relaxed">Designing clean pathing routines using Ultrasonic inputs and motor controllers on fiberglass chassis.</p>
              <div class="flex justify-between items-center text-[10px] text-gray-400 pt-2 border-t border-white/5">
                <span>Team: 4 members</span>
                <span class="font-bold text-white">40% Done</span>
              </div>
            </div>
            <!-- Project 2 -->
            <div class="bg-black/25 border border-white/5 p-5 rounded-2xl space-y-3">
              <span class="text-[8px] font-bold text-blue-400 bg-blue-500/10 border border-blue-500/20 px-2 py-0.5 rounded uppercase">IoT Grid Track</span>
              <h4 class="font-bold text-white text-sm">Automated Agritech Trackers</h4>
              <p class="text-[11px] text-gray-500 leading-relaxed">Coding telemetry dashboards that log soil humidity, temperature, and grid battery levels via ESP32 mesh.</p>
              <div class="flex justify-between items-center text-[10px] text-gray-400 pt-2 border-t border-white/5">
                <span>Team: 2 members</span>
                <span class="font-bold text-white">75% Done</span>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- RIGHT COL: Tasks & File Uploads -->
      <div class="space-y-8">
        
        <!-- Checklist & Tasks -->
        <div class="glass border border-white/5 rounded-3xl p-6 text-left space-y-6">
          <div class="flex justify-between items-center border-b border-white/5 pb-3">
            <h3 class="font-bold text-white text-base font-['Outfit'] flex items-center gap-2"><i class="fa-solid fa-square-check text-blue-400"></i> Upcoming Tasks</h3>
            <span class="text-[10px] text-gray-500">My personal checklist</span>
          </div>

          <div class="space-y-3">
            <?php foreach ($tasks as $t): ?>
              <div class="flex items-center justify-between p-3.5 bg-black/20 border border-white/5 rounded-2xl hover:border-brandGreen/20 transition-all">
                <div class="flex items-center gap-3">
                  <input type="checkbox" <?php echo $t['status'] === 'completed' ? 'checked' : ''; ?> onchange="toggleTask(<?php echo $t['id']; ?>, this)" class="w-4.5 h-4.5 accent-brandGreen border border-white/10 bg-brandBlack rounded focus:ring-0">
                  <span class="text-xs <?php echo $t['status'] === 'completed' ? 'line-through text-gray-600' : 'text-gray-300'; ?>"><?php echo htmlspecialchars($t['title']); ?></span>
                </div>
                <span class="text-[9px] text-gray-500 font-semibold font-mono">Due: <?php echo date('M d', strtotime($t['due_date'])); ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- File Sharing & Resources -->
        <div class="glass border border-white/5 rounded-3xl p-6 text-left space-y-6">
          <div class="flex justify-between items-center border-b border-white/5 pb-3">
            <h3 class="font-bold text-white text-base font-['Outfit'] flex items-center gap-2"><i class="fa-solid fa-folder-open text-blue-400"></i> Project File Locker</h3>
            <span class="text-[10px] text-gray-500">Shared schematics & CAD links</span>
          </div>

          <div class="space-y-4">
            <!-- Simulated File Upload -->
            <div class="border-2 border-dashed border-white/5 hover:border-blue-500/30 rounded-2xl p-6 text-center cursor-pointer transition-all">
              <i class="fa-solid fa-cloud-arrow-up text-lg text-gray-500 mb-1 block"></i>
              <span class="text-xs font-bold text-white block">Upload CAD/Code File</span>
              <span class="text-[10px] text-gray-500">Max size 15MB (.stl, .dxf, .ino, .pdf)</span>
            </div>

            <!-- List of Files -->
            <div class="space-y-2 text-xs">
              <div class="flex items-center justify-between p-3 bg-white/2 border border-white/5 rounded-xl">
                <div class="flex items-center gap-2 min-w-0">
                  <i class="fa-solid fa-file-pdf text-red-400"></i>
                  <span class="text-gray-300 truncate" title="casing_3d_draft_v2.stl">casing_3d_draft_v2.stl</span>
                </div>
                <span class="text-[9px] text-gray-500 font-mono">1.8 MB</span>
              </div>
              <div class="flex items-center justify-between p-3 bg-white/2 border border-white/5 rounded-xl">
                <div class="flex items-center gap-2 min-w-0">
                  <i class="fa-solid fa-file-code text-blue-400"></i>
                  <span class="text-gray-300 truncate" title="esp32_mesh_telemetry.ino">esp32_mesh_telemetry.ino</span>
                </div>
                <span class="text-[9px] text-gray-500 font-mono">24 KB</span>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>
</section>

<!-- MODALS -->

<!-- Workspace Booking Modal -->
<div id="bookingModal" class="fixed inset-0 bg-brandBlack/85 backdrop-blur-sm z-[99999] hidden flex items-center justify-center p-4">
  <div class="bg-brandDarkGray border border-white/10 w-full max-w-md rounded-[32px] overflow-hidden shadow-2xl">
    <div class="p-6 border-b border-white/5 bg-[#151515] flex justify-between items-center">
      <h3 class="font-extrabold text-lg text-white font-['Outfit']">Book Workspace Resource</h3>
      <button onclick="closeBookingModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    </div>
    <form id="workspaceBookingForm" onsubmit="submitBooking(event)" class="p-6 space-y-4 text-sm text-left">
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Resource / Area Type</label>
        <select id="book_resource" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen">
          <option value="Workstation Stepper">Workstation A (CNC/Mill)</option>
          <option value="Workstation Filament">Workstation B (3D Printing)</option>
          <option value="Workstation Solder">Workstation C (PCB Solder/Debug)</option>
          <option value="Meeting Room Alpha">Meeting Room Alpha (Collaboration)</option>
          <option value="Meeting Room Beta">Meeting Room Beta (Audio/Confs)</option>
        </select>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-1">
          <label class="block text-gray-400 font-semibold mb-1">Date</label>
          <input type="date" id="book_date" required min="<?php echo date('Y-m-d'); ?>" class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen text-xs">
        </div>
        <div>
          <label class="block text-gray-400 font-semibold mb-1">Start Time</label>
          <input type="time" id="book_start" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen text-xs">
        </div>
        <div>
          <label class="block text-gray-400 font-semibold mb-1">End Time</label>
          <input type="time" id="book_end" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen text-xs">
        </div>
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Booking Purpose</label>
        <input type="text" id="book_purpose" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="e.g. Soldering nodes / Team meetup">
      </div>
      <div class="pt-4 flex justify-end gap-3">
        <button type="button" onclick="closeBookingModal()" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 font-bold text-xs">Cancel</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-lg shadow-blue-500/10">Confirm Reservation</button>
      </div>
    </form>
  </div>
</div>

<!-- Task Checklist Creation Modal -->
<div id="taskModal" class="fixed inset-0 bg-brandBlack/85 backdrop-blur-sm z-[99999] hidden flex items-center justify-center p-4">
  <div class="bg-brandDarkGray border border-white/10 w-full max-w-md rounded-[32px] overflow-hidden shadow-2xl">
    <div class="p-6 border-b border-white/5 bg-[#151515] flex justify-between items-center">
      <h3 class="font-extrabold text-lg text-white font-['Outfit']">Add Checklist Item</h3>
      <button onclick="closeTaskModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    </div>
    <form id="taskChecklistForm" onsubmit="submitTask(event)" class="p-6 space-y-4 text-sm text-left">
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Task Title</label>
        <input type="text" id="task_title" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="e.g. Solder DHT22 headers">
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Due Date</label>
        <input type="date" id="task_due" required min="<?php echo date('Y-m-d'); ?>" class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen text-xs">
      </div>
      <div class="pt-4 flex justify-end gap-3">
        <button type="button" onclick="closeTaskModal()" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 font-bold text-xs">Cancel</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brandGreen text-brandBlack font-extrabold text-xs shadow-lg shadow-brandGreen/10">Add Task</button>
      </div>
    </form>
  </div>
</div>

<script>
    function openBookingModal() {
        document.getElementById("workspaceBookingForm").reset();
        document.getElementById("bookingModal").classList.remove("hidden");
    }
    function closeBookingModal() {
        document.getElementById("bookingModal").classList.add("hidden");
    }

    function openTaskModal() {
        document.getElementById("taskChecklistForm").reset();
        document.getElementById("taskModal").classList.remove("hidden");
    }
    function closeTaskModal() {
        document.getElementById("taskModal").classList.add("hidden");
    }

    function toggleTask(id, checkbox) {
        // Dynamic simulated toggle
        const textSpan = checkbox.nextElementSibling;
        if (checkbox.checked) {
            textSpan.classList.add("line-through", "text-gray-600");
            textSpan.classList.remove("text-gray-300");
        } else {
            textSpan.classList.remove("line-through", "text-gray-600");
            textSpan.classList.add("text-gray-300");
        }
        
        // Call backend API if needed to update task state
        const fd = new FormData();
        fd.append("task_id", id);
        fd.append("status", checkbox.checked ? "completed" : "pending");
        fetch("/api.php?action=toggle-workspace-task", { method: "POST", body: fd });
    }

    function submitBooking(e) {
        e.preventDefault();
        const fd = new FormData();
        fd.append("resource_type", document.getElementById("book_resource").value);
        fd.append("booking_date", document.getElementById("book_date").value);
        fd.append("start_time", document.getElementById("book_start").value);
        fd.append("end_time", document.getElementById("book_end").value);
        fd.append("purpose", document.getElementById("book_purpose").value);

        fetch("/api.php?action=book-workspace", {
            method: "POST",
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                alert("Workspace reservation confirmed!");
                closeBookingModal();
                window.location.reload();
            } else {
                alert("Reservation failed: " + data.message);
            }
        });
    }

    function submitTask(e) {
        e.preventDefault();
        const fd = new FormData();
        fd.append("title", document.getElementById("task_title").value);
        fd.append("due_date", document.getElementById("task_due").value);

        fetch("/api.php?action=submit-workspace-task", {
            method: "POST",
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                alert("Task added to checklist!");
                closeTaskModal();
                window.location.reload();
            } else {
                alert("Failed to add task: " + data.message);
            }
        });
    }
</script>

<?php
endif; // workstation tier check
require_once __DIR__ . '/includes/footer.php';
?>
