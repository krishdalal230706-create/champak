<?php
/**
 * Contribute Page - Ways to Support Yuvalay MakerSpace
 */
$meta_title = 'Contribute | Yuvalay MakerSpace';
$meta_description = 'Support Yuvalay MakerSpace by donating equipment, tools, resources, or your time as a volunteer. Together we empower makers in Vadodara.';
$page_name = 'contribute';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="relative bg-[#090909] py-20 border-b border-white/5 overflow-hidden">
  <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-brandGreen/5 filter blur-[100px] pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-64 h-64 rounded-full bg-brandGreen/3 filter blur-[80px] pointer-events-none"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5 relative z-10">
    <span class="text-xs font-bold tracking-widest text-brandGreen uppercase">SUPPORT THE MISSION</span>
    <h1 class="text-4xl sm:text-6xl font-extrabold font-['Outfit'] tracking-tight text-white leading-tight">
      Contribute to <span class="text-brandGreen">Yuvalay</span>
    </h1>
    <p class="text-gray-400 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
      Without our community contributors, Yuvalay MakerSpace would not be able to function.
      You can help us in many ways — donate tools, offer your skills, or simply show up as a volunteer.
    </p>
    <div class="flex flex-wrap justify-center gap-4 pt-4">
      <a href="#volunteer" class="px-7 py-3 rounded-xl bg-brandGreen text-[#0a0a0a] font-bold text-sm hover:bg-brandDarkGreen transition-all shadow-lg shadow-brandGreen/20 hover:-translate-y-0.5">
        Become a Volunteer
      </a>
      <a href="#donate" class="px-7 py-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-sm transition-all hover:-translate-y-0.5">
        Donate Resources
      </a>
    </div>
  </div>
</section>

<!-- Why Contribute -->
<section class="py-20 bg-brandBlack">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <!-- Image -->
      <div class="rounded-3xl overflow-hidden aspect-video shadow-2xl border border-white/5">
        <img src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=900&q=80"
             class="w-full h-full object-cover" alt="Makers at work in Yuvalay MakerSpace">
      </div>
      <!-- Text -->
      <div class="space-y-6 text-left">
        <span class="text-xs font-bold tracking-widest text-brandGreen uppercase">WHY IT MATTERS</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white leading-tight">
          Every contribution keeps the lab alive
        </h2>
        <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
          Yuvalay MakerSpace is a registered NGO-operated community lab in Vadodara. We rely entirely on the generosity of our community — people who donate their time, equipment, expertise, and resources — to keep this space accessible to all makers, students, and entrepreneurs.
        </p>
        <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
          Your contribution is tax-deductible. If you would like to receive a Letter of Acknowledgement for your donation, please contact us at <a href="mailto:info@yuvalaymakerspace.org" class="text-brandGreen hover:underline">info@yuvalaymakerspace.org</a>.
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
          <span class="flex items-center gap-2 text-xs text-gray-300 bg-white/5 border border-white/10 px-3 py-2 rounded-lg">
            <i class="fa-solid fa-check text-brandGreen"></i> NGO Registered
          </span>
          <span class="flex items-center gap-2 text-xs text-gray-300 bg-white/5 border border-white/10 px-3 py-2 rounded-lg">
            <i class="fa-solid fa-check text-brandGreen"></i> Tax Deductible
          </span>
          <span class="flex items-center gap-2 text-xs text-gray-300 bg-white/5 border border-white/10 px-3 py-2 rounded-lg">
            <i class="fa-solid fa-check text-brandGreen"></i> Letter of Acknowledgement Available
          </span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Ways to Contribute -->
<section id="donate" class="py-24 bg-[#0c0c0c] border-t border-white/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
      <span class="text-xs font-bold tracking-widest text-brandGreen uppercase">HOW TO CONTRIBUTE</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white">Ways to Support Us</h2>
      <p class="text-gray-400 text-sm leading-relaxed">
        Donations go beyond money. You can contribute tools, machines, components, teach a class, or simply volunteer your time at the space.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

      <!-- Card 1: Donate Machinery & Equipment -->
      <div class="glass p-8 sm:p-10 rounded-3xl border border-white/5 hover:border-brandGreen/30 transition-all duration-300 group relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-brandGreen/5 transition-transform duration-500 group-hover:scale-150 pointer-events-none"></div>
        <div class="w-14 h-14 rounded-2xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center text-brandGreen mb-6">
          <i class="fa-solid fa-screwdriver-wrench text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-white font-['Outfit'] mb-3">Donate Machinery & Equipment</h3>
        <p class="text-gray-400 text-sm leading-relaxed mb-5">
          Got an old 3D printer, oscilloscope, CNC machine, soldering station, laser cutter, or any electronics workbench equipment? Donate it to us. Every piece of functioning equipment expands what our members can build.
        </p>
        <ul class="space-y-2 text-sm text-gray-400 mb-6">
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> 3D printers, CNC routers, laser cutters</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Oscilloscopes, signal generators, soldering tools</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Computers, monitors, workstations</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Any working lab or maker equipment</li>
        </ul>
        <a href="/contact.php?subject=Equipment+Donation" class="inline-flex items-center gap-2 text-sm font-bold text-brandGreen hover:underline">
          Contact us to arrange pickup <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>

      <!-- Card 2: Donate Components & Materials -->
      <div class="glass p-8 sm:p-10 rounded-3xl border border-white/5 hover:border-brandGreen/30 transition-all duration-300 group relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-brandGreen/5 transition-transform duration-500 group-hover:scale-150 pointer-events-none"></div>
        <div class="w-14 h-14 rounded-2xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center text-brandGreen mb-6">
          <i class="fa-solid fa-microchip text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-white font-['Outfit'] mb-3">Donate Components & Materials</h3>
        <p class="text-gray-400 text-sm leading-relaxed mb-5">
          Unused electronic components, filaments, PCB stock, wires, resistors, capacitors, sensors, microcontrollers, or raw materials? They go directly into the hands of our members building real projects.
        </p>
        <ul class="space-y-2 text-sm text-gray-400 mb-6">
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Microcontrollers (Arduino, Raspberry Pi, ESP32)</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> 3D printing filaments (PLA, ABS, PETG)</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Electronic components and passive parts</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Mechanical hardware (bolts, brackets, enclosures)</li>
        </ul>
        <a href="/contact.php?subject=Components+Donation" class="inline-flex items-center gap-2 text-sm font-bold text-brandGreen hover:underline">
          Get in touch to donate <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>

      <!-- Card 3: Volunteer Your Time -->
      <div id="volunteer" class="glass p-8 sm:p-10 rounded-3xl border border-white/5 hover:border-brandGreen/30 transition-all duration-300 group relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-brandGreen/5 transition-transform duration-500 group-hover:scale-150 pointer-events-none"></div>
        <div class="w-14 h-14 rounded-2xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center text-brandGreen mb-6">
          <i class="fa-solid fa-hand-holding-heart text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-white font-['Outfit'] mb-3">Volunteer Your Time</h3>
        <p class="text-gray-400 text-sm leading-relaxed mb-5">
          Without volunteers, Yuvalay MakerSpace wouldn't be able to function. Please help us by teaching workshops, organizing events, maintaining equipment, and assisting with day-to-day lab operations whenever you are available.
        </p>
        <ul class="space-y-2 text-sm text-gray-400 mb-6">
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Teach a skill class or weekend workshop</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Help with event management and outreach</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Assist with equipment maintenance and calibration</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Guide new members and mentor projects</li>
        </ul>
        <a href="/contact.php?subject=Volunteer+Interest" class="inline-flex items-center gap-2 text-sm font-bold text-brandGreen hover:underline">
          Sign up to volunteer <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>

      <!-- Card 4: Become a Sponsor / Partner -->
      <div class="glass p-8 sm:p-10 rounded-3xl border border-white/5 hover:border-brandGreen/30 transition-all duration-300 group relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-brandGreen/5 transition-transform duration-500 group-hover:scale-150 pointer-events-none"></div>
        <div class="w-14 h-14 rounded-2xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center text-brandGreen mb-6">
          <i class="fa-solid fa-handshake text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-white font-['Outfit'] mb-3">Become a Sponsor / Partner</h3>
        <p class="text-gray-400 text-sm leading-relaxed mb-5">
          Is your company or institution passionate about hardware innovation and maker culture? Partner with us. Corporate sponsorships help fund workshops, equipment upgrades, and community outreach programs across Vadodara.
        </p>
        <ul class="space-y-2 text-sm text-gray-400 mb-6">
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Corporate CSR partnerships welcome</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Sponsor a specific workshop or event</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Fund an equipment upgrade or new workstation</li>
          <li class="flex items-start gap-2"><i class="fa-solid fa-circle-check text-brandGreen mt-0.5 shrink-0"></i> Logo placement and acknowledgement in all events</li>
        </ul>
        <a href="/contact.php?subject=Sponsorship+Inquiry" class="inline-flex items-center gap-2 text-sm font-bold text-brandGreen hover:underline">
          Discuss a partnership <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- Financial Contributions Section (no UPI/payment) -->
<section class="py-24 bg-brandBlack border-t border-white/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <!-- Text -->
      <div class="space-y-6">
        <span class="text-xs font-bold tracking-widest text-brandGreen uppercase">FINANCIAL SUPPORT</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white">
          Support Us Financially
        </h2>
        <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
          Financial contributions help us purchase consumables, cover utility costs, maintain equipment, and keep the space accessible to all members at an affordable rate.
        </p>
        <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
          To make a financial contribution, please reach out to us directly via email or phone and we will share bank transfer details securely. We do not process online payments through this website to protect your financial data.
        </p>
        <div class="space-y-4 pt-2">
          <a href="mailto:info@yuvalaymakerspace.org?subject=Financial%20Contribution" class="flex items-center gap-4 p-4 glass border border-white/10 rounded-xl hover:border-brandGreen/30 transition-all group">
            <div class="w-10 h-10 rounded-xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center text-brandGreen shrink-0">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <div>
              <p class="text-sm font-bold text-white">Email Us</p>
              <p class="text-xs text-gray-400">info@yuvalaymakerspace.org</p>
            </div>
            <i class="fa-solid fa-arrow-right text-brandGreen text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
          </a>
          <a href="/contact.php" class="flex items-center gap-4 p-4 glass border border-white/10 rounded-xl hover:border-brandGreen/30 transition-all group">
            <div class="w-10 h-10 rounded-xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center text-brandGreen shrink-0">
              <i class="fa-solid fa-message"></i>
            </div>
            <div>
              <p class="text-sm font-bold text-white">Contact Form</p>
              <p class="text-xs text-gray-400">Send us a message through our contact page</p>
            </div>
            <i class="fa-solid fa-arrow-right text-brandGreen text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
          </a>
        </div>
      </div>

      <!-- Acknowledgement card -->
      <div class="glass border border-white/8 rounded-3xl p-10 space-y-8">
        <div class="text-center space-y-2">
          <div class="w-16 h-16 rounded-2xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center text-brandGreen mx-auto">
            <i class="fa-solid fa-certificate text-3xl"></i>
          </div>
          <h3 class="text-lg font-bold text-white font-['Outfit']">Letter of Acknowledgement</h3>
          <p class="text-gray-400 text-sm">All financial and in-kind contributions above a threshold receive an official letter of acknowledgement from Yuvalay Charitable Trust.</p>
        </div>
        <div class="border-t border-white/8 pt-6 space-y-4">
          <div class="flex items-center gap-3">
            <i class="fa-solid fa-circle-dot text-brandGreen text-xs shrink-0"></i>
            <p class="text-sm text-gray-300">Valid for <strong class="text-white">80G / 12A tax exemption</strong> claims</p>
          </div>
          <div class="flex items-center gap-3">
            <i class="fa-solid fa-circle-dot text-brandGreen text-xs shrink-0"></i>
            <p class="text-sm text-gray-300">Issued under <strong class="text-white">Yuvalay Charitable Trust</strong> letterhead</p>
          </div>
          <div class="flex items-center gap-3">
            <i class="fa-solid fa-circle-dot text-brandGreen text-xs shrink-0"></i>
            <p class="text-sm text-gray-300">Available for both monetary and <strong class="text-white">in-kind donations</strong></p>
          </div>
          <div class="flex items-center gap-3">
            <i class="fa-solid fa-circle-dot text-brandGreen text-xs shrink-0"></i>
            <p class="text-sm text-gray-300">Contact admin to receive your acknowledgement certificate</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Volunteer Form Section -->
<section class="py-24 bg-[#0c0c0c] border-t border-white/5">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12 space-y-4">
      <span class="text-xs font-bold tracking-widest text-brandGreen uppercase">GET INVOLVED</span>
      <h2 class="text-3xl font-extrabold font-['Outfit'] text-white">Register as a Volunteer</h2>
      <p class="text-gray-400 text-sm">Fill out this short form and we will contact you with volunteer opportunities at the lab.</p>
    </div>

    <form id="volunteerForm" onsubmit="submitVolunteerForm(event)" class="glass border border-white/8 rounded-3xl p-8 sm:p-12 space-y-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
          <label class="block text-xs font-semibold text-gray-300 mb-2 uppercase tracking-widest">Full Name *</label>
          <input id="vol_name" type="text" required placeholder="Your name" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-brandGreen/50 transition-colors placeholder-gray-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-300 mb-2 uppercase tracking-widest">Email *</label>
          <input id="vol_email" type="email" required placeholder="you@example.com" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-brandGreen/50 transition-colors placeholder-gray-600">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
          <label class="block text-xs font-semibold text-gray-300 mb-2 uppercase tracking-widest">Phone</label>
          <input id="vol_phone" type="tel" placeholder="+91 98765 43210" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-brandGreen/50 transition-colors placeholder-gray-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-300 mb-2 uppercase tracking-widest">Profession / Skills</label>
          <input id="vol_skills" type="text" placeholder="e.g. Electronics Engineer, Teacher..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-brandGreen/50 transition-colors placeholder-gray-600">
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-300 mb-2 uppercase tracking-widest">How would you like to contribute? *</label>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-1">
          <?php
          $contrib_options = [
            'teach_workshop'   => 'Teach a workshop or class',
            'event_help'       => 'Help with events & organizing',
            'equipment_maint'  => 'Equipment maintenance',
            'mentor_members'   => 'Mentor members & projects',
            'donate_equipment' => 'Donate equipment / tools',
            'donate_materials' => 'Donate materials / components',
            'content_creation' => 'Content creation & documentation',
            'other'            => 'Other (specify below)',
          ];
          foreach ($contrib_options as $val => $label): ?>
          <label class="flex items-center gap-3 cursor-pointer group">
            <input type="checkbox" name="contribution_type[]" value="<?php echo htmlspecialchars($val); ?>" class="w-4 h-4 rounded accent-brandGreen cursor-pointer">
            <span class="text-sm text-gray-300 group-hover:text-white transition-colors"><?php echo htmlspecialchars($label); ?></span>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-300 mb-2 uppercase tracking-widest">Availability & Additional Notes</label>
        <textarea id="vol_message" rows="4" placeholder="Tell us about your availability, specific skills, or what equipment / resources you'd like to donate..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-brandGreen/50 transition-colors placeholder-gray-600 resize-none"></textarea>
      </div>
      <div id="volunteerSuccess" class="hidden p-4 bg-brandGreen/10 border border-brandGreen/30 rounded-xl text-brandGreen text-sm font-semibold text-center">
        ✅ Thank you! We'll be in touch soon about volunteer opportunities.
      </div>
      <div class="text-center">
        <button type="submit" class="px-10 py-3.5 rounded-xl bg-brandGreen text-[#0a0a0a] font-bold text-sm hover:bg-brandDarkGreen transition-all shadow-lg shadow-brandGreen/20 hover:-translate-y-0.5">
          Submit Volunteer Interest <i class="fa-solid fa-arrow-right ml-1"></i>
        </button>
      </div>
    </form>
  </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-brandBlack border-t border-white/5">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
    <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-white">Ready to make a difference?</h2>
    <p class="text-gray-400 text-base max-w-xl mx-auto">Every contribution — no matter how small — helps us keep the lab running and accessible to the next generation of makers in Vadodara.</p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="/contact.php" class="px-8 py-3 rounded-xl bg-brandGreen text-[#0a0a0a] font-bold text-sm hover:bg-brandDarkGreen transition-all shadow-lg shadow-brandGreen/20 hover:-translate-y-0.5">
        <i class="fa-solid fa-envelope mr-2"></i> Contact Us
      </a>
      <a href="/membership.php" class="px-8 py-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-sm transition-all hover:-translate-y-0.5">
        Become a Member
      </a>
    </div>
  </div>
</section>

<script>
function submitVolunteerForm(e) {
  e.preventDefault();
  const btn = e.target.querySelector('button[type="submit"]');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Sending...';

  // Collect data
  const name    = document.getElementById('vol_name').value;
  const email   = document.getElementById('vol_email').value;
  const phone   = document.getElementById('vol_phone').value;
  const skills  = document.getElementById('vol_skills').value;
  const message = document.getElementById('vol_message').value;
  const types   = [...document.querySelectorAll('input[name="contribution_type[]"]:checked')].map(c => c.value).join(', ');

  // Send via contact API
  const body = `Volunteer Interest Form\n\nName: ${name}\nEmail: ${email}\nPhone: ${phone}\nSkills: ${skills}\nContribution Types: ${types}\n\nMessage:\n${message}`;

  fetch('/api.php?action=send_contact', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ name, email, subject: 'Volunteer Interest – Contribute Page', message: body })
  })
  .then(r => r.json())
  .catch(() => ({}))
  .finally(() => {
    document.getElementById('volunteerSuccess').classList.remove('hidden');
    btn.innerHTML = '✅ Submitted!';
    setTimeout(() => { e.target.reset(); btn.disabled = false; btn.innerHTML = 'Submit Volunteer Interest <i class="fa-solid fa-arrow-right ml-1"></i>'; document.getElementById('volunteerSuccess').classList.add('hidden'); }, 5000);
  });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
