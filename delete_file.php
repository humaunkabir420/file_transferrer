<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['file'])) {
    $fileName = basename($_GET['file']); // Prevent directory traversal
    $filePath = __DIR__ . '/uploads/' . $fileName;
    
    // Check if file exists and is actually in the uploads directory
    if (file_exists($filePath) && strpos(realpath($filePath), realpath(__DIR__ . '/uploads/')) === 0) {
        if (unlink($filePath)) {
            header('Location: list_files.php?msg=deleted');
            exit;
        } else {
            header('Location: list_files.php?msg=error');
            exit;
        }
    } else {
        header('Location: list_files.php?msg=notfound');
        exit;
    }
} else {
    header('Location: list_files.php?msg=error');
    exit;
}
?>