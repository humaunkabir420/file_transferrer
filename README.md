# File Upload System

A complete file upload system with drag-and-drop support, progress tracking, and file management.

## Features

- **Drag and Drop**: Upload files by dragging and dropping them onto the upload area
- **File Selection**: Traditional file browser option
- **Progress Tracking**: Real-time upload progress bar
- **File Validation**: Checks file size (max 10MB) and file types
- **Secure Storage**: Files are stored with timestamp-prefixed names to prevent conflicts
- **File Management**: View, download, and delete uploaded files
- **Responsive Design**: Works on different screen sizes

## File Structure

```
upload_system/
├── index.html          # Main upload interface
├── upload.php          # Upload endpoint
├── list_files.php      # View uploaded files
├── delete_file.php     # Delete files
├── config.php          # Configuration settings
├── uploads/            # Storage directory for uploaded files
└── README.md           # This file
```

## Supported File Types

- Images: JPG, JPEG, PNG, GIF
- Documents: PDF, DOC, DOCX, TXT
- Archives: ZIP

Maximum file size: 10MB

## Security Features

- File type validation
- File size validation
- Safe filename generation (removes special characters)
- Path traversal prevention
- Input sanitization

## How to Use

1. Place all files in your web server directory
2. Ensure the `uploads/` directory has write permissions
3. Access `index.html` in your browser to upload files
4. Access `list_files.php` to view, download, or delete uploaded files

## Configuration

Edit `config.php` to change:
- Maximum file size limit
- Allowed file extensions
- Upload directory path

## Requirements

- PHP 5.6 or higher
- Web server with PHP support
- Write permissions for the uploads directory