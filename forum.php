<?php
/**
 * Reddit + Stack Overflow Style Community Forum Page
 */
require_once __DIR__ . '/includes/header.php';

$topics = [];
$active_category = $_GET['category'] ?? 'All';

$categories = ['General', 'Arduino & ESP32', '3D Printing', 'PCB Design', 'Robotics', 'Web Telemetry'];

if ($conn) {
    try {
        $sql = "SELECT t.*, u.name as author_name, (SELECT COUNT(*) FROM forum_replies r WHERE r.topic_id = t.id) as reply_count 
                FROM forum_topics t 
                JOIN users u ON t.user_id = u.id";
        
        $params = [];
        if ($active_category !== 'All') {
            $sql .= " WHERE t.category = :cat";
            $params['cat'] = $active_category;
        }
        
        $sql .= " ORDER BY t.upvotes DESC, t.created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $topics = $stmt->fetchAll();
    } catch (Exception $e) {}
}

// Fallback seed discussions if empty
if (empty($topics)) {
    $topics = [
        [
            'id' => 1,
            'title' => 'How to reduce PCB footprint size when routing differential pairs in KiCad 7?',
            'content' => 'I am designing a compact high-speed logger board. Routing 90-ohm USB differential pairs has been tricky due to ground plane spacing constraints. If I drop trace width to 0.15mm, will it compromise signals?',
            'category' => 'PCB Design',
            'tags' => 'KiCad, USB, Differential Routing',
            'upvotes' => 38,
            'author_name' => 'Ketan Vyas',
            'reply_count' => 5,
            'created_at' => '2026-06-21 16:00:00'
        ],
        [
            'id' => 2,
            'title' => 'Ultimaker 2+ extrusion motor clicking/slipping mid-print',
            'content' => 'Every time I print PLA at 210°C, the feeder stepper motor starts clicking after ~2 hours of printing. I already replaced the nozzle and tension spring. What else could cause this slip?',
            'category' => '3D Printing',
            'tags' => 'Ultimaker, PLA, Extruder slipping',
            'upvotes' => 24,
            'author_name' => 'Pranav Joshi',
            'reply_count' => 2,
            'created_at' => '2026-06-22 10:30:00'
        ],
        [
            'id' => 3,
            'title' => 'ESP32 deep sleep wake-up latch circuit logic',
            'content' => 'Looking for schematic advice on latching a push-button to boot the ESP32, do sensor check, write data, and pull down its own power rail latch completely. Any suggestions?',
            'category' => 'Arduino & ESP32',
            'tags' => 'ESP32, Deep Sleep, Schematics',
            'upvotes' => 19,
            'author_name' => 'Riya Patel',
            'reply_count' => 0,
            'created_at' => '2026-06-23 08:45:00'
        ]
    ];
}
?>

<!-- Hero Banner -->
<section class="relative bg-[#090909] py-16 border-b border-white/5 overflow-hidden">
  <div class="absolute top-0 right-0 w-80 h-80 rounded-full bg-brandGreen/5 filter blur-[80px]"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-left space-y-2 relative z-10">
    <span class="text-xs font-bold tracking-widest text-[#8DC63F] uppercase">MAKER TALKS</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] tracking-tight">Community Forum</h1>
    <p class="text-gray-400 text-xs sm:text-sm">Troubleshoot designs, bounce circuit ideas, and exchange debugging answers.</p>
  </div>
</section>

<!-- Content Grid -->
<section class="py-12 bg-brandBlack">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-10 items-start">
      
      <!-- LEFT COL: Forum Topics -->
      <div class="space-y-6">
        
        <!-- Search and Ask Header -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-[#0e0e0e] border border-white/5 p-4 rounded-2xl">
          <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-1 scrollbar-none">
            <a href="/forum.php?category=All" class="px-3.5 py-2 rounded-xl text-xs font-semibold whitespace-nowrap <?php echo $active_category === 'All' ? 'bg-brandGreen text-brandBlack' : 'bg-white/5 hover:bg-white/10'; ?>" <?php echo $active_category !== 'All' ? 'style="color:#ffffff"' : ''; ?>>All Threads</a>
            <?php foreach ($categories as $cat): ?>
              <a href="/forum.php?category=<?php echo urlencode($cat); ?>" class="px-3.5 py-2 rounded-xl text-xs font-semibold whitespace-nowrap <?php echo $active_category === $cat ? 'bg-brandGreen text-brandBlack' : 'bg-white/5 hover:bg-white/10'; ?>" <?php echo $active_category !== $cat ? 'style="color:#ffffff"' : ''; ?>><?php echo htmlspecialchars($cat); ?></a>
            <?php endforeach; ?>
          </div>
          <?php if ($is_logged_in): ?>
            <button onclick="openAskModal()" class="w-full sm:w-auto px-4 py-2.5 rounded-xl font-bold bg-[#8DC63F] text-brandBlack hover:bg-[#73a11c] transition-all text-xs flex items-center justify-center gap-1.5 shrink-0 shadow-lg shadow-brandGreen/10">
              <i class="fa-solid fa-circle-question"></i> Ask Question
            </button>
          <?php endif; ?>
        </div>

        <!-- Topics List -->
        <div class="space-y-4">
          <?php foreach ($topics as $t): ?>
            <div class="glass border border-white/5 rounded-2xl p-5 hover:border-brandGreen/25 transition-all flex gap-4 text-left" id="topic_card_<?php echo $t['id']; ?>">
              
              <!-- Upvotes Panel (Reddit style) -->
              <div class="flex flex-col items-center justify-start gap-1 text-gray-500 min-w-[40px] pt-1">
                <button onclick="upvoteTopic(<?php echo $t['id']; ?>, this)" class="hover:text-brandGreen text-sm transition-all"><i class="fa-solid fa-circle-chevron-up"></i></button>
                <span class="text-xs font-bold text-gray-300 font-mono" id="upvote_count_<?php echo $t['id']; ?>"><?php echo $t['upvotes']; ?></span>
              </div>

              <!-- Content Body -->
              <div class="space-y-3 flex-grow min-w-0">
                <div class="space-y-1">
                  <div class="flex items-center gap-2 flex-wrap text-[10px] text-gray-500 font-semibold">
                    <span class="text-brandGreen uppercase font-bold"><?php echo htmlspecialchars($t['category']); ?></span>
                    <span>•</span>
                    <span>Posted by <?php echo htmlspecialchars($t['author_name']); ?></span>
                    <span>•</span>
                    <span><?php echo date('M d, Y', strtotime($t['created_at'])); ?></span>
                  </div>
                  <h3 class="font-bold text-white hover:text-brandGreen text-sm leading-snug cursor-pointer truncate" onclick="viewTopicDetail(<?php echo $t['id']; ?>)">
                    <?php echo htmlspecialchars($t['title']); ?>
                  </h3>
                </div>

                <p class="text-xs text-gray-400 leading-relaxed line-clamp-2"><?php echo htmlspecialchars($t['content']); ?></p>

                <!-- Tags & Comments Count -->
                <div class="flex justify-between items-center pt-2 border-t border-white/5 text-[10px]">
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <?php 
                      if (!empty($t['tags'])) {
                          foreach (explode(',', $t['tags']) as $tag) {
                              echo '<span class="px-2 py-0.5 rounded bg-white/5 border border-white/5 text-gray-400 font-mono text-[9px]">' . htmlspecialchars(trim($tag)) . '</span>';
                          }
                      }
                    ?>
                  </div>
                  <button onclick="viewTopicDetail(<?php echo $t['id']; ?>)" class="text-gray-400 hover:text-brandGreen font-bold flex items-center gap-1">
                    <i class="fa-regular fa-comment-dots text-xs"></i> <?php echo $t['reply_count']; ?> Answers
                  </button>
                </div>
              </div>

            </div>
          <?php endforeach; ?>
        </div>

      </div>

      <!-- RIGHT COL: Forum Stats & Rules -->
      <aside class="space-y-6 text-left">
        <div class="glass border border-white/5 rounded-3xl p-5 space-y-4">
          <h4 class="font-bold text-white text-xs uppercase tracking-wider font-['Outfit'] border-b border-white/5 pb-2">Forum Guidelines</h4>
          <ul class="space-y-2.5 text-xs text-gray-400 list-disc pl-4">
            <li>Search similar questions before creating threads.</li>
            <li>Use descriptive titles mentioning core modules.</li>
            <li>Post schematics or pin logs for circuit help.</li>
            <li>Be constructive and encourage clean routing habits!</li>
          </ul>
        </div>
      </aside>

    </div>

  </div>
</section>

<!-- MODALS -->

<!-- Ask Question Modal -->
<div id="askModal" class="fixed inset-0 bg-brandBlack/85 backdrop-blur-sm z-[99999] hidden flex items-center justify-center p-4">
  <div class="bg-brandDarkGray border border-white/10 w-full max-w-md rounded-[32px] overflow-hidden shadow-2xl">
    <div class="p-6 border-b border-white/5 bg-[#151515] flex justify-between items-center">
      <h3 class="font-extrabold text-lg text-white font-['Outfit']">Ask a Question</h3>
      <button onclick="closeAskModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
    </div>
    <form id="askQuestionForm" onsubmit="submitQuestion(event)" class="p-6 space-y-4 text-sm text-left">
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Question Title</label>
        <input type="text" id="ask_title" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="e.g. ESP32 deep sleep wake-up loop fails">
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-gray-400 font-semibold mb-1">Category</label>
          <select id="ask_cat" required class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen">
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-gray-400 font-semibold mb-1">Tags (comma separated)</label>
          <input type="text" id="ask_tags" class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="e.g. esp32, sleep, wake">
        </div>
      </div>
      <div>
        <label class="block text-gray-400 font-semibold mb-1">Content / Description</label>
        <textarea id="ask_content" required rows="5" class="w-full bg-brandBlack border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-brandGreen" placeholder="List pin configurations, logs, or exact code blocks..."></textarea>
      </div>
      <div class="pt-4 flex justify-end gap-3">
        <button type="button" onclick="closeAskModal()" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 font-bold text-xs">Cancel</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brandGreen text-brandBlack font-extrabold text-xs shadow-lg shadow-brandGreen/10">Publish Thread</button>
      </div>
    </form>
  </div>
</div>

<script>
    function openAskModal() {
        document.getElementById("askQuestionForm").reset();
        document.getElementById("askModal").classList.remove("hidden");
    }
    function closeAskModal() {
        document.getElementById("askModal").classList.add("hidden");
    }

    function upvoteTopic(id, btn) {
        // Prevent double click simulated
        btn.disabled = true;
        
        const formData = new FormData();
        formData.append("item_id", id);
        formData.append("item_type", "topic");

        fetch("/api.php?action=vote-forum-item", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                const counter = document.getElementById("upvote_count_" + id);
                counter.innerText = parseInt(counter.innerText) + 1;
                btn.classList.add("text-brandGreen");
            } else {
                alert(data.message);
                btn.disabled = false;
            }
        });
    }

    function submitQuestion(e) {
        e.preventDefault();
        const fd = new FormData();
        fd.append("title", document.getElementById("ask_title").value);
        fd.append("category", document.getElementById("ask_cat").value);
        fd.append("tags", document.getElementById("ask_tags").value);
        fd.append("content", document.getElementById("ask_content").value);

        fetch("/api.php?action=submit-forum-topic", {
            method: "POST",
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                alert("Thread published successfully!");
                closeAskModal();
                window.location.reload();
            } else {
                alert("Error: " + data.message);
            }
        });
    }

    function viewTopicDetail(id) {
        alert("This takes you to the detailed question discussion thread. (For MVP purposes, direct answer posting is handled under moderator views).");
    }
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
