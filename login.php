<?php
/**
 * User Login Page Template
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0);
    session_start();
}

// Clear temporary password reset session keys if they return to login
if (isset($_SESSION['otp_verified_reset']) || isset($_SESSION['reset_email'])) {
    unset($_SESSION['reset_email']);
    unset($_SESSION['simulated_otp']);
    unset($_SESSION['otp_verified_reset']);
    unset($_SESSION['otp_verified']);
    unset($_SESSION['reset_user_id']);
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: /index.php");
    exit;
}

$redirect = $_GET['redirect'] ?? '/index.php';

require_once __DIR__ . '/includes/header.php';
?>
<!-- Google Identity Services SDK -->
<script src="https://accounts.google.com/gsi/client" async defer></script>

<!-- Login Section -->
<section class="min-h-[calc(100vh-80px)] flex items-center bg-[#090909] py-16 relative overflow-hidden">
  <!-- Glowing meshes -->
  <div class="absolute top-1/4 left-1/4 w-72 h-72 rounded-full bg-brandGreen/5 filter blur-[90px] pointer-events-none"></div>
  
  <div class="max-w-md w-full mx-auto px-4 relative z-10">
    <div class="glass border border-white/10 p-8 sm:p-10 rounded-[36px] space-y-6 shadow-2xl relative overflow-hidden">
      <!-- Glow -->
      <div class="absolute -right-16 -top-16 w-32 h-32 rounded-full bg-brandGreen/5 pointer-events-none"></div>
      
      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center mx-auto text-brandGreen">
          <i class="fa-solid fa-lock-open text-xl"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-white font-['Outfit']">Member Login</h1>
        <p class="text-xs text-gray-500">Access your dashboard, tickets and certificates.</p>
      </div>

      <!-- Error Toast alert (local inside form) -->
      <div id="loginError" class="hidden p-3.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-semibold rounded-xl text-left">
        <!-- Injected -->
      </div>

      <!-- Form -->
      <form id="loginForm" class="space-y-4 text-sm text-left">
        <input type="hidden" name="redirect" id="redirectUrl" value="<?php echo htmlspecialchars($redirect); ?>">
        
        <div>
          <label class="block text-gray-400 font-semibold mb-1">Email Address</label>
          <div class="relative">
            <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
            <input type="email" name="email" required placeholder="name@email.com" class="w-full bg-brandBlack border border-white/10 rounded-xl pl-11 pr-4 py-3.5 text-white focus:outline-none focus:border-brandGreen text-sm">
          </div>
        </div>

        <div>
          <div class="flex justify-between items-center mb-1">
            <label class="block text-gray-400 font-semibold">Password</label>
            <a href="/forgot-password.php" class="text-xs text-brandGreen hover:underline">Forgot Password?</a>
          </div>
          <div class="relative">
            <i class="fa-solid fa-key absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
            <input type="password" name="password" required placeholder="••••••••" class="w-full bg-brandBlack border border-white/10 rounded-xl pl-11 pr-4 py-3.5 text-white focus:outline-none focus:border-brandGreen text-sm">
          </div>
        </div>

        <div class="flex items-center justify-between text-xs text-gray-500 pt-1">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" class="accent-brandGreen"> Remember Me
          </label>
        </div>

        <button type="submit" class="w-full text-center py-4 bg-[#8DC63F] hover:bg-[#73a11c] text-brandBlack font-extrabold text-xs rounded-xl shadow-lg shadow-brandGreen/15 transition-all">
          Sign In
        </button>
      </form>

      <!-- Google login integration -->
      <?php $google_client_id = getSetting('google_client_id', ''); ?>
      <div class="space-y-4">
        <div class="relative flex py-2 items-center">
            <div class="flex-grow border-t border-white/5"></div>
            <span class="flex-shrink mx-4 text-[10px] text-gray-600 font-bold uppercase tracking-widest">or login with</span>
            <div class="flex-grow border-t border-white/5"></div>
        </div>

        <?php if (!empty($google_client_id)): ?>
          <div id="googleBtnContainer" class="w-full flex justify-center overflow-hidden rounded-xl"></div>
        <?php else: ?>
          <button onclick="alert('Google Sign-In is not configured yet. Set Google Client ID in the Admin Panel.')" class="w-full text-center py-3 bg-brandBlack hover:bg-white/5 border border-white/10 rounded-xl text-gray-400 hover:text-white font-semibold text-xs transition-all flex items-center justify-center gap-2">
            <i class="fa-brands fa-google text-sm"></i> Google Sign-In (Pending Setup)
          </button>
        <?php endif; ?>
      </div>

      <div class="text-center text-xs text-gray-500 pt-2 border-t border-white/5">
        Don't have an account? <a href="/register.php" class="text-brandGreen hover:underline font-bold">Register / Join Us</a>
      </div>

    </div>
  </div>
</section>

<!-- Handler -->
<script>
    const form = document.getElementById("loginForm");
    if (form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const errDiv = document.getElementById("loginError");

            fetch("/api.php?action=login", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    errDiv.classList.add("hidden");
                    const redirectUrl = document.getElementById("redirectUrl").value;
                    window.location.href = redirectUrl;
                } else {
                    errDiv.innerText = data.message;
                    errDiv.classList.remove("hidden");
                }
            })
            .catch(err => {
                console.error(err);
                errDiv.innerText = "Network connection failed. Please check local database port.";
                errDiv.classList.remove("hidden");
            });
        });
    }

    function handleCredentialResponse(response) {
        const errDiv = document.getElementById("loginError");
        if (!response.credential) {
            errDiv.innerText = "Failed to obtain Google login credentials.";
            errDiv.classList.remove("hidden");
            return;
        }

        const formData = new FormData();
        formData.append("credential", response.credential);

        fetch("/api.php?action=google-login", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                errDiv.classList.add("hidden");
                const redirectUrl = document.getElementById("redirectUrl").value;
                window.location.href = redirectUrl;
            } else {
                errDiv.innerText = data.message;
                errDiv.classList.remove("hidden");
            }
        })
        .catch(err => {
            console.error(err);
            errDiv.innerText = "Network connection failed during Google Authentication.";
            errDiv.classList.remove("hidden");
        });
    }

    <?php if (!empty($google_client_id)): ?>
    window.addEventListener('load', () => {
        if (typeof google !== 'undefined') {
            google.accounts.id.initialize({
                client_id: "<?php echo htmlspecialchars($google_client_id); ?>",
                callback: handleCredentialResponse,
                auto_select: false
            });
            google.accounts.id.renderButton(
                document.getElementById("googleBtnContainer"),
                { 
                    theme: "dark", 
                    size: "large", 
                    width: document.getElementById("googleBtnContainer").clientWidth || 380,
                    text: "continue_with",
                    shape: "rectangular"
                }
            );
            google.accounts.id.prompt(); // Shows Google One Tap prompt
        } else {
            console.error("Google Identity Services script failed to load.");
        }
    });
    <?php endif; ?>
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
