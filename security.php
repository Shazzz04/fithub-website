<?php
// Shared security helpers. Include this first on every page that uses a session.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// Make text safe to show inside HTML
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function require_admin() {
    if (empty($_SESSION['admin'])) {
        header('Location: admin.php');
        exit();
    }
}

function csrf_field() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// Admin changes must be a POST that carries the token from our own form
function require_admin_post() {
    require_admin();
    $sent = $_POST['csrf'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($sent)
        || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(403);
        exit('This request could not be verified. Go back, refresh the page and try again.');
    }
}

// Saves an uploaded product image under a new name. Returns the path, or null if it is not an accepted image.
function save_product_image($file) {
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        return null;
    }
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$type])) {
        return null;
    }
    if (!is_dir(__DIR__ . '/images')) {
        mkdir(__DIR__ . '/images', 0755);
    }
    $path = 'images/' . bin2hex(random_bytes(8)) . '.' . $types[$type];
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $path) ? $path : null;
}
