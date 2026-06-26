<?php
/**
 * Forgot Password Page Template
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0);
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: /index.php");
    exit;
}

// =========================================================================
// SMTP CONFIGURATION (GMAIL SETUP)
// Replace these with your actual credentials to send real emails!
// =========================================================================
define('SMTP_USER', 'krishdalal230706@gmail.com');       // E.g., 'yourname@gmail.com'
define('SMTP_PASS', 'djtl mcsi twkw yshh');  // E.g., 'abcd efgh ijkl mnop' (16-char app password)
// =========================================================================


require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $error = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user) {
                // Generate secure 6-digit numeric OTP
                $otp = sprintf("%06d", mt_rand(0, 999999));
                $expiry = date('Y-m-d H:i:s', strtotime('+2 minutes'));

                // Save to users table
                $upd = $conn->prepare("UPDATE users SET reset_otp = :otp, otp_expiry = :expiry WHERE id = :id");
                $upd->execute([
                    'otp' => $otp,
                    'expiry' => $expiry,
                    'id' => $user['id']
                ]);

                // Hardcoded Gmail SMTP Configuration
                $smtp_username = SMTP_USER;
                $smtp_password = SMTP_PASS;
                $smtp_host = 'smtp.gmail.com';
                $smtp_port = 587;
                $smtp_secure = 'tls';
                $site_name = getSetting('design_site_name', 'MakerSpace Support');

                // Send email using PHPMailer
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = $smtp_host;
                    $mail->SMTPAuth   = true;
                    $mail->Username   = $smtp_username;
                    $mail->Password   = $smtp_password;
                    $mail->SMTPSecure = $smtp_secure;
                    $mail->Port       = $smtp_port;

                    $mail->setFrom($smtp_username, $site_name);
                    $mail->addAddress($email, $user['name']);

                    $mail->isHTML(true);
                    $mail->Subject = 'Your MakerSpace Verification Code';
                    $mail->Body    = "
                        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 8px;'>
                            <h2 style='color: #8DC63F; text-align: center;'>MakerSpace Password Reset</h2>
                            <p>Hello " . htmlspecialchars($user['name']) . ",</p>
                            <p>You requested to reset your password. Please use the following 6-digit verification code to complete your request:</p>
                            <div style='text-align: center; margin: 30px 0;'>
                                <span style='font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #333; background: #f5f5f5; padding: 10px 20px; border-radius: 6px; border: 1px solid #ddd;'>" . $otp . "</span>
                            </div>
                            <p>This verification code is valid for 2 minutes. If you did not make this request, please ignore this email.</p>
                            <hr style='border: 0; border-top: 1px solid #eee;' />
                            <p style='font-size: 11px; color: #999; text-align: center;'>MakerSpace Innovations Lab</p>
                        </div>
                    ";

                    $mail->send();

                    // Store in session for verification stage (do not store simulated_otp)
                    $_SESSION['reset_email'] = $email;

                    // Redirect to verify-otp page
                    header("Location: /verify-otp.php");
                    exit;
                } catch (Exception $e) {
                    $error = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                $error = 'No account associated with that email address.';
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Forgot Password Section -->
<section class="min-h-[calc(100vh-80px)] flex items-center bg-[#090909] py-16 relative overflow-hidden">
  <div class="absolute top-1/4 left-1/4 w-72 h-72 rounded-full bg-brandGreen/5 filter blur-[90px] pointer-events-none"></div>
  
  <div class="max-w-md w-full mx-auto px-4 relative z-10">
    <div class="glass border border-white/10 p-8 sm:p-10 rounded-[36px] space-y-6 shadow-2xl relative overflow-hidden">
      <!-- Glow -->
      <div class="absolute -right-16 -top-16 w-32 h-32 rounded-full bg-brandGreen/5 pointer-events-none"></div>
      
      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-xl bg-brandGreen/10 border border-brandGreen/20 flex items-center justify-center mx-auto text-brandGreen">
          <i class="fa-solid fa-lock-open text-xl"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-white font-['Outfit']">Forgot Password</h1>
        <p class="text-xs text-gray-500">Enter your email and we will simulate a 6-digit OTP code for password reset.</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="p-3.5 bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-semibold rounded-xl text-left">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-4 text-sm text-left">
        <div>
          <label class="block text-gray-400 font-semibold mb-1">Email Address</label>
          <div class="relative">
            <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
            <input type="email" name="email" required placeholder="name@email.com" class="w-full bg-brandBlack border border-white/10 rounded-xl pl-11 pr-4 py-3.5 text-white focus:outline-none focus:border-brandGreen text-sm">
          </div>
        </div>

        <button type="submit" class="w-full text-center py-4 bg-[#8DC63F] hover:bg-[#73a11c] text-brandBlack font-extrabold text-xs rounded-xl shadow-lg shadow-brandGreen/15 transition-all">
          Generate OTP Code
        </button>
      </form>

      <div class="text-center text-xs text-gray-500 pt-2 border-t border-white/5">
        Remembered details? <a href="/login.php" class="text-brandGreen hover:underline font-bold">Sign In</a>
      </div>
    </div>
  </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
