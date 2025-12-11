<?php
// admin/edit_about.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';

$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_about'])) {
        $section = $_POST['section'] ?? '';
        $content = $_POST['content'] ?? '';
        
        // Check if section exists
        $existing = $db->select("SELECT id FROM about WHERE section = ?", [$section]);
        
        if (!empty($existing)) {
            // Update existing
            $sql = "UPDATE about SET content = ? WHERE section = ?";
            $stmt = $db->getConnection()->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ss", $content, $section);
                $stmt->execute();
                $message = '<div class="success-message">Section updated successfully!</div>';
                $stmt->close();
            }
        } else {
            // Insert new
            $sql = "INSERT INTO about (section, content) VALUES (?, ?)";
            $stmt = $db->getConnection()->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ss", $section, $content);
                $stmt->execute();
                $message = '<div class="success-message">New section added!</div>';
                $stmt->close();
            }
        }
    }
    
    // Handle delete
    if (isset($_POST['delete_section'])) {
        $id = $_POST['section_id'] ?? 0;
        
        $sql = "DELETE FROM about WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $message = '<div class="success-message">Section deleted successfully!</div>';
            $stmt->close();
        }
    }
}

$aboutSections = $db->select("SELECT * FROM about ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About - Admin</title>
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
            <a href="edit_about.php" class="active"><i class="fas fa-user-edit"></i> Edit About</a>
            <a href="edit_skills.php"><i class="fas fa-code"></i> Edit Skills</a>
            <a href="edit_projects.php"><i class="fas fa-project-diagram"></i> Manage Projects</a>
            <a href="edit_education.php"><i class="fas fa-graduation-cap"></i> Edit Education</a>
            <a href="upload_image.php"><i class="fas fa-image"></i> Upload Images</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>
    
    <div class="admin-main">
        <header class="admin-header">
            <h1>Edit About Sections</h1>
            <div class="admin-info">
                <span><i class="far fa-user"></i> <?php echo $_SESSION['username']; ?></span>
                <a href="../index.php" target="_blank" class="btn btn-small"><i class="fas fa-eye"></i> View Site</a>
            </div>
        </header>
        
        <div class="admin-content">
            <?php echo $message; ?>
            
            <!-- Update/Add Section Form -->
            <div class="admin-form-section">
                <h2><i class="fas fa-edit"></i> Update/Add About Section</h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="update_about" value="1">
                    
                    <div class="form-group">
                        <label for="section">Section Name *</label>
                        <select id="section" name="section" required>
                            <option value="">Select a section</option>
                            <option value="intro">Introduction</option>
                            <option value="interests">Interests</option>
                            <option value="inspiration">Inspiration</option>
                            <option value="motto">Motto</option>
                            <option value="strengths">Strengths</option>
                            <option value="weaknesses">Weaknesses</option>
                            <option value="talents">Talents</option>
                            <option value="bucket_list">Bucket List</option>
                            <option value="fear">Greatest Fear</option>
                        </select>
                        <small>Or type a new section name</small>
                        <input type="text" id="new_section" name="new_section" placeholder="New section name">
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content *</label>
                        <textarea id="content" name="content" rows="5" required placeholder="Enter section content..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Save Section</button>
                </form>
            </div>
            
            <!-- Existing Sections -->
            <div class="admin-list-section">
                <h2><i class="fas fa-list"></i> Existing Sections (<?php echo count($aboutSections); ?>)</h2>
                
                <?php if (empty($aboutSections)): ?>
                    <div class="empty-state">
                        <i class="fas fa-user-edit fa-3x"></i>
                        <p>No about sections added yet.</p>
                    </div>
                <?php else: ?>
                    <div class="sections-list">
                        <?php foreach ($aboutSections as $section): ?>
                        <div class="section-item">
                            <div class="section-header">
                                <h3><?php echo ucfirst(htmlspecialchars($section['section'])); ?></h3>
                                <small>Last updated: <?php echo date('M d, Y H:i', strtotime($section['updated_at'])); ?></small>
                            </div>
                            <div class="section-content">
                                <p><?php echo htmlspecialchars($section['content']); ?></p>
                            </div>
                            <div class="section-actions">
                                <!-- Quick Edit Form -->
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                                    <input type="hidden" name="section" value="<?php echo $section['section']; ?>">
                                    <input type="hidden" name="content" value="<?php echo htmlspecialchars($section['content']); ?>">
                                    <button type="button" class="btn btn-small btn-edit" onclick="editSection(this)">Edit</button>
                                </form>
                                
                                <!-- Delete Form -->
                                <form method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this section?');">
                                    <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                                    <button type="submit" name="delete_section" class="btn btn-small btn-danger">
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
    
    <script>
    function editSection(button) {
        const form = button.closest('form');
        const section = form.querySelector('input[name="section"]').value;
        const content = form.querySelector('input[name="content"]').value;
        
        // Fill the edit form
        document.getElementById('section').value = section;
        document.getElementById('content').value = content;
        
        // Scroll to form
        document.querySelector('.admin-form-section').scrollIntoView({
            behavior: 'smooth'
        });
    }
    
    // Toggle between select and text input for new sections
    document.getElementById('section').addEventListener('change', function() {
        const newSectionInput = document.getElementById('new_section');
        if (this.value === '') {
            newSectionInput.style.display = 'block';
            newSectionInput.required = true;
        } else {
            newSectionInput.style.display = 'none';
            newSectionInput.required = false;
        }
    });
    </script>
    
    <style>
    .section-item {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .section-header h3 {
        margin: 0;
        color: var(--primary-color);
        text-transform: capitalize;
    }
    
    .section-header small {
        color: var(--gray-color);
    }
    
    .section-content {
        margin-bottom: 1rem;
    }
    
    .section-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }
    
    #new_section {
        display: none;
        margin-top: 0.5rem;
    }
    </style>
    
    <script src="../js/script.js"></script>
</body>
</html>