<?php
/**
 * FAQ Page for Yuvalay MakerSpace
 */
require_once __DIR__ . '/includes/header.php';

$faqs = [
    [
        'question' => 'What is Yuvalay MakerSpace and who can join?',
        'answer' => 'Yuvalay MakerSpace is a collaborative prototyping laboratory and coworking facility located in Vadodara, Gujarat. We welcome students, corporate professionals, hobbyists, designers, engineers, entrepreneurs, and anyone interested in hands-on learning, manufacturing, and hardware creation. There is no age or qualification barrier to joining.'
    ],
    [
        'question' => 'What are the operating hours of the MakerSpace?',
        'answer' => 'We are open from Monday through Saturday, from 10:00 AM to 7:30 PM. We are closed on Sundays and national holidays, though special premium workshop sessions may occasionally be scheduled over the weekend.'
    ],
    [
        'question' => 'What types of memberships do you offer?',
        'answer' => 'We offer three membership tiers: 
        1. **Normal Member (Free)**: Access to community discussions, regular event updates, and basic library resources.
        2. **Paid Member (Premium)**: Includes priority event registration, premium workshops, advanced resource guides, and exclusive perks.
        3. **Workstation Member (Co-working Space)**: Includes a dedicated physical workspace, resource storage lockets, meeting room access, project collaboration tools, and 24/7 access slots.'
    ],
    [
        'question' => 'Are there safety training requirements before using heavy equipment?',
        'answer' => 'Yes. Safety is our top priority. Before operating machinery such as the CNC router, laser cutter, 3D printers, or soldering stations, members must complete a mandatory "Safety and Equipment Induction" session. Upon completion, a certification badge is added to your profile.'
    ],
    [
        'question' => 'How can I register for upcoming workshops and events?',
        'answer' => 'You can view all upcoming workshops on our [Events Page](/events.php). Simply click on an active event card, view details, and click "Book Event". Registered tickets will be automatically emailed to you or accessible inside the user profile.'
    ],
    [
        'question' => 'Can I reserve tools and machines in advance?',
        'answer' => 'Yes. Registered members can schedule resource slots through the [Resources Page](/resources.php). Selecting a resource opens the booking window. Workstation members receive priority access and extended booking limits.'
    ],
    [
        'question' => 'How does the Badges & Rewards system work?',
        'answer' => 'Our portal features a gamification system to award community contributions and skill upgrades. Badges like **Bronze Maker**, **Silver Maker**, **Gold Maker**, **Innovator**, and **Elite Maker** are awarded based on hours spent at the lab, project completions, community discussion replies, and peer mentorship.'
    ]
];
?>

<!-- Hero Banner -->
<section class="relative bg-[#090909] py-16 border-b border-white/5 overflow-hidden">
  <div class="absolute top-0 right-0 w-80 h-80 rounded-full bg-brandGreen/5 filter blur-[80px]"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-left space-y-2 relative z-10">
    <span class="text-xs font-bold tracking-widest text-[#8DC63F] uppercase">HELP & SUPPORT</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] tracking-tight">Frequently Asked Questions</h1>
    <p class="text-gray-400 text-xs sm:text-sm">Find answers to common questions about membership, tools, and rules at the MakerSpace.</p>
  </div>
</section>

<!-- FAQ Content Section -->
<section class="py-12 bg-brandBlack">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    
    <!-- Search Bar -->
    <div class="relative">
      <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
      <input type="text" id="faqSearch" oninput="filterFAQs()" placeholder="Search FAQs by keywords..." class="w-full bg-[#0e0e0e] border border-white/10 rounded-2xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-brandGreen text-sm transition-colors">
    </div>

    <!-- Accordion Group -->
    <div class="space-y-4" id="faqContainer">
      <?php foreach ($faqs as $index => $faq): ?>
        <div class="faq-item bg-[#0e0e0e] border border-white/5 rounded-2xl overflow-hidden transition-all duration-300 hover:border-brandGreen/20">
          <button onclick="toggleFAQ(<?php echo $index; ?>)" class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none group">
            <span class="font-semibold text-sm sm:text-base text-gray-200 group-hover:text-brandGreen transition-colors duration-200"><?php echo htmlspecialchars($faq['question']); ?></span>
            <span class="flex-shrink-0 ml-4 w-7 h-7 rounded-full bg-white/5 flex items-center justify-center text-gray-400 group-hover:text-brandGreen group-hover:bg-brandGreen/10 transition-all duration-200">
              <i class="fa-solid fa-plus transition-transform duration-300" id="faqIcon-<?php echo $index; ?>"></i>
            </span>
          </button>
          
          <div id="faqContent-<?php echo $index; ?>" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
            <div class="px-6 pb-6 text-gray-400 text-xs sm:text-sm leading-relaxed border-t border-white/5 pt-4">
              <?php echo nl2br($faq['answer']); ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Still Have Questions? -->
    <div class="glass border border-white/5 rounded-3xl p-8 text-center space-y-4 relative overflow-hidden">
      <div class="absolute inset-0 bg-brandGreen/2 pointer-events-none"></div>
      <h3 class="text-lg font-bold font-['Outfit']">Still have questions?</h3>
      <p class="text-gray-400 text-xs sm:text-sm max-w-lg mx-auto">Can't find the answer you're looking for? Reach out to our community support desk or contact us directly.</p>
      <div class="flex flex-wrap justify-center gap-4 pt-2">
        <a href="/contact.php" class="px-6 py-2.5 rounded-xl text-xs font-semibold bg-brandGreen text-brandBlack hover:bg-brandDarkGreen transition-all duration-200">Contact Support</a>
        <a href="/forum.php" class="px-6 py-2.5 rounded-xl text-xs font-semibold bg-white/5 hover:bg-white/10 text-white transition-all duration-200">Ask the Forum</a>
      </div>
    </div>

  </div>
</section>

<script>
function toggleFAQ(index) {
  const content = document.getElementById(`faqContent-${index}`);
  const icon = document.getElementById(`faqIcon-${index}`);
  
  // Close all other FAQs
  const allContents = document.querySelectorAll('[id^="faqContent-"]');
  const allIcons = document.querySelectorAll('[id^="faqIcon-"]');
  
  allContents.forEach((c, idx) => {
    if (idx !== index) {
      c.style.maxHeight = null;
      allIcons[idx].classList.remove('rotate-45');
      allIcons[idx].classList.add('fa-plus');
      allIcons[idx].classList.remove('fa-minus');
    }
  });

  // Toggle selected FAQ
  if (content.style.maxHeight) {
    content.style.maxHeight = null;
    icon.classList.remove('rotate-45');
    icon.classList.add('fa-plus');
    icon.classList.remove('fa-minus');
  } else {
    content.style.maxHeight = content.scrollHeight + "px";
    icon.classList.add('rotate-45');
    icon.classList.remove('fa-plus');
    icon.classList.add('fa-minus');
  }
}

function filterFAQs() {
  const searchInput = document.getElementById('faqSearch').value.toLowerCase();
  const faqItems = document.querySelectorAll('.faq-item');
  
  faqItems.forEach(item => {
    const question = item.querySelector('button span').innerText.toLowerCase();
    const answer = item.querySelector('[id^="faqContent-"] div').innerText.toLowerCase();
    
    if (question.includes(searchInput) || answer.includes(searchInput)) {
      item.style.display = 'block';
    } else {
      item.style.display = 'none';
    }
  });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
