<?php
require_once 'config.php';

header('Content-Type: application/json');
$response = array();

// Debug information - uncomment for troubleshooting
/*
error_log("REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD']);
error_log("FILES: " . print_r($_FILES, true));
error_log("POST: " . print_r($_POST, true));
error_log("HEADERS: " . print_r(getallheaders(), true));
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['file'])) {
        // Check for upload errors
        if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $response['success'] = false;
            $response['message'] = "Upload error code: " . $_FILES['file']['error'];
            echo json_encode($response);
            exit;
        }

        // Validate file
        $fileSize = $_FILES['file']['size'];
        if ($fileSize > MAX_FILE_SIZE) {
            $response['success'] = false;
            $response['message'] = "File size exceeds " . (MAX_FILE_SIZE / (1024*1024)) . "MB limit";
            echo json_encode($response);
            exit;
        }

        // Get file info
        $originalName = basename($_FILES['file']['name']);
        $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // Define allowed file types
        $allowedExtensions = unserialize(ALLOWED_EXTENSIONS);
        if (!in_array($fileExtension, $allowedExtensions)) {
            $response['success'] = false;
            $response['message'] = "File type not allowed. Allowed types: " . implode(', ', $allowedExtensions);
            echo json_encode($response);
            exit;
        }

        // Create safe filename
        $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
        $targetPath = UPLOAD_DIR . $safeName;

        // Move uploaded file
        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
            $response['success'] = true;
            $response['filename'] = $safeName;
            $response['originalName'] = $originalName;
            $response['size'] = $fileSize;
        } else {
            $response['success'] = false;
            $response['message'] = "Failed to move uploaded file.";
        }
    } else {
        $response['success'] = false;
        $response['message'] = "No file field found in the request. Files array: " . print_r($_FILES, true);
    }
} else {
    $response['success'] = false;
    $response['message'] = "Invalid request method: " . $_SERVER['REQUEST_METHOD'] . ". Expected POST.";
}

echo json_encode($response);
?>

