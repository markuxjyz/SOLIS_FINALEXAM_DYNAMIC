<?php
// admin/upload_image.php
require_once '../includes/config.php';
require_once '../includes/auth.php';

$auth = new Auth();
$auth->requireLogin();

$message = '';
$uploadedFiles = [];

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload_file'])) {
    $uploadDir = '../uploads/';
    
    // Ensure uploads directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $file = $_FILES['upload_file'];
    
    // Check for errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = '<div class="error-message">Upload error: ' . $file['error'] . '</div>';
    } else {
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        $fileType = mime_content_type($file['tmp_name']);
        
        if (!in_array($fileType, $allowedTypes)) {
            $message = '<div class="error-message">Invalid file type. Only images (JPG, PNG, GIF, WebP, SVG) are allowed.</div>';
        } else {
            // Validate file size (max 5MB)
            $maxSize = 5 * 1024 * 1024; // 5MB
            if ($file['size'] > $maxSize) {
                $message = '<div class="error-message">File too large. Maximum size is 5MB.</div>';
            } else {
                // Generate unique filename
                $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
                $fileName = uniqid('img_', true) . '.' . $fileExt;
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $message = '<div class="success-message">File uploaded successfully! Filename: ' . $fileName . '</div>';
                    
                    // Store info about uploaded file
                    $uploadedFiles[] = [
                        'name' => $fileName,
                        'path' => 'uploads/' . $fileName,
                        'size' => formatBytes($file['size']),
                        'type' => $fileType
                    ];
                } else {
                    $message = '<div class="error-message">Failed to move uploaded file.</div>';
                }
            }
        }
    }
}

// Get list of uploaded files
$uploadDir = '../uploads/';
$existingFiles = [];
if (is_dir($uploadDir)) {
    $files = scandir($uploadDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $filePath = $uploadDir . $file;
            $existingFiles[] = [
                'name' => $file,
                'path' => 'uploads/' . $file,
                'size' => formatBytes(filesize($filePath)),
                'type' => mime_content_type($filePath),
                'modified' => date('Y-m-d H:i:s', filemtime($filePath))
            ];
        }
    }
    // Sort by modification time (newest first)
    usort($existingFiles, function($a, $b) {
        return strtotime($b['modified']) - strtotime($a['modified']);
    });
}

function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Images - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-dashboard">
    <div class="admin-sidebar">
        <div class="admin-logo">
            <h2><i class="fas fa-user-cog"></i> Admin Panel</h2>
            <p>Welcome, <?php echo $_SESSION['username']; ?></p>
        </div>
        <nav class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="edit_about.php"><i class="fas fa-user-edit"></i> Edit About</a>
            <a href="edit_skills.php"><i class="fas fa-code"></i> Edit Skills</a>
            <a href="edit_projects.php"><i class="fas fa-project-diagram"></i> Manage Projects</a>
            <a href="edit_education.php"><i class="fas fa-graduation-cap"></i> Edit Education</a>
            <a href="upload_image.php" class="active"><i class="fas fa-image"></i> Upload Images</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>
    
    <div class="admin-main">
        <header class="admin-header">
            <h1>Upload Images & GIFs</h1>
            <div class="admin-info">
                <span><i class="far fa-user"></i> <?php echo $_SESSION['username']; ?></span>
                <a href="../index.php" target="_blank" class="btn btn-small"><i class="fas fa-eye"></i> View Site</a>
            </div>
        </header>
        
        <div class="admin-content">
            <?php echo $message; ?>
            
            <!-- Upload Form -->
            <div class="admin-form-section">
                <h2><i class="fas fa-upload"></i> Upload New File</h2>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <div class="form-group">
                        <label for="upload_file">Select File *</label>
                        <input type="file" id="upload_file" name="upload_file" accept="image/*" required>
                        <small>Supported formats: JPG, PNG, GIF, WebP, SVG (Max 5MB)</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="file_purpose">File Purpose (Optional)</label>
                        <select id="file_purpose" name="file_purpose">
                            <option value="">Select purpose</option>
                            <option value="project">Project Image</option>
                            <option value="profile">Profile Picture</option>
                            <option value="background">Background Image</option>
                            <option value="logo">Logo</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload File
                    </button>
                </form>
            </div>
            
            <!-- Recently Uploaded Files -->
            <?php if (!empty($uploadedFiles)): ?>
            <div class="uploaded-files-section">
                <h2><i class="fas fa-check-circle"></i> Recently Uploaded</h2>
                <div class="files-grid">
                    <?php foreach ($uploadedFiles as $file): ?>
                    <div class="file-card">
                        <div class="file-preview">
                            <?php if (strpos($file['type'], 'image/') === 0): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($file['name']); ?>" alt="Preview">
                            <?php else: ?>
                            <div class="file-icon">
                                <i class="fas fa-file"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="file-info">
                            <h4><?php echo htmlspecialchars($file['name']); ?></h4>
                            <p>Size: <?php echo $file['size']; ?></p>
                            <p>Type: <?php echo $file['type']; ?></p>
                        </div>
                        <div class="file-actions">
                            <button class="btn btn-small btn-copy" onclick="copyToClipboard('uploads/<?php echo $file['name']; ?>')">
                                <i class="fas fa-copy"></i> Copy Path
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Existing Files -->
            <div class="existing-files-section">
                <h2><i class="fas fa-images"></i> Existing Files (<?php echo count($existingFiles); ?>)</h2>
                
                <?php if (empty($existingFiles)): ?>
                    <div class="empty-state">
                        <i class="fas fa-image fa-3x"></i>
                        <p>No files uploaded yet.</p>
                    </div>
                <?php else: ?>
                    <div class="files-grid">
                        <?php foreach ($existingFiles as $file): ?>
                        <div class="file-card">
                            <div class="file-preview">
                                <?php if (strpos($file['type'], 'image/') === 0): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($file['name']); ?>" 
                                     alt="Preview" 
                                     onclick="openImageViewer('<?php echo $file['path']; ?>')">
                                <?php else: ?>
                                <div class="file-icon">
                                    <i class="fas fa-file"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="file-info">
                                <h4 title="<?php echo htmlspecialchars($file['name']); ?>">
                                    <?php echo strlen($file['name']) > 20 ? substr($file['name'], 0, 20) . '...' : $file['name']; ?>
                                </h4>
                                <p>Size: <?php echo $file['size']; ?></p>
                                <p>Type: <?php echo $file['type']; ?></p>
                                <p>Uploaded: <?php echo date('M d, Y', strtotime($file['modified'])); ?></p>
                            </div>
                            <div class="file-actions">
                                <button class="btn btn-small btn-copy" onclick="copyToClipboard('<?php echo $file['path']; ?>')">
                                    <i class="fas fa-copy"></i> Copy Path
                                </button>
                                <button class="btn btn-small btn-danger" onclick="deleteFile('<?php echo $file['name']; ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Image Viewer Modal -->
    <div id="imageViewer" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 90%; max-height: 90%; background: transparent; border: none;">
            <div class="modal-header" style="background: rgba(0,0,0,0.8); color: white; border: none;">
                <h3 style="margin: 0;">Image Preview</h3>
                <button class="close-modal" style="color: white; font-size: 1.5rem;" onclick="closeImageViewer()">&times;</button>
            </div>
            <div class="modal-body" style="padding: 0; background: rgba(0,0,0,0.8); display: flex; justify-content: center; align-items: center;">
                <img id="viewerImage" src="" alt="Full size" style="max-width: 100%; max-height: 70vh; object-fit: contain;">
            </div>
            <div class="modal-footer" style="background: rgba(0,0,0,0.8); border: none; justify-content: center;">
                <button class="btn btn-primary" onclick="copyToClipboard(document.getElementById('viewerImage').src)">
                    <i class="fas fa-copy"></i> Copy URL
                </button>
            </div>
        </div>
    </div>
    
    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Copied to clipboard: ' + text);
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }
    
    function openImageViewer(imagePath) {
        const viewer = document.getElementById('imageViewer');
        const image = document.getElementById('viewerImage');
        image.src = '../' + imagePath;
        viewer.style.display = 'flex';
    }
    
    function closeImageViewer() {
        document.getElementById('imageViewer').style.display = 'none';
    }
    
    function deleteFile(fileName) {
        if (confirm('Are you sure you want to delete ' + fileName + '?')) {
            // In a real application, you would make an AJAX request here
            // For now, we'll redirect to a delete script
            window.location.href = 'delete_file.php?file=' + encodeURIComponent(fileName);
        }
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const viewer = document.getElementById('imageViewer');
        if (event.target === viewer) {
            closeImageViewer();
        }
    };
    </script>
    
    <style>
    .files-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }
    
    .file-card {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    
    .file-card:hover {
        transform: translateY(-2px);
    }
    
    .file-preview {
        height: 150px;
        overflow: hidden;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .file-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.3s;
    }
    
    .file-preview img:hover {
        transform: scale(1.05);
    }
    
    .file-icon {
        font-size: 3rem;
        color: #cbd5e1;
    }
    
    .file-info {
        padding: 1rem;
    }
    
    .file-info h4 {
        margin: 0 0 0.5rem 0;
        font-size: 0.9rem;
        color: var(--dark-color);
        word-break: break-all;
    }
    
    .file-info p {
        margin: 0.25rem 0;
        font-size: 0.8rem;
        color: var(--gray-color);
    }
    
    .file-actions {
        padding: 0 1rem 1rem 1rem;
        display: flex;
        gap: 0.5rem;
    }
    
    .btn-copy {
        flex: 1;
        background: #e0f2fe;
        color: #075985;
        border: none;
    }
    
    .uploaded-files-section,
    .existing-files-section {
        margin-top: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: 8px;
    }