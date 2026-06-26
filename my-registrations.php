<?php
/**
 * Redirect script replacing the deleted My Registrations page
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0);
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['user_role'] : '';
$is_admin = $is_logged_in && in_array($user_role, ['superadmin', 'admin', 'event_manager', 'resource_manager']);

if ($is_admin) {
    header("Location: /admin.php");
} else {
    header("Location: /index.php");
}
exit;
