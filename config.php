<?php
// Configuration for file upload system

// Maximum file size in bytes (10MB)
define('MAX_FILE_SIZE', 1024 * 1024 * 1024);

// Allowed file extensions
define('ALLOWED_EXTENSIONS', serialize(array(
    'jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt', 'zip'
)));

// Upload directory
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Create uploads directory if it doesn't exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
?>