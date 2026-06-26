<?php
/**
 * Redesigned Membership Comparison and Upgrade Page
 */
require_once __DIR__ . '/includes/header.php';

// Normalize values from database
$current_membership = strtolower($membership_type ?? 'normal');
$current_status = strtolower($membership_status ?? 'active');
?>

<!-- Include blueimp-md5 library (kept for general utility if needed, though requests are pending approval) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/blueimp-md5/2.19.0/js/md5.min.js"></script>

<!-- Custom Styling Overrides for Orange Accents and Glows -->
<style>
  .orange-gradient-border {
    background: linear-gradient(135deg, #f97316 0%, #ec4899 50%, #ef4444 100%);
  }
  .orange-glow {
    box-shadow: 0 10px 30px -10px rgba(249, 115, 22, 0.2);
  }
  .orange-btn-gradient {
    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
  }
  .orange-btn-gradient:hover {
    background: linear-gradient(135deg, #ea580c 0%, #d97706 100%);
  }
</style>

<!-- Hero Section -->
<section class="relative bg-white py-20 border-b border-gray-100 overflow-hidden text-gray-900">
  <div class="absolute top-0 right-0 w-80 h-80 rounded-full bg-orange-500/5 filter blur-[80px]"></div>
  <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full bg-blue-500/5 filter blur-[80px]"></div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10">
    <span class="text-xs font-bold tracking-widest text-orange-500 uppercase bg-orange-50 px-3 py-1 rounded-full">Flexible Plans</span>
    <h1 class="text-4xl sm:text-6xl font-black font-['Outfit'] tracking-tight text-gray-900 leading-tight">
      Choose the Perfect Plan for <br class="hidden sm:inline" />Your Prototyping Journey
    </h1>
    <p class="text-gray-500 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">
      Unlock state-of-the-art diagnostic labs, dedicated workstations, mentorship programs, and SaaS workspace calendars.
    </p>

    <!-- Global Billing Cycle Toggle (Monthly / Quarterly / Yearly) -->
    <div class="flex justify-center pt-4">
      <div class="inline-flex bg-gray-100 border border-gray-250 p-1 rounded-2xl gap-1 shadow-sm">
        <button type="button" onclick="setGlobalBillingCycle('Monthly')" id="cycleBtnGlobalMonthly" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 bg-white text-gray-800 shadow-sm border border-gray-200/50 focus:outline-none">Monthly</button>
        <button type="button" onclick="setGlobalBillingCycle('Quarterly')" id="cycleBtnGlobalQuarterly" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 text-gray-500 hover:text-gray-800 focus:outline-none">Quarterly <span class="bg-orange-100 text-orange-600 text-[9px] px-1.5 py-0.5 rounded font-black ml-1">10% OFF</span></button>
        <button type="button" onclick="setGlobalBillingCycle('Yearly')" id="cycleBtnGlobalYearly" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 text-gray-500 hover:text-gray-800 focus:outline-none">Yearly <span class="bg-orange-100 text-orange-600 text-[9px] px-1.5 py-0.5 rounded font-black ml-1">20% OFF</span></button>
      </div>
    </div>
  </div>
</section>

<!-- Pricing Cards Row Section -->
<section class="py-20 bg-gray-50 text-gray-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">
      
      <!-- Plan 1: Normal Member (Free) -->
      <div class="bg-white border border-gray-200 rounded-[32px] p-8 flex flex-col justify-between hover:border-gray-300 transition-all text-left shadow-sm hover:shadow-md duration-300 relative group">
        <div class="space-y-6">
          <div class="flex items-center justify-between">
            <div class="w-12 h-12 rounded-2xl bg-gray-50 text-gray-500 flex items-center justify-center border border-gray-100">
              <i class="fa-solid fa-seedling text-lg"></i>
            </div>
            <span class="bg-gray-100 text-gray-500 text-[10px] font-extrabold tracking-wider px-3 py-1 rounded-full uppercase">Basic</span>
          </div>
          
          <div>
            <h3 class="text-xl font-extrabold text-gray-900 font-['Outfit']">Normal Member</h3>
            <p class="text-xs text-gray-500 mt-1">Start exploring resources and events — free forever.</p>
          </div>
          
          <div class="flex items-baseline gap-1 border-b border-gray-100 pb-4">
            <span class="text-4xl font-extrabold text-gray-900 font-['Outfit']">Free</span>
          </div>

          <ul class="space-y-3.5 text-xs text-gray-600 pt-2">
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-green-500 text-sm"></i> Community access</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-green-500 text-sm"></i> Discussion participation</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-green-500 text-sm"></i> View all events</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-green-500 text-sm"></i> Basic member profile</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-green-500 text-sm"></i> Project showcase</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-green-500 text-sm"></i> View blogs & resources</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-green-500 text-sm"></i> Community badge</li>
          </ul>
        </div>
        
        <div class="mt-8 pt-4">
          <?php if (!$is_logged_in): ?>
            <a href="/register.php" class="block w-full text-center py-3.5 rounded-xl font-bold bg-gray-100 hover:bg-gray-200 text-xs text-gray-700 transition-all">Get Started Free</a>
          <?php elseif ($current_membership === 'normal' && $current_status === 'active'): ?>
            <button disabled class="w-full text-center py-3.5 rounded-xl font-bold bg-gray-100 text-xs text-gray-400 cursor-not-allowed">Current Plan</button>
          <?php else: ?>
            <button disabled class="w-full text-center py-3.5 rounded-xl font-bold bg-gray-100 text-xs text-gray-400 cursor-not-allowed">Free Plan</button>
          <?php endif; ?>
        </div>
      </div>

      <!-- Plan 2: Maker Pro (Highlighted Middle Card) -->
      <div class="orange-gradient-border p-[2px] rounded-[34px] flex flex-col justify-between orange-glow relative transition-transform hover:scale-[1.02] duration-300 text-left">
        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-gradient-to-r from-orange-500 to-red-500 text-white text-[9px] font-black uppercase px-4 py-1.5 rounded-full shadow-md z-10 flex items-center gap-1 border border-orange-400/20">
          <i class="fa-solid fa-fire text-[10px]"></i> MOST POPULAR
        </div>
        
        <div class="bg-white rounded-[32px] p-8 h-full flex flex-col justify-between">
          <div class="space-y-6">
            <div class="flex items-center justify-between">
              <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center border border-orange-100">
                <i class="fa-solid fa-crown text-lg"></i>
              </div>
              <span class="bg-orange-50 text-orange-600 text-[10px] font-extrabold tracking-wider px-3 py-1 rounded-full uppercase">Maker Pro</span>
            </div>
            
            <div>
              <h3 class="text-xl font-extrabold text-gray-900 font-['Outfit']">Maker Pro</h3>
              <p class="text-xs text-gray-500 mt-1">Full access to physical workshops, mentors and resources.</p>
            </div>
            
            <div class="flex items-baseline gap-1 border-b border-gray-100 pb-4">
              <span class="text-4xl font-extrabold text-gray-900 font-['Outfit']" id="priceMakerPro">₹299</span>
              <span class="text-xs text-gray-500">/mo</span>
              <span class="text-[10px] text-gray-400 font-medium ml-2" id="billingTextMakerPro">billed monthly</span>
            </div>

            <ul class="space-y-3.5 text-xs text-gray-600 pt-2">
              <li class="flex items-center gap-2.5 font-semibold text-orange-600"><i class="fa-solid fa-star text-sm"></i> Everything in Normal</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> Priority event registration</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> Premium workshops access</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> Downloadable resources</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> Exclusive networking events</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> Premium badge & perks</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> 5 team memberships</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> Direct messaging</li>
              <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i> Member directory access</li>
            </ul>
          </div>
          
          <div class="mt-8 pt-4">
            <?php if (!$is_logged_in): ?>
              <a href="/login.php" class="block w-full text-center py-3.5 rounded-xl font-bold orange-btn-gradient text-xs text-white transition-all shadow-md">Upgrade to Maker Pro</a>
            <?php elseif ($current_membership === 'maker_pro' && $current_status === 'active'): ?>
              <button disabled class="w-full text-center py-3.5 rounded-xl font-bold bg-green-100 text-green-700 text-xs cursor-not-allowed flex items-center justify-center gap-1.5"><i class="fa-solid fa-circle-check"></i> Membership Activated</button>
            <?php elseif ($current_status === 'pending_review' && $current_membership === 'maker_pro'): ?>
              <button disabled class="w-full text-center py-3.5 rounded-xl font-bold bg-yellow-50 text-yellow-600 text-xs cursor-not-allowed flex items-center justify-center gap-1.5"><i class="fa-solid fa-clock"></i> Review Pending</button>
            <?php else: ?>
              <button onclick="openUpgradeModal('Maker Pro')" class="w-full text-center py-3.5 rounded-xl font-bold orange-btn-gradient text-xs text-white transition-all shadow-md">Upgrade to Maker Pro</button>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Plan 3: Workstation Pro -->
      <div class="bg-white border border-gray-200 rounded-[32px] p-8 flex flex-col justify-between hover:border-gray-300 transition-all text-left shadow-sm hover:shadow-md duration-300 relative group">
        <div class="space-y-6">
          <div class="flex items-center justify-between">
            <div class="w-12 h-12 rounded-2xl bg-gray-50 text-gray-500 flex items-center justify-center border border-gray-100">
              <i class="fa-solid fa-building text-lg"></i>
            </div>
            <span class="bg-gray-100 text-gray-500 text-[10px] font-extrabold tracking-wider px-3 py-1 rounded-full uppercase">Workspace</span>
          </div>
          
          <div>
            <h3 class="text-xl font-extrabold text-gray-900 font-['Outfit']">Workstation Pro</h3>
            <p class="text-xs text-gray-500 mt-1">SaaS booking calendar, storage locker & physical workstation desk access.</p>
          </div>
          
          <div class="flex items-baseline gap-1 border-b border-gray-100 pb-4">
            <span class="text-4xl font-extrabold text-gray-900 font-['Outfit']" id="priceWorkstationPro">₹999</span>
            <span class="text-xs text-gray-500">/mo</span>
            <span class="text-[10px] text-gray-400 font-medium ml-2" id="billingTextWorkstationPro">billed monthly</span>
          </div>

          <ul class="space-y-3.5 text-xs text-gray-600 pt-2">
            <li class="flex items-center gap-2.5 font-semibold text-gray-800"><i class="fa-solid fa-check text-sm"></i> Everything in Maker Pro</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Dedicated desk access</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Workspace booking system</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Equipment checkout</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Meeting room access</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Team collaboration tools</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Workspace analytics</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Priority support</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Unlimited team memberships</li>
            <li class="flex items-center gap-2.5"><i class="fa-solid fa-circle-check text-gray-500 text-sm"></i> Workstation dashboard</li>
          </ul>
        </div>
        
        <div class="mt-8 pt-4">
          <?php if (!$is_logged_in): ?>
            <a href="/login.php" class="block w-full text-center py-3.5 rounded-xl font-bold bg-gray-900 hover:bg-black text-xs text-white transition-all shadow-md">Purchase Workspace</a>
          <?php elseif ($current_membership === 'workstation_pro' && $current_status === 'active'): ?>
            <button disabled class="w-full text-center py-3.5 rounded-xl font-bold bg-green-100 text-green-700 text-xs cursor-not-allowed flex items-center justify-center gap-1.5"><i class="fa-solid fa-circle-check"></i> Membership Activated</button>
          <?php elseif ($current_status === 'pending_review' && $current_membership === 'workstation_pro'): ?>
            <button disabled class="w-full text-center py-3.5 rounded-xl font-bold bg-yellow-50 text-yellow-600 text-xs cursor-not-allowed flex items-center justify-center gap-1.5"><i class="fa-solid fa-clock"></i> Review Pending</button>
          <?php else: ?>
            <button onclick="openUpgradeModal('Workstation Pro')" class="w-full text-center py-3.5 rounded-xl font-bold bg-gray-900 hover:bg-black text-xs text-white transition-all shadow-md">Purchase Workspace</button>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-white text-gray-800 border-t border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    <div class="text-center space-y-3">
      <span class="text-xs font-bold text-orange-500 uppercase tracking-widest bg-orange-50 px-3 py-1 rounded-full">Testimonials</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-gray-900 tracking-tight">Loved by Innovators and Teams</h2>
      <p class="text-gray-500 text-xs sm:text-sm max-w-md mx-auto">Hear what our active members say about their experience in the MakerSpace ecosystem.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- Testimonial 1 -->
      <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 space-y-4 text-left">
        <p class="text-gray-600 text-xs sm:text-sm leading-relaxed italic">
          "Maker Pro unlocked the CNC machines and laser cutters for our IoT sensor casing startup. The priority event tickets and resource libraries save us weeks of prototyping effort."
        </p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-orange-500 text-white font-bold flex items-center justify-center text-sm">
            RP
          </div>
          <div>
            <h4 class="font-bold text-xs sm:text-sm text-gray-900">Rajesh Patel</h4>
            <span class="text-[10px] text-gray-400">Founder, AgriSense Solutions</span>
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 space-y-4 text-left">
        <p class="text-gray-600 text-xs sm:text-sm leading-relaxed italic">
          "Having a Workstation Pro plan gave our robotics team a dedicated locker, physical workspaces, and access to advanced soldering stations. The admin activates upgrades manually which works perfectly."
        </p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-blue-500 text-white font-bold flex items-center justify-center text-sm">
            NS
          </div>
          <div>
            <h4 class="font-bold text-xs sm:text-sm text-gray-900">Nisha Sharma</h4>
            <span class="text-[10px] text-gray-400">Project Lead, RoboClean India</span>
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 space-y-4 text-left">
        <p class="text-gray-600 text-xs sm:text-sm leading-relaxed italic">
          "Even the Normal Member free tier is extremely generous. The community forums and blogs keep us inspired, and we upgraded to Pro once we started our commercial phase."
        </p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-emerald-500 text-white font-bold flex items-center justify-center text-sm">
            AS
          </div>
          <div>
            <h4 class="font-bold text-xs sm:text-sm text-gray-900">Amit Shah</h4>
            <span class="text-[10px] text-gray-400">Engineering Student, MSU Vadodara</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Membership FAQs Accordion Section -->
<section class="py-20 bg-gray-50 text-gray-800 border-t border-gray-100">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    <div class="text-center space-y-3">
      <span class="text-xs font-bold text-orange-500 uppercase tracking-widest bg-orange-50 px-3 py-1 rounded-full">FAQ</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold font-['Outfit'] text-gray-900 tracking-tight">Frequently Asked Questions</h2>
      <p class="text-gray-500 text-xs sm:text-sm">Quick answers to common questions regarding offline activation and pricing.</p>
    </div>

    <div class="space-y-4" id="faqAccordion">
      <!-- FAQ 1 -->
      <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transition-all duration-300 hover:border-orange-200">
        <button onclick="toggleFAQ(0)" class="w-full px-6 py-4.5 flex items-center justify-between text-left focus:outline-none group">
          <span class="font-bold text-sm sm:text-base text-gray-800 group-hover:text-black transition-colors">How does the manual upgrade activation work?</span>
          <span class="flex-shrink-0 ml-4 text-gray-400 group-hover:text-orange-500">
            <i class="fa-solid fa-chevron-down text-sm transition-transform duration-300" id="faqIcon-0"></i>
          </span>
        </button>
        <div id="faqContent-0" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <div class="px-6 pb-6 text-gray-500 text-xs sm:text-sm leading-relaxed border-t border-gray-100 pt-4">
            When you click "Submit Upgrade Request", your request is saved in our database in the <strong>PENDING_REVIEW</strong> status. Your current free plan does not change immediately. Once you make the offline bank/cash transfer, the admin will manually approve the request, and your Pro tier benefits will activate instantly.
          </div>
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transition-all duration-300 hover:border-orange-200">
        <button onclick="toggleFAQ(1)" class="w-full px-6 py-4.5 flex items-center justify-between text-left focus:outline-none group">
          <span class="font-bold text-sm sm:text-base text-gray-800 group-hover:text-black transition-colors">What billing options are available?</span>
          <span class="flex-shrink-0 ml-4 text-gray-400 group-hover:text-orange-500">
            <i class="fa-solid fa-chevron-down text-sm transition-transform duration-300" id="faqIcon-1"></i>
          </span>
        </button>
        <div id="faqContent-1" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <div class="px-6 pb-6 text-gray-500 text-xs sm:text-sm leading-relaxed border-t border-gray-100 pt-4">
            We support Monthly, Quarterly (with a 10% discount), and Yearly (with a 20% discount) cycles. You can select your cycle directly in the pricing section toggle or inside the upgrade modal.
          </div>
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transition-all duration-300 hover:border-orange-200">
        <button onclick="toggleFAQ(2)" class="w-full px-6 py-4.5 flex items-center justify-between text-left focus:outline-none group">
          <span class="font-bold text-sm sm:text-base text-gray-800 group-hover:text-black transition-colors">Can I use coupon codes for discounts?</span>
          <span class="flex-shrink-0 ml-4 text-gray-400 group-hover:text-orange-500">
            <i class="fa-solid fa-chevron-down text-sm transition-transform duration-300" id="faqIcon-2"></i>
          </span>
        </button>
        <div id="faqContent-2" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <div class="px-6 pb-6 text-gray-500 text-xs sm:text-sm leading-relaxed border-t border-gray-100 pt-4">
            Yes! During the upgrade checkout popup, you can enter promotional codes. For example, enter the code <strong>MAKER50</strong> to get an instant 50% discount on the calculated payable total.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- "Still have questions?" CTA Section -->
<section class="py-16 bg-white text-gray-800 border-t border-gray-100 text-center">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center mx-auto border border-orange-100">
      <i class="fa-solid fa-circle-question text-lg"></i>
    </div>
    <div class="space-y-2">
      <h3 class="text-2xl font-extrabold text-gray-900 font-['Outfit']">Still have questions?</h3>
      <p class="text-xs sm:text-sm text-gray-500 leading-relaxed max-w-sm mx-auto">
        Can't find the answers you're looking for? Please contact our friendly operations team for manual support.
      </p>
    </div>
    <div>
      <a href="/contact.php" class="inline-block px-6 py-3 rounded-xl border border-gray-300 hover:border-gray-400 text-xs font-bold text-gray-700 bg-white hover:bg-gray-50 transition-all shadow-sm">
        Contact Support
      </a>
    </div>
  </div>
</section>

<!-- High-Fidelity Manual Upgrade Checkout Modal (Stripe/Framer reference styled) -->
<div id="upgradeRequestModal" class="fixed inset-0 bg-[#090909]/80 backdrop-blur-sm z-[9999] hidden flex items-center justify-center p-4">
  <div class="bg-white text-gray-855 w-full max-w-md rounded-[32px] overflow-hidden shadow-2xl border border-gray-100 flex flex-col relative" id="upgradeModalContent">
    
    <!-- Modal Header -->
    <div class="p-6 bg-gradient-to-r from-orange-500 to-red-500 text-white flex items-center justify-between">
      <h3 class="font-extrabold text-base font-['Outfit'] tracking-tight" id="modalPlanTitle">Upgrade to Maker Pro</h3>
      <button onclick="closeUpgradeModal()" class="text-white/80 hover:text-white transition-colors focus:outline-none"><i class="fa-solid fa-xmark text-lg"></i></button>
    </div>

    <!-- Modal Form Phase -->
    <div id="modalFormPhase" class="p-6 space-y-5 text-left">
      <p class="text-xs text-gray-500 leading-relaxed">
        Complete your upgrade request. Our team will review and activate your plan within 24 hours after payment confirmation.
      </p>

      <!-- Billing Cycle Selector (Internal) -->
      <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Billing Cycle</label>
        <div class="grid grid-cols-3 gap-2.5">
          <button type="button" onclick="setModalBillingCycle('Monthly')" id="modalCycleBtnMonthly" class="py-2.5 rounded-xl border-2 border-orange-500 bg-orange-500/5 text-orange-600 font-bold text-xs transition-all focus:outline-none">Monthly</button>
          <button type="button" onclick="setModalBillingCycle('Quarterly')" id="modalCycleBtnQuarterly" class="py-2.5 rounded-xl border border-gray-255 text-gray-500 font-semibold text-xs transition-all focus:outline-none hover:bg-gray-50">Quarterly</button>
          <button type="button" onclick="setModalBillingCycle('Yearly')" id="modalCycleBtnYearly" class="py-2.5 rounded-xl border border-gray-255 text-gray-500 font-semibold text-xs transition-all focus:outline-none hover:bg-gray-50">Yearly</button>
        </div>
      </div>

      <!-- Coupon Code -->
      <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Coupon Code (Optional)</label>
        <div class="flex gap-2">
          <input type="text" id="modalCouponInput" placeholder="Enter coupon code" class="flex-grow bg-white border border-gray-250 rounded-xl px-4 py-2.5 text-xs text-gray-800 focus:outline-none focus:border-orange-500 uppercase">
          <button type="button" onclick="applyModalCoupon()" class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition-all focus:outline-none">Apply</button>
        </div>
        <div id="modalCouponMsg" class="text-[10px] hidden font-semibold"></div>
      </div>

      <!-- Additional Notes -->
      <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Additional Notes</label>
        <textarea id="modalNotesTextarea" rows="2" placeholder="Any specific requirements or notes..." class="w-full bg-white border border-gray-250 rounded-xl px-4 py-2.5 text-xs text-gray-800 focus:outline-none focus:border-orange-500 resize-none font-sans"></textarea>
      </div>

      <!-- Price Summary Box -->
      <div class="bg-gray-50 rounded-2xl p-4.5 border border-gray-100 space-y-2.5">
        <div class="flex justify-between text-xs text-gray-500">
          <span>Plan</span>
          <span class="font-bold text-gray-850" id="summaryPlanName">Maker Pro</span>
        </div>
        <div class="flex justify-between text-xs text-gray-500">
          <span>Billing Cycle</span>
          <span class="font-bold text-gray-850" id="summaryCycleName">Monthly</span>
        </div>
        <div class="border-t border-gray-200 my-2"></div>
        <div class="flex justify-between items-baseline">
          <span class="text-xs font-bold text-gray-800">Total Amount</span>
          <span class="text-xl font-extrabold text-orange-500 font-['Outfit']" id="summaryTotalAmount">₹299</span>
        </div>
        <div class="text-[9px] text-gray-400 leading-normal">
          Payment via bank transfer / offline. Admin will verify and activate within 24 hours.
        </div>
      </div>

      <!-- Orange CTA Button -->
      <button type="button" onclick="sendUpgradeRequest()" id="modalSubmitBtn" class="w-full py-4 rounded-2xl orange-btn-gradient text-white font-bold text-xs shadow-lg shadow-orange-500/10 hover:shadow-orange-500/25 transition-all flex items-center justify-center gap-1.5 focus:outline-none">
        <i class="fa-solid fa-paper-plane text-xs"></i> Submit Upgrade Request
      </button>
    </div>

    <!-- Modal Success Phase -->
    <div id="modalSuccessPhase" class="p-8 space-y-6 text-center hidden">
      <div class="w-16 h-16 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center text-3xl mx-auto border border-green-200 animate-bounce">
        <i class="fa-solid fa-circle-check text-green-600"></i>
      </div>
      
      <div class="space-y-2">
        <h4 class="text-lg font-extrabold text-gray-900 font-['Outfit']">Request Logged Successfully!</h4>
        <p class="text-xs text-gray-500 leading-relaxed" id="successNoticeText">
          Your upgrade request has been submitted. Admin will verify payment and activate your membership within 24 hours.
        </p>
      </div>

      <!-- Bank Transfer Card -->
      <div class="bg-gray-50 rounded-2xl p-5 border border-gray-150 text-left space-y-2 text-xs text-gray-600 font-sans">
        <div class="flex justify-between border-b border-gray-200/60 pb-2 font-bold text-gray-800">
          <span>Payable Amount:</span>
          <span class="text-orange-500 text-sm" id="payableFinalAmount">₹299</span>
        </div>
        <div class="flex justify-between pt-1">
          <span class="text-gray-400">Bank Name:</span>
          <span class="font-semibold text-gray-800">HDFC Bank Ltd</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-400">Account Name:</span>
          <span class="font-semibold text-gray-800">Yuvalay MakerSpace Vadodara</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-400">Account Number:</span>
          <span class="font-mono font-bold text-gray-800">50200012345678</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-400">IFSC Code:</span>
          <span class="font-mono font-bold text-gray-800">HDFC0000123</span>
        </div>
      </div>

      <button type="button" onclick="window.location.reload()" class="w-full py-3.5 rounded-2xl bg-gray-900 hover:bg-black text-white font-bold text-xs transition-all shadow-md focus:outline-none">
        Understood, Close
      </button>
    </div>

    <!-- Spinner Loading Overlay -->
    <div id="modalLoadingOverlay" class="absolute inset-0 bg-white/95 z-30 hidden flex flex-col items-center justify-center space-y-4">
      <div class="relative w-14 h-14">
        <div class="absolute inset-0 rounded-full border-4 border-gray-100"></div>
        <div class="absolute inset-0 rounded-full border-4 border-t-orange-500 animate-spin"></div>
      </div>
      <div class="text-center">
        <h4 class="font-extrabold text-sm text-gray-800">Submitting Request...</h4>
        <p class="text-[10px] text-gray-400 mt-1 max-w-[200px]">Registering upgrade order with the administrative panel. Please do not close.</p>
      </div>
    </div>

  </div>
</div>

<!-- Upgrade & Page Dynamic Logic Scripts -->
<script>
  let activePlan = 'Maker Pro';
  let activeGlobalCycle = 'Monthly';
  let activeModalCycle = 'Monthly';
  let currentPayablePrice = 299;

  // Plan pricing matrices
  const planPrices = {
      'Maker Pro': {
          'Monthly': 299,
          'Quarterly': 269, // ₹807 billed quarterly
          'Yearly': 239     // ₹2,870 billed yearly
      },
      'Workstation Pro': {
          'Monthly': 999,
          'Quarterly': 899, // ₹2,697 billed quarterly
          'Yearly': 799     // ₹9,590 billed yearly
      }
  };

  // 1. Segment Cycle Toggle functions
  function setGlobalBillingCycle(cycle) {
      activeGlobalCycle = cycle;
      
      // Update toggle buttons active styles
      ['Monthly', 'Quarterly', 'Yearly'].forEach(c => {
          const btn = document.getElementById(`cycleBtnGlobal${c}`);
          if (c === cycle) {
              btn.className = "px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 bg-white text-gray-800 shadow-sm border border-gray-200/50 focus:outline-none";
          } else {
              btn.className = "px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-200 text-gray-500 hover:text-gray-800 focus:outline-none";
          }
      });
      
      // Adjust prices on cards
      updateCardsPricingText();
  }

  function updateCardsPricingText() {
      const proRate = planPrices['Maker Pro'][activeGlobalCycle];
      const workRate = planPrices['Workstation Pro'][activeGlobalCycle];
      
      document.getElementById('priceMakerPro').innerText = `₹${proRate}`;
      document.getElementById('priceWorkstationPro').innerText = `₹${workRate}`;
      
      const cycleTexts = {
          'Monthly': 'billed monthly',
          'Quarterly': `₹${(proRate * 3).toLocaleString('en-IN')} billed quarterly`,
          'Yearly': `₹${(proRate * 12).toLocaleString('en-IN')} billed yearly`
      };
      
      const workstationCycleTexts = {
          'Monthly': 'billed monthly',
          'Quarterly': `₹${(workRate * 3).toLocaleString('en-IN')} billed quarterly`,
          'Yearly': `₹${(workRate * 12).toLocaleString('en-IN')} billed yearly`
      };
      
      document.getElementById('billingTextMakerPro').innerText = cycleTexts[activeGlobalCycle];
      document.getElementById('billingTextWorkstationPro').innerText = workstationCycleTexts[activeGlobalCycle];
  }

  // 2. Checkout Modal Controllers
  function openUpgradeModal(planName) {
      activePlan = planName;
      activeModalCycle = activeGlobalCycle; // Sync with global toggle initially
      
      document.getElementById("modalPlanTitle").innerText = `Upgrade to ${planName}`;
      document.getElementById("summaryPlanName").innerText = planName;
      
      // Reset inputs & message
      document.getElementById("modalCouponInput").value = '';
      document.getElementById("modalNotesTextarea").value = '';
      document.getElementById("modalCouponMsg").classList.add("hidden");
      
      // Show form phase
      document.getElementById("modalFormPhase").classList.remove("hidden");
      document.getElementById("modalSuccessPhase").classList.add("hidden");
      document.getElementById("modalLoadingOverlay").classList.add("hidden");
      
      // Select correct cycle button
      setModalBillingCycle(activeModalCycle);
      
      // Show overlay modal container
      document.getElementById("upgradeRequestModal").classList.remove("hidden");
  }

  function closeUpgradeModal() {
      document.getElementById("upgradeRequestModal").classList.add("hidden");
  }

  function setModalBillingCycle(cycle) {
      activeModalCycle = cycle;
      document.getElementById("summaryCycleName").innerText = cycle;
      
      // Style buttons
      ['Monthly', 'Quarterly', 'Yearly'].forEach(c => {
          const btn = document.getElementById(`modalCycleBtn${c}`);
          if (c === cycle) {
              btn.className = "py-2.5 rounded-xl border-2 border-orange-500 bg-orange-500/5 text-orange-600 font-bold text-xs transition-all focus:outline-none";
          } else {
              btn.className = "py-2.5 rounded-xl border border-gray-255 text-gray-500 font-semibold text-xs transition-all focus:outline-none hover:bg-gray-50";
          }
      });
      
      recalculateModalPrice();
  }

  function recalculateModalPrice() {
      const baseRate = planPrices[activePlan][activeModalCycle];
      let multiplier = 1;
      if (activeModalCycle === 'Quarterly') multiplier = 3;
      if (activeModalCycle === 'Yearly') multiplier = 12;
      
      currentPayablePrice = baseRate * multiplier;
      document.getElementById("summaryTotalAmount").innerText = `₹${currentPayablePrice.toLocaleString('en-IN')}`;
  }

  function applyModalCoupon() {
      const code = document.getElementById("modalCouponInput").value.trim().toUpperCase();
      const msg = document.getElementById("modalCouponMsg");
      msg.classList.remove("hidden");
      
      // Reset price calculation
      recalculateModalPrice();
      
      if (code === 'MAKER50') {
          const discount = Math.round(currentPayablePrice * 0.5);
          currentPayablePrice = currentPayablePrice - discount;
          document.getElementById("summaryTotalAmount").innerText = `₹${currentPayablePrice.toLocaleString('en-IN')}`;
          
          msg.className = "text-[10px] font-semibold text-green-600 mt-1";
          msg.innerText = "Coupon MAKER50 applied! 50% discount has been successfully activated.";
      } else if (code === "") {
          msg.className = "text-[10px] font-semibold text-red-500 mt-1";
          msg.innerText = "Please enter a valid coupon code.";
      } else {
          msg.className = "text-[10px] font-semibold text-red-500 mt-1";
          msg.innerText = "Invalid or expired coupon code.";
      }
  }

  function sendUpgradeRequest() {
      document.getElementById("modalLoadingOverlay").classList.remove("hidden");
      
      const coupon = document.getElementById("modalCouponInput").value.trim();
      const notes = document.getElementById("modalNotesTextarea").value.trim();
      
      const formData = new FormData();
      formData.append("membership_type", activePlan);
      formData.append("billing_cycle", activeModalCycle);
      formData.append("coupon_code", coupon);
      formData.append("notes", notes);
      
      fetch("/api.php?action=create-membership-order", {
          method: "POST",
          body: formData
      })
      .then(res => res.json())
      .then(data => {
          setTimeout(() => {
              document.getElementById("modalLoadingOverlay").classList.add("hidden");
              if (data.status === "success") {
                  // Render success price details
                  document.getElementById("payableFinalAmount").innerText = `₹${currentPayablePrice.toLocaleString('en-IN')}`;
                  document.getElementById("successNoticeText").innerText = data.message;
                  
                  // Transition view layout
                  document.getElementById("modalFormPhase").classList.add("hidden");
                  document.getElementById("modalSuccessPhase").classList.remove("hidden");
              } else {
                  alert("Submission failed: " + data.message);
              }
          }, 1200);
      })
      .catch(err => {
          console.error(err);
          document.getElementById("modalLoadingOverlay").classList.add("hidden");
          alert("An error occurred during submission.");
      });
  }

  // 3. FAQ Accordion handler
  function toggleFAQ(index) {
      const content = document.getElementById(`faqContent-${index}`);
      const icon = document.getElementById(`faqIcon-${index}`);
      
      const allContents = document.querySelectorAll('[id^="faqContent-"]');
      const allIcons = document.querySelectorAll('[id^="faqIcon-"]');
      
      allContents.forEach((c, idx) => {
          if (idx !== index) {
              c.style.maxHeight = null;
              allIcons[idx].classList.remove('rotate-180');
          }
      });

      if (content.style.maxHeight) {
          content.style.maxHeight = null;
          icon.classList.remove('rotate-180');
      } else {
          content.style.maxHeight = content.scrollHeight + "px";
          icon.classList.add('rotate-180');
      }
  }

  // Initialize display rates
  window.onload = function() {
      updateCardsPricingText();
  }
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
