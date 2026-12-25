<?php
// config.php - database connection (PDO) + helper functions
session_start();   // used for flash messages (success / error)

$host   = 'localhost';
$dbname = 'recipes_db';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Fatal Error: Connection Failed! Did you import database.sql?");
}

// Safe output: protects the page from XSS
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Save an optional recipe photo and return its path relative to the project root.
function save_recipe_image($file, &$error) {
    $error = '';
    if (!$file || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'The image could not be uploaded. Please try again.';
        return null;
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        $error = 'The image must be 5 MB or smaller.';
        return null;
    }
    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        $error = 'Please choose a valid image file.';
        return null;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) {
        $error = 'Use a JPG, PNG, or WebP image.';
        return null;
    }

    $directory = __DIR__ . '/images/uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
        $error = 'The image folder could not be created.';
        return null;
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        $error = 'The image could not be saved.';
        return null;
    }
    return 'images/uploads/' . $filename;
}

// Flash message: set it before redirect, show it once after
function flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function show_flash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo "<div class='alert alert-{$f['type']} alert-dismissible fade show' role='alert'>"
           . e($f['message'])
           . "<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}
?>
