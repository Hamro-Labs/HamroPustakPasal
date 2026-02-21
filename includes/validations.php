<?php

function sanitizeInput($input) {
    if ($input === null || $input === false) {
        return '';
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePhone($phone) {
    // Nepali phone number format: starts with 98, 97, or 96 followed by 8 digits
    return preg_match('/^[9][6-8]\d{8}$/', $phone) === 1;
}

function validatePassword($password, $confirm_password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter.";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter.";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number.";
    }
    
    if (!preg_match('/[@$!%*?&]/', $password)) {
        $errors[] = "Password must contain at least one special character (@$!%*?&).";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    
    return $errors;
}

function handleImageUpload($file) {
    $result = ['success' => false, 'path' => '', 'error' => ''];
    
    // Check file size (2MB max)
    $max_size = 2 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        $result['error'] = "Image size must be less than 2MB.";
        return $result;
    }
    
    // Validate file type
    $extension = isSecureFileUpload($file);
    if (!$extension) {
        $result['error'] = "Invalid file type. Only images are allowed.";
        return $result;
    }
    
    // Create upload directory if it doesn't exist
    $upload_dir = 'assets/images/profile/';
    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0750, true)) {
            $result['error'] = "Failed to create upload directory.";
            return $result;
        }
    }
    
    // Generate secure filename
    $filename = generateSecureFilename($file['name']);
    $upload_path = $upload_dir . $filename;
    
    // Sanitize path
    $upload_path = realpath(dirname($upload_path)) . '/' . basename($filename);
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Compress image if needed
        compressImage($upload_path, 80);
        
        $result['success'] = true;
        $result['path'] = $upload_path;
    } else {
        $result['error'] = "Failed to upload image.";
    }
    
    return $result;
}

function compressImage($source, $quality = 80) {
    $info = getimagesize($source);
    if (!$info) return false;
    
    switch ($info['mime']) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source);
            imagejpeg($image, $source, $quality);
            break;
        case 'image/png':
            $image = imagecreatefrompng($source);
            imagepng($image, $source, 9);
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($source);
            imagewebp($image, $source, $quality);
            break;
        case 'image/gif':
            // GIF compression is lossless
            break;
    }
    
    if (isset($image)) {
        imagedestroy($image);
    }
    
    return true;
}

function isSecureFileUpload($file) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    // Check MIME type
    if (!in_array($file['type'], $allowed_types)) {
        return false;
    }

    // Check file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed_extensions)) {
        return false;
    }

    // Check for malicious content in filename
    if (preg_match('/[<>\"\']/', $file['name'])) {
        return false;
    }

    return $extension;
}

function generateSecureFilename($original_name) {
    $extension = pathinfo($original_name, PATHINFO_EXTENSION);
    $basename = pathinfo($original_name, PATHINFO_FILENAME);

    // Sanitize basename
    $basename = preg_replace('/[^a-zA-Z0-9\-_\.]/', '', $basename);

    // Generate unique filename
    $timestamp = time();
    $random = bin2hex(random_bytes(8));

    return $timestamp . '_' . $random . '.' . strtolower($extension);
}

function getUploadError($error_code) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive.',
        UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive.',
        UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
        UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
        UPLOAD_ERR_EXTENSION => 'File upload stopped by extension.'
    ];

    return $errors[$error_code] ?? 'Unknown upload error';
}
?>