<?php
/**
 * Verify OTP & Reset Password Page Template
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0);
    session_start();
}

// Redirect if already logged in but not in reset flow
if (isset($_SESSION['user_id']) && !isset($_SESSION['otp_verified_reset'])) {
    header("Location: /index.php");
    exit;
}

// Must have an active reset email session
if (!isset($_SESSION['reset_email'])) {
    header("Location: /forgot-password.php");
    exit;
}

require_once __DIR__ . '/config/db.php';
$dbObj = new Database();
$conn = $dbObj->getConnection();

// Define getSetting if not loaded yet
if (!function_exists('getSetting')) {
    function getSetting($key, $default = '') {
        global $conn;
        if (!$conn) return $default;
        try {
            $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = :key");
            $stmt->execute(['key' => $key]);
            $row = $stmt->fetch();
            return $row ? $row['setting_value'] : $default;
        } catch (Exception $e) {
            return $default;
        }
    }
}


$error = '';
$success = '';
$email = $_SESSION['reset_email'];
$is_verified = isset($_SESSION['otp_verified_reset']) && $_SESSION['otp_verified_reset'] === true;

// Step 1: Verify OTP Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify_otp') {
    $otp_input = trim($_POST['otp'] ?? '');

    if (empty($otp_input)) {
        $error = 'Please enter the 6-digit OTP code.';
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user) {
                if ($user['reset_otp'] !== $otp_input) {
                    $error = 'Incorrect verification code. Please try again.';
                } elseif (strtotime($user['otp_expiry']) < time()) {
                    $error = 'This OTP has expired. Please request a new code.';
                } else {
                    // Set temporary session flags (DO NOT log in yet)
                    $_SESSION['otp_verified'] = true;
                    $_SESSION['reset_user_id'] = $user['id'];
                    $_SESSION['otp_verified_reset'] = true;
                    $is_verified = true;
                    $success = 'OTP verified successfully! Please choose a new password below.';
                }
            } else {
                $error = 'User account not found.';
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Step 2: Set New Password Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset_password') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$is_verified || !isset($_SESSION['reset_user_id'])) {
        $error = 'Session authentication error. Please verify OTP again.';
    } elseif (empty($password) || empty($confirm_password)) {
        $error = 'Please fill out all password fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || (!preg_match('/[0-9]/', $password) && !preg_match('/[^A-Za-z0-9]/', $password))) {
        $error = 'Password must be at least 8 characters long and contain uppercase, lowercase, and numeric or special characters.';
    } else {
        try {
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password_hash = :pwd, reset_otp = NULL, otp_expiry = NULL WHERE id = :id");
            $stmt->execute([
                'pwd' => $new_hash,
                'id' => $_SESSION['reset_user_id']
            ]);

            // Log the user in now that password is secure
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['reset_user_id']]);
            $user = $stmt->fetch();
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
            }

            // Clear reset sessions
            unset($_SESSION['reset_email']);
            unset($_SESSION['simulated_otp']);
            unset($_SESSION['otp_verified_reset']);
            unset($_SESSION['otp_verified']);
            unset($_SESSION['reset_user_id']);

            // Redirect with success flash alert
            $_SESSION['flash_success'] = 'Password updated successfully! Welcome to the home page.';
            header("Location: /index.php");
            exit;
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

if ($is_verified) {
    $primary_color = getSetting("design_primary_color", "#8DC63F");
    $secondary_color = getSetting("design_secondary_color", "#6DA52A");
    $bg_color = getSetting("design_bg_color", "#090909");
    $card_bg_color = getSetting("design_card_bg_color", "#151515");
    $text_color = getSetting("design_text_color", "#FFFFFF");
    $accent_color = getSetting("design_accent_color", "#3B82F6");
    $border_radius = getSetting("design_border_radius", "16px");
    $font_family = getSetting("design_font_family", "'Inter', sans-serif");
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Set New Password | <?php echo htmlspecialchars(getSetting('design_site_name', 'Yuvalay MakerSpace')); ?></title>
      <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars(getSetting('design_favicon_url', '/favicon.ico')); ?>">
      <script src="https://cdn.tailwindcss.com"></script>
      <script>
        tailwind.config = {
          theme: {
            extend: {
              colors: {
                brandGreen: '<?php echo $primary_color; ?>',
                brandDarkGreen: '<?php echo $secondary_color; ?>',
                brandBlack: '<?php echo $bg_color; ?>',
                brandDarkGray: '<?php echo $card_bg_color; ?>',
                brandLightGray: '<?php echo $text_color; ?>',
              }
            }
          }
        }
      </script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
      <style>
        :root {
          --color-primary: <?php echo $primary_color; ?>;
          --color-primary-dark: <?php echo $secondary_color; ?>;
          --color-accent: <?php echo $accent_color; ?>;
          --color-bg-dark: <?php echo $bg_color; ?>;
          --color-card-dark: <?php echo $card_bg_color; ?>;
          --color-text-light: <?php echo $text_color; ?>;
          --border-radius: <?php echo $border_radius; ?>;
          font-family: <?php echo $font_family; ?> !important;
        }
        html, body {
          font-family: <?php echo $font_family; ?> !important;
          background-color: var(--color-bg-dark) !important;
          color: var(--color-text-light) !important;
        }
        .glass {
          background: rgba(255, 255, 255, 0.03);
          backdrop-filter: blur(20px);
          -webkit-backdrop-filter: blur(20px);
        }
        .rounded-2xl, .rounded-3xl, .rounded-\[32px\], .rounded-\[40px\], .rounded-xl {
          border-radius: var(--border-radius) !important;
        }
      </style>
    </head>
    <body class="bg-brandBlack text-brandLightGray antialiased min-h-screen flex flex-col">
      <main class="flex-grow">
        <!-- Choose New Password Section -->
        <section class="min-h-screen flex items-center bg-[#090909] py-16 relative overflow-hidden">
          <div class="absolute top-1/4 left-1/4 w-72 h-72 rounded-full bg-brandGreen/5 filter blur-[90px] pointer-events-none"></div>
          
          <div class="max-w-md w-full mx-auto px-4 relative z-10">
            <div class="glass border border-white/10 p-8 sm:p-10 rounded-[36px] space-y-6 shadow-2xl relative overflow-hidden">
              <!-- Glow -->
              <div class="absolute -right-16 -top-16 w-32 h-32 rounded-full bg-brandGreen/5 pointer-events-none"></div>
              
              <div class="text-center space-y-2">
                <div class="w-12 h-12 rounded-xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center mx-auto text-brandGreen">
                  <i class="fa-solid fa-key text-xl"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-white font-['Outfit']">Set New Password</h1>
                <p class="text-xs text-gray-500">Choose a secure new password for your account.</p>
              </div>

              <?php if (!empty($error)): ?>
                <div class="p-3.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-semibold rounded-xl text-left">
                  <?php echo htmlspecialchars($error); ?>
                </div>
              <?php endif; ?>

              <?php if (!empty($success)): ?>
                <div class="p-3.5 bg-brandGreen/10 border border-brandGreen/20 text-brandGreen text-xs font-semibold rounded-xl text-left">
                  <?php echo htmlspecialchars($success); ?>
                </div>
              <?php endif; ?>

              <!-- STEP 2: Choose New Password Form -->
              <form method="POST" class="space-y-4 text-sm text-left">
                <input type="hidden" name="action" value="reset_password">
                
                <div>
                  <label class="block text-gray-400 font-semibold mb-1">New Password</label>
                  <input type="password" name="password" required placeholder="••••••••" class="w-full bg-brandBlack border border-white/10 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-brandGreen text-sm">
                </div>

                <div>
                  <label class="block text-gray-400 font-semibold mb-1">Confirm New Password</label>
                  <input type="password" name="confirm_password" required placeholder="••••••••" class="w-full bg-brandBlack border border-white/10 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-brandGreen text-sm">
                </div>

                <button type="submit" class="w-full text-center py-4 bg-[#8DC63F] hover:bg-[#73a11c] text-brandBlack font-extrabold text-xs rounded-xl shadow-lg shadow-brandGreen/15 transition-all">
                  Update Password & Go to Dashboard
                </button>

                <a href="login.php" class="text-gray-500 hover:text-gray-700 text-sm mt-4 block text-center transition-colors">Cancel and Return to Login</a>
              </form>

            </div>
          </div>
        </section>
      </main>
    </body>
    </html>
    <?php
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Verify OTP / Reset Password Section -->
<section class="min-h-[calc(100vh-80px)] flex items-center bg-[#090909] py-16 relative overflow-hidden">
  <div class="absolute top-1/4 left-1/4 w-72 h-72 rounded-full bg-brandGreen/5 filter blur-[90px] pointer-events-none"></div>
  
  <div class="max-w-md w-full mx-auto px-4 relative z-10">
    <div class="glass border border-white/10 p-8 sm:p-10 rounded-[36px] space-y-6 shadow-2xl relative overflow-hidden">
      <!-- Glow -->
      <div class="absolute -right-16 -top-16 w-32 h-32 rounded-full bg-brandGreen/5 pointer-events-none"></div>
      
      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center mx-auto text-brandGreen">
          <?php if (!$is_verified): ?>
            <i class="fa-solid fa-shield-halved text-xl"></i>
          <?php else: ?>
            <i class="fa-solid fa-key text-xl"></i>
          <?php endif; ?>
        </div>
        <h1 class="text-2xl font-extrabold text-white font-['Outfit']">
          <?php echo !$is_verified ? 'Verify OTP Code' : 'Set New Password'; ?>
        </h1>
        <p class="text-xs text-gray-500">
          <?php echo !$is_verified ? 'Enter the 6-digit verification code sent to your email address.' : 'Choose a secure new password for your account.'; ?>
        </p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="p-3.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-semibold rounded-xl text-left">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="p-3.5 bg-brandGreen/10 border border-brandGreen/20 text-brandGreen text-xs font-semibold rounded-xl text-left">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <?php if (!$is_verified): ?>
        <!-- STEP 1: Verify OTP Form -->
        <form id="otpVerifyForm" method="POST" class="space-y-4 text-sm text-left">
          <input type="hidden" name="action" value="verify_otp">
          <div>
            <label class="block text-gray-400 font-semibold mb-1">Enter 6-Digit OTP</label>
            <div class="relative">
              <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
              <input type="text" name="otp" maxlength="6" required placeholder="123456" class="w-full bg-brandBlack border border-white/10 rounded-xl pl-11 pr-4 py-3.5 text-white tracking-widest text-center focus:outline-none focus:border-brandGreen text-base font-extrabold">
            </div>
            
            <!-- Countdown Timer Container -->
            <div class="flex justify-between items-center text-[10px] text-gray-500 mt-2.5 px-1">
              <span>Code expires in:</span>
              <span id="countdown_timer" class="font-bold text-brandGreen tracking-wider">02:00</span>
            </div>
          </div>

          <button type="submit" class="w-full text-center py-4 bg-[#8DC63F] hover:bg-[#73a11c] text-brandBlack font-extrabold text-xs rounded-xl shadow-lg shadow-brandGreen/15 transition-all">
            Verify & Sign In
          </button>
        </form>

        <div id="resend_otp_div" class="hidden text-center text-xs text-red-400 mt-4 pt-2 border-t border-white/5">
          This code has expired. <a href="/forgot-password.php" class="text-brandGreen hover:underline font-bold">Resend OTP</a>
        </div>

        <div id="request_code_link" class="text-center text-xs text-gray-500 pt-2 border-t border-white/5">
          Didn't get code? <a href="/forgot-password.php" class="text-brandGreen hover:underline font-bold">Request New Code</a>
        </div>

      <?php else: ?>
        <!-- STEP 2: Choose New Password Form -->
        <form method="POST" class="space-y-4 text-sm text-left">
          <input type="hidden" name="action" value="reset_password">
          
          <div>
            <label class="block text-gray-400 font-semibold mb-1">New Password</label>
            <input type="password" name="password" required placeholder="••••••••" class="w-full bg-brandBlack border border-white/10 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-brandGreen text-sm">
          </div>

          <div>
            <label class="block text-gray-400 font-semibold mb-1">Confirm New Password</label>
            <input type="password" name="confirm_password" required placeholder="••••••••" class="w-full bg-brandBlack border border-white/10 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-brandGreen text-sm">
          </div>

          <button type="submit" class="w-full text-center py-4 bg-[#8DC63F] hover:bg-[#73a11c] text-brandBlack font-extrabold text-xs rounded-xl shadow-lg shadow-brandGreen/15 transition-all">
            Update Password & Go to Dashboard
          </button>

          <a href="login.php" class="text-gray-500 hover:text-gray-700 text-sm mt-4 block text-center transition-colors">Cancel and Return to Login</a>
        </form>
      <?php endif; ?>

    </div>
  </div>
</section>

<!-- Countdown Script -->
<script>
    <?php if (!$is_verified): ?>
    document.addEventListener('DOMContentLoaded', () => {
        let duration = 120; // 2 minutes in seconds
        const timerDisplay = document.getElementById('countdown_timer');
        const otpInput = document.querySelector('input[name="otp"]');
        const submitBtn = document.querySelector('#otpVerifyForm button[type="submit"]');
        const resendDiv = document.getElementById('resend_otp_div');
        const requestCodeLink = document.getElementById('request_code_link');

        const interval = setInterval(() => {
            let minutes = Math.floor(duration / 60);
            let seconds = duration % 60;

            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;

            if (timerDisplay) {
                timerDisplay.textContent = minutes + ':' + seconds;
            }

            if (--duration < 0) {
                clearInterval(interval);
                if (timerDisplay) {
                    timerDisplay.textContent = '00:00';
                    timerDisplay.classList.remove('text-brandGreen');
                    timerDisplay.classList.add('text-red-400');
                }
                
                // Disable inputs
                if (otpInput) {
                    otpInput.disabled = true;
                    otpInput.classList.add('opacity-50', 'cursor-not-allowed');
                    otpInput.placeholder = 'EXPIRED';
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                }
                // Show resend link and hide request code link
                if (resendDiv) {
                    resendDiv.classList.remove('hidden');
                }
                if (requestCodeLink) {
                    requestCodeLink.classList.add('hidden');
                }
            }
        }, 1000);
    });
    <?php endif; ?>
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
