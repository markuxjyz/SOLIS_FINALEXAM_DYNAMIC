<?php
// admin/edit_education.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';

$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new education entry
    if (isset($_POST['add_education'])) {
        $institution = $_POST['institution'] ?? '';
        $degree = $_POST['degree'] ?? '';
        $description = $_POST['description'] ?? '';
        $start_year = $_POST['start_year'] ?? date('Y');
        $end_year = $_POST['end_year'] ?? date('Y');
        $is_current = isset($_POST['is_current']) ? 1 : 0;
        
        $sql = "INSERT INTO education (institution, degree, description, start_year, end_year, is_current) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sssssi", $institution, $degree, $description, $start_year, $end_year, $is_current);
            if ($stmt->execute()) {
                $message = '<div class="success-message">Education entry added successfully!</div>';
            } else {
                $message = '<div class="error-message">Error adding education: ' . $stmt->error . '</div>';
            }
            $stmt->close();
        }
    }
    
    // Handle delete
    if (isset($_POST['delete_education'])) {
        $id = $_POST['education_id'] ?? 0;
        
        $sql = "DELETE FROM education WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $message = '<div class="success-message">Education entry deleted successfully!</div>';
            $stmt->close();
        }
    }
    
    // Handle update
    if (isset($_POST['update_education'])) {
        $id = $_POST['education_id'] ?? 0;
        $institution = $_POST['institution'] ?? '';
        $degree = $_POST['degree'] ?? '';
        $description = $_POST['description'] ?? '';
        $start_year = $_POST['start_year'] ?? '';
        $end_year = $_POST['end_year'] ?? '';
        $is_current = isset($_POST['is_current']) ? 1 : 0;
        
        $sql = "UPDATE education SET institution = ?, degree = ?, description = ?, 
                start_year = ?, end_year = ?, is_current = ? WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sssssii", $institution, $degree, $description, $start_year, $end_year, $is_current, $id);
            $stmt->execute();
            $message = '<div class="success-message">Education entry updated successfully!</div>';
            $stmt->close();
        }
    }
}

$education = $db->select("SELECT * FROM education ORDER BY start_year DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Education - Admin</title>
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
            <a href="edit_education.php" class="active"><i class="fas fa-graduation-cap"></i> Edit Education</a>
            <a href="upload_image.php"><i class="fas fa-image"></i> Upload Images</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>
    
    <div class="admin-main">
        <header class="admin-header">
            <h1>Edit Education & Certifications</h1>
            <div class="admin-info">
                <span><i class="far fa-user"></i> <?php echo $_SESSION['username']; ?></span>
                <a href="../index.php" target="_blank" class="btn btn-small"><i class="fas fa-eye"></i> View Site</a>
            </div>
        </header>
        
        <div class="admin-content">
            <?php echo $message; ?>
            
            <!-- Add Education Form -->
            <div class="admin-form-section">
                <h2><i class="fas fa-plus-circle"></i> Add New Education/Certification</h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="add_education" value="1">
                    
                    <div class="form-group">
                        <label for="institution">Institution *</label>
                        <input type="text" id="institution" name="institution" required placeholder="e.g., Emilio Aguinaldo College">
                    </div>
                    
                    <div class="form-group">
                        <label for="degree">Degree/Certification *</label>
                        <input type="text" id="degree" name="degree" required placeholder="e.g., Bachelor of Science in Computer Science">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" placeholder="e.g., GPA: 1.20, Relevant coursework, Honors, etc."></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_year">Start Year *</label>
                            <input type="number" id="start_year" name="start_year" min="1900" max="<?php echo date('Y'); ?>" 
                                   required value="<?php echo date('Y') - 4; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="end_year">End Year *</label>
                            <input type="number" id="end_year" name="end_year" min="1900" max="<?php echo date('Y') + 10; ?>" 
                                   required value="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" id="is_current" name="is_current" value="1">
                            Currently enrolled/ongoing
                        </label>
                        <small>If checked, End Year will be ignored on the website (will show as "Present")</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Entry</button>
                </form>
            </div>
            
            <!-- Existing Education -->
            <div class="admin-list-section">
                <h2><i class="fas fa-list"></i> Existing Education (<?php echo count($education); ?>)</h2>
                
                <?php if (empty($education)): ?>
                    <div class="empty-state">
                        <i class="fas fa-graduation-cap fa-3x"></i>
                        <p>No education entries added yet.</p>
                    </div>
                <?php else: ?>
                    <div class="education-timeline-admin">
                        <?php foreach ($education as $edu): ?>
                        <div class="education-item-admin">
                            <div class="education-dates">
                                <span class="date-range">
                                    <?php echo $edu['start_year']; ?> - 
                                    <?php echo $edu['is_current'] ? 'Present' : $edu['end_year']; ?>
                                </span>
                            </div>
                            
                            <div class="education-content">
                                <h3><?php echo htmlspecialchars($edu['institution']); ?></h3>
                                <h4><?php echo htmlspecialchars($edu['degree']); ?></h4>
                                <p><?php echo htmlspecialchars($edu['description']); ?></p>
                                <div class="education-status">
                                    <span class="status-badge <?php echo $edu['is_current'] ? 'current' : 'completed'; ?>">
                                        <?php echo $edu['is_current'] ? 'Current' : 'Completed'; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="education-actions">
                                <!-- Edit Button -->
                                <button type="button" class="btn btn-small btn-edit" onclick="editEducation(<?php echo $edu['id']; ?>)">
                                    Edit
                                </button>
                                
                                <!-- Delete Form -->
                                <form method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this education entry?');">
                                    <input type="hidden" name="education_id" value="<?php echo $edu['id']; ?>">
                                    <button type="submit" name="delete_education" class="btn btn-small btn-danger">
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
    
    <!-- Edit Modal -->
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Education Entry</h3>
                <button class="close-modal" onclick="closeEditModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editEducationForm" method="POST">
                    <input type="hidden" name="update_education" value="1">
                    <input type="hidden" id="edit_education_id" name="education_id">
                    
                    <div class="form-group">
                        <label for="edit_institution">Institution *</label>
                        <input type="text" id="edit_institution" name="institution" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_degree">Degree/Certification *</label>
                        <input type="text" id="edit_degree" name="degree" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_description">Description</label>
                        <textarea id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_start_year">Start Year *</label>
                            <input type="number" id="edit_start_year" name="start_year" min="1900" max="<?php echo date('Y'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_end_year">End Year *</label>
                            <input type="number" id="edit_end_year" name="end_year" min="1900" max="<?php echo date('Y') + 10; ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" id="edit_is_current" name="is_current" value="1">
                            Currently enrolled/ongoing
                        </label>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Entry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
    // Handle current checkbox for new entries
    document.getElementById('is_current').addEventListener('change', function() {
        const endYearInput = document.getElementById('end_year');
        if (this.checked) {
            endYearInput.disabled = true;
            endYearInput.value = '<?php echo date('Y'); ?>';
        } else {
            endYearInput.disabled = false;
        }
    });
    
    // Open edit modal
    function editEducation(educationId) {
        // In a real application, fetch data via AJAX
        // For now, we'll redirect to a separate edit page
        window.location.href = 'edit_education_single.php?id=' + educationId;
    }
    
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    </script>
    
    <style>
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    
    .checkbox-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }
    
    .education-timeline-admin {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .education-item-admin {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        display: grid;
        grid-template-columns: 150px 1fr auto;
        gap: 1.5rem;
        align-items: start;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .education-dates {
        text-align: center;
        padding: 0.5rem;
        background: #f1f5f9;
        border-radius: 4px;
    }
    
    .date-range {
        font-weight: 600;
        color: var(--primary-color);
    }
    
    .education-content h3 {
        margin: 0 0 0.5rem 0;
        color: var(--dark-color);
    }
    
    .education-content h4 {
        margin: 0 0 1rem 0;
        color: var(--gray-color);
        font-weight: 500;
    }
    
    .education-content p {
        margin: 0 0 1rem 0;
        color: var(--gray-color);
        font-size: 0.9rem;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-badge.current {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-badge.completed {
        background: #e0f2fe;
        color: #075985;
    }
    
    .education-actions {
        display: flex;
        gap: 0.5rem;
    }
    </style>
    
    <script src="../js/script.js"></script>
</body>
</html>