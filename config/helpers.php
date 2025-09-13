<?php
require_once __DIR__ . '/config.php';

function start_session_once(): void {
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
}

function redirect(string $path): never {
	$base = rtrim(BASE_URL, '/');
	header('Location: ' . $base . '/' . ltrim($path, '/'));
	exit;
}

function e(string $value): string {
	return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void {
	start_session_once();
	$_SESSION['flash'] = [
		'type' => $type,
		'message' => $message
	];
}

function get_flash(): ?array {
	start_session_once();
	if (!empty($_SESSION['flash'])) {
		$flash = $_SESSION['flash'];
		unset($_SESSION['flash']);
		return $flash;
	}
	return null;
}

function has_flash(): bool {
	start_session_once();
	return !empty($_SESSION['flash']);
}

function get_flash_type(): string {
	start_session_once();
	return $_SESSION['flash']['type'] ?? '';
}

function get_flash_message(): string {
	start_session_once();
	return $_SESSION['flash']['message'] ?? '';
}

function ensure_upload_dir(): void {
	if (!is_dir(UPLOAD_DIR)) {
		@mkdir(UPLOAD_DIR, 0775, true);
	}
}

function csrf_token(): string {
	start_session_once();
	if (empty($_SESSION[CSRF_TOKEN_KEY])) {
		$_SESSION[CSRF_TOKEN_KEY] = bin2hex(random_bytes(32));
	}
	return $_SESSION[CSRF_TOKEN_KEY];
}

function verify_csrf(?string $token): bool {
	start_session_once();
	return !empty($token) && hash_equals($_SESSION[CSRF_TOKEN_KEY] ?? '', $token);
}

function csrf_input(): string {
	return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function send_email(string $to, string $subject, string $message): bool {
	$headers = [
		'MIME-Version: 1.0',
		'Content-type: text/html; charset=UTF-8',
		'From: ' . FROM_NAME . ' <' . FROM_EMAIL . '>',
		'Reply-To: ' . FROM_EMAIL,
		'X-Mailer: PHP/' . phpversion()
	];

	return mail($to, $subject, $message, implode("\r\n", $headers));
}

function generate_reset_token(): string {
	return bin2hex(random_bytes(32));
}

function resize_image($source_path, $dest_path, $max_width = 800, $max_height = 600) {
    // Check if GD functions are available
    if (!function_exists('imagecreatefromjpeg')) {
        error_log("GD extension not available for image processing");
        return false;
    }

    // Check if source file exists
    if (!file_exists($source_path)) {
        error_log("Source image file does not exist: " . $source_path);
        return false;
    }

    // Get image info
    $image_info = getimagesize($source_path);
    if (!$image_info) {
        error_log("Failed to get image info for: " . $source_path);
        return false;
    }

    $width = $image_info[0];
    $height = $image_info[1];
    $mime = $image_info['mime'];

    // Calculate new dimensions
    $ratio = min($max_width / $width, $max_height / $height);
    $new_width = round($width * $ratio);
    $new_height = round($height * $ratio);

    // Create image resource based on type
    $source = null;
    switch ($mime) {
        case 'image/jpeg':
            if (function_exists('imagecreatefromjpeg')) {
                $source = @imagecreatefromjpeg($source_path);
            }
            break;
        case 'image/png':
            if (function_exists('imagecreatefrompng')) {
                $source = @imagecreatefrompng($source_path);
            }
            break;
        case 'image/webp':
            if (function_exists('imagecreatefromwebp')) {
                $source = @imagecreatefromwebp($source_path);
            }
            break;
        default:
            error_log("Unsupported image type: " . $mime);
            return false;
    }

    if (!$source) {
        error_log("Failed to create image resource from: " . $source_path);
        return false;
    }

    // Create new image
    $resized = imagecreatetruecolor($new_width, $new_height);

    // Preserve transparency for PNG
    if ($mime === 'image/png') {
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
        imagefill($resized, 0, 0, $transparent);
    }

    // Resize
    imagecopyresampled($resized, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

    // Save resized image
    $success = false;
    switch ($mime) {
        case 'image/jpeg':
            if (function_exists('imagejpeg')) {
                $success = @imagejpeg($resized, $dest_path, 90);
            }
            break;
        case 'image/png':
            if (function_exists('imagepng')) {
                $success = @imagepng($resized, $dest_path, 9);
            }
            break;
        case 'image/webp':
            if (function_exists('imagewebp')) {
                $success = @imagewebp($resized, $dest_path, 90);
            }
            break;
    }

    // Clean up
    if ($source) {
        @imagedestroy($source);
    }
    if ($resized) {
        @imagedestroy($resized);
    }

    if (!$success) {
        error_log("Failed to save resized image to: " . $dest_path);
    }

    return $success;
}
?>


