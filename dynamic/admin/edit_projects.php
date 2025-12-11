<?php
// admin/edit_projects.php - FIXED VERSION
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';

$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new project
    if (isset($_POST['add_project'])) {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $technologies = $_POST['technologies'] ?? '';
        $project_date = $_POST['project_date'] ?? date('Y-m-d');
        $image_url = '';
        
        // Handle image upload
        if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['project_image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_ext = pathinfo($_FILES['project_image']['name'], PATHINFO_EXTENSION);
                $file_name = 'project_' . time() . '.' . $file_ext;
                $upload_path = '../uploads/' . $file_name;
                
                if (move_uploaded_file($_FILES['project_image']['tmp_name'], $upload_path)) {
                    $image_url = $file_name;
                }
            }
        }
        
        $sql = "INSERT INTO projects (title, description, technologies, image_url, project_date) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sssss", $title, $description, $technologies, $image_url, $project_date);
            
            if ($stmt->execute()) {
                $message = '<div class="success-message">Project added successfully!</div>';
            } else {
                $message = '<div class="error-message">Error adding project: ' . $stmt->error . '</div>';
            }
            $stmt->close();
        }
    }
    
    // Handle delete
    if (isset($_POST['delete_project'])) {
        $id = $_POST['project_id'] ?? 0;
        
        // Get image to delete
        $projects = $db->select("SELECT image_url FROM projects WHERE id = ?", [$id]);
        if (!empty($projects) && !empty($projects[0]['image_url'])) {
            $image_path = '../uploads/' . $projects[0]['image_url'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        $sql = "DELETE FROM projects WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $message = '<div class="success-message">Project deleted successfully!</div>';
            }
            $stmt->close();
        }
        
        // Refresh projects list
        $projects = $db->select("SELECT * FROM projects ORDER BY project_date DESC");
    }
    
    // Handle edit
    if (isset($_POST['update_project'])) {
        $id = $_POST['project_id'] ?? 0;
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $technologies = $_POST['technologies'] ?? '';
        $project_date = $_POST['project_date'] ?? '';
        
        $sql = "UPDATE projects SET title = ?, description = ?, technologies = ?, project_date = ? WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssssi", $title, $description, $technologies, $project_date, $id);
            
            if ($stmt->execute()) {
                $message = '<div class="success-message">Project updated successfully!</div>';
            }
            $stmt->close();
        }
        
        // Refresh projects list
        $projects = $db->select("SELECT * FROM projects ORDER BY project_date DESC");
    }
}

$projects = $db->select("SELECT * FROM projects ORDER BY project_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin</title>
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
            <a href="edit_projects.php" class="active"><i class="fas fa-project-diagram"></i> Manage Projects</a>
            <a href="edit_education.php"><i class="fas fa-graduation-cap"></i> Edit Education</a>
            <a href="upload_image.php"><i class="fas fa-image"></i> Upload Images</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>
    
    <div class="admin-main">
        <header class="admin-header">
            <h1>Manage Projects</h1>
            <div class="admin-info">
                <span><i class="far fa-user"></i> <?php echo $_SESSION['username']; ?></span>
                <a href="../index.php" target="_blank" class="btn btn-small"><i class="fas fa-eye"></i> View Site</a>
            </div>
        </header>
        
        <div class="admin-content">
            <?php echo $message; ?>
            
            <!-- Add Project Form -->
            <div class="admin-form-section">
                <h2><i class="fas fa-plus-circle"></i> Add New Project</h2>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <input type="hidden" name="add_project" value="1">
                    
                    <div class="form-group">
                        <label for="title">Project Title *</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="technologies">Technologies (comma-separated)</label>
                        <input type="text" id="technologies" name="technologies" placeholder="e.g., HTML, CSS, JavaScript, PHP">
                    </div>
                    
                    <div class="form-group">
                        <label for="project_date">Project Date *</label>
                        <input type="date" id="project_date" name="project_date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="project_image">Project Image/GIF</label>
                        <input type="file" id="project_image" name="project_image" accept="image/*">
                        <small>Supported formats: JPG, PNG, GIF, WebP (Max 2MB)</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Project</button>
                </form>
            </div>
            
            <!-- Existing Projects -->
            <div class="admin-list-section">
                <h2><i class="fas fa-list"></i> Existing Projects (<?php echo count($projects); ?>)</h2>
                
                <?php if (empty($projects)): ?>
                    <div class="empty-state">
                        <i class="fas fa-project-diagram fa-3x"></i>
                        <p>No projects added yet.</p>
                    </div>
                <?php else: ?>
                    <div class="projects-list">
                        <?php foreach ($projects as $project): ?>
                        <div class="project-admin-item">
                            <div class="project-admin-preview">
                                <?php if (!empty($project['image_url'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                                <?php else: ?>
                                <div class="no-image">
                                    <i class="fas fa-image"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="project-admin-details">
                                <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)) . '...'; ?></p>
                                <div class="project-admin-meta">
                                    <span><i class="far fa-calendar"></i> <?php echo date('F Y', strtotime($project['project_date'])); ?></span>
                                    <span><i class="fas fa-code"></i> <?php echo htmlspecialchars($project['technologies']); ?></span>
                                </div>
                            </div>
                            <div class="project-admin-actions">
                                <!-- Edit Modal Trigger -->
                                <button type="button" class="btn btn-small btn-edit" onclick="openEditModal(<?php echo $project['id']; ?>)">Edit</button>
                                
                                <!-- Delete Form -->
                                <form method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                    <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                    <button type="submit" name="delete_project" class="btn btn-small btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Edit Project Modal -->
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Project</h3>
                <button class="close-modal" onclick="closeEditModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editProjectForm" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_project" value="1">
                    <input type="hidden" id="edit_project_id" name="project_id">
                    
                    <div class="form-group">
                        <label for="edit_title">Project Title *</label>
                        <input type="text" id="edit_title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_description">Description *</label>
                        <textarea id="edit_description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_technologies">Technologies (comma-separated)</label>
                        <input type="text" id="edit_technologies" name="technologies">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_project_date">Project Date *</label>
                        <input type="date" id="edit_project_date" name="project_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_project_image">Update Image/GIF (Optional)</label>
                        <input type="file" id="edit_project_image" name="project_image" accept="image/*">
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
    function openEditModal(projectId) {
        // In a real application, you would fetch project data via AJAX
        // For simplicity, we'll use a simplified approach
        const modal = document.getElementById('editModal');
        document.getElementById('edit_project_id').value = projectId;
        modal.style.display = 'block';
    }
    
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }
    </script>
    
    <style>
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }
    
    .modal-content {
        background: white;
        border-radius: 8px;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        margin: 0;
    }
    
    .close-modal {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #64748b;
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .modal-footer {
        padding: 1.5rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
    }
    </style>
    
    <script src="../js/script.js"></script>
</body>
</html>