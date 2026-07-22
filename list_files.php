<?php
$uploadDir = __DIR__ . '/uploads/';
$files = array();

if (is_dir($uploadDir)) {
    $fileList = scandir($uploadDir);
    foreach ($fileList as $file) {
        if ($file != "." && $file != ".." && is_file($uploadDir . $file)) {
            $filePath = $uploadDir . $file;
            $files[] = array(
                'name' => $file,
                'original_name' => getOriginalName($file),
                'size' => filesize($filePath),
                'date' => date('Y-m-d H:i:s', filemtime($filePath))
            );
        }
    }
}

// Function to extract original name from stored filename
function getOriginalName($storedName) {
    // The stored name format is: timestamp_originalname
    $parts = explode('_', $storedName, 2);
    if (count($parts) == 2) {
        return $parts[1]; // Return the original name part
    }
    return $storedName;
}

// Handle messages
$message = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'deleted':
            $message = 'File deleted successfully.';
            break;
        case 'error':
            $message = 'An error occurred.';
            break;
        case 'notfound':
            $message = 'File not found.';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Uploaded Files</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .filename {
            display: inline-block;
            max-width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }
        .file-link {
            color: #008CBA;
            text-decoration: none;
        }
        .file-link:hover {
            text-decoration: underline;
        }
        .file-actions a {
            margin-right: 10px;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 3px;
        }
        .download {
            background-color: #4CAF50;
            color: white;
        }
        .delete {
            background-color: #f44336;
            color: white;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background-color: #008CBA;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-btn:hover {
            background-color: #007B9A;
        }
        .message {
            padding: 10px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.html" class="back-btn">← Back to Upload</a>
        <h2>Uploaded Files</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?= (isset($_GET['msg']) && $_GET['msg'] === 'deleted') ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (count($files) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Original Name</th>
                        <th>Stored Name</th>
                        <th>Size</th>
                        <th>Date Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($files as $file): ?>
                        <tr>
                            <td>
                                <span class="filename" title="<?= htmlspecialchars($file['original_name']) ?>">
                                    <?= htmlspecialchars($file['original_name']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="filename" title="<?= htmlspecialchars($file['name']) ?>">
                                    <?= htmlspecialchars($file['name']) ?>
                                </span>
                            </td>
                            <td><?= number_format($file['size'] / 1024, 2) ?> KB</td>
                            <td><?= $file['date'] ?></td>
                            <td class="file-actions">
                                <a href="uploads/<?= urlencode($file['name']) ?>" class="file-link download" download>Download</a>
                                <a href="delete_file.php?file=<?= urlencode($file['name']) ?>" class="delete"
                                   onclick="return confirm('Are you sure you want to delete this file?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No files uploaded yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>