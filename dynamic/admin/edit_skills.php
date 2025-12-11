<?php
// admin/edit_skills.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';

$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new skill
    if (isset($_POST['add_skill'])) {
        $category = $_POST['category'] ?? '';
        $skill_name = $_POST['skill_name'] ?? '';
        $proficiency = $_POST['proficiency'] ?? 3;
        
        // Check if skill already exists in category
        $existing = $db->select("SELECT id FROM skills WHERE category = ? AND skill_name = ?", [$category, $skill_name]);
        
        if (empty($existing)) {
            $sql = "INSERT INTO skills (category, skill_name, proficiency) VALUES (?, ?, ?)";
            $stmt = $db->getConnection()->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ssi", $category, $skill_name, $proficiency);
                if ($stmt->execute()) {
                    $message = '<div class="success-message">Skill added successfully!</div>';
                } else {
                    $message = '<div class="error-message">Error adding skill: ' . $stmt->error . '</div>';
                }
                $stmt->close();
            }
        } else {
            $message = '<div class="error-message">Skill already exists in this category!</div>';
        }
    }
    
    // Handle delete
    if (isset($_POST['delete_skill'])) {
        $id = $_POST['skill_id'] ?? 0;
        
        $sql = "DELETE FROM skills WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $message = '<div class="success-message">Skill deleted successfully!</div>';
            $stmt->close();
        }
    }
    
    // Handle update
    if (isset($_POST['update_skill'])) {
        $id = $_POST['skill_id'] ?? 0;
        $proficiency = $_POST['proficiency'] ?? 3;
        
        $sql = "UPDATE skills SET proficiency = ? WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ii", $proficiency, $id);
            $stmt->execute();
            $message = '<div class="success-message">Skill updated successfully!</div>';
            $stmt->close();
        }
    }
}

// Get all skills grouped by category
$skillsByCategory = [];
$allSkills = $db->select("SELECT * FROM skills ORDER BY category, skill_name");

foreach ($allSkills as $skill) {
    $category = $skill['category'];
    if (!isset($skillsByCategory[$category])) {
        $skillsByCategory[$category] = [];
    }
    $skillsByCategory[$category][] = $skill;
}

// Get unique categories for dropdown
$categories = array_unique(array_column($allSkills, 'category'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Skills - Admin</title>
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
            <a href="edit_skills.php" class="active"><i class="fas fa-code"></i> Edit Skills</a>
            <a href="edit_projects.php"><i class="fas fa-project-diagram"></i> Manage Projects</a>
            <a href="edit_education.php"><i class="fas fa-graduation-cap"></i> Edit Education</a>
            <a href="upload_image.php"><i class="fas fa-image"></i> Upload Images</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>
    
    <div class="admin-main">
        <header class="admin-header">
            <h1>Edit Technical Skills</h1>
            <div class="admin-info">
                <span><i class="far fa-user"></i> <?php echo $_SESSION['username']; ?></span>
                <a href="../index.php" target="_blank" class="btn btn-small"><i class="fas fa-eye"></i> View Site</a>
            </div>
        </header>
        
        <div class="admin-content">
            <?php echo $message; ?>
            
            <!-- Add Skill Form -->
            <div class="admin-form-section">
                <h2><i class="fas fa-plus-circle"></i> Add New Skill</h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="add_skill" value="1">
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                            <?php endforeach; ?>
                            <option value="new">+ Add New Category</option>
                        </select>
                        <input type="text" id="new_category" name="new_category" placeholder="New category name" style="display: none; margin-top: 0.5rem;">
                    </div>
                    
                    <div class="form-group">
                        <label for="skill_name">Skill Name *</label>
                        <input type="text" id="skill_name" name="skill_name" required placeholder="e.g., React, Node.js, MongoDB">
                    </div>
                    
                    <div class="form-group">
                        <label for="proficiency">Proficiency Level (1-5) *</label>
                        <div class="proficiency-selector">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <label class="proficiency-option">
                                <input type="radio" name="proficiency" value="<?php echo $i; ?>" <?php echo $i == 3 ? 'checked' : ''; ?>>
                                <span class="proficiency-dots">
                                    <?php for ($j = 1; $j <= 5; $j++): ?>
                                    <span class="dot <?php echo $j <= $i ? 'active' : ''; ?>"></span>
                                    <?php endfor; ?>
                                </span>
                                <span class="proficiency-label">
                                    <?php 
                                    $labels = ['Beginner', 'Basic', 'Intermediate', 'Advanced', 'Expert'];
                                    echo $labels[$i-1];
                                    ?>
                                </span>
                            </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Skill</button>
                </form>
            </div>
            
            <!-- Existing Skills by Category -->
            <div class="admin-list-section">
                <h2><i class="fas fa-list"></i> Existing Skills (<?php echo count($allSkills); ?>)</h2>
                
                <?php if (empty($allSkills)): ?>
                    <div class="empty-state">
                        <i class="fas fa-code fa-3x"></i>
                        <p>No skills added yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($skillsByCategory as $category => $skills): ?>
                    <div class="skills-category-section">
                        <h3><?php echo htmlspecialchars($category); ?></h3>
                        <div class="skills-list-admin">
                            <?php foreach ($skills as $skill): ?>
                            <div class="skill-item-admin">
                                <div class="skill-info">
                                    <span class="skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></span>
                                    <div class="skill-proficiency">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="dot <?php echo $i <= $skill['proficiency'] ? 'active' : ''; ?>"></span>
                                        <?php endfor; ?>
                                        <span class="proficiency-text">(<?php echo $skill['proficiency']; ?>/5)</span>
                                    </div>
                                </div>
                                <div class="skill-actions">
                                    <!-- Update Proficiency Form -->
                                    <form method="POST" class="inline-form proficiency-form">
                                        <input type="hidden" name="skill_id" value="<?php echo $skill['id']; ?>">
                                        <div class="proficiency-slider">
                                            <input type="range" min="1" max="5" value="<?php echo $skill['proficiency']; ?>" 
                                                   name="proficiency" onchange="this.form.submit()">
                                        </div>
                                        <input type="hidden" name="update_skill" value="1">
                                    </form>
                                    
                                    <!-- Delete Form -->
                                    <form method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this skill?');">
                                        <input type="hidden" name="skill_id" value="<?php echo $skill['id']; ?>">
                                        <button type="submit" name="delete_skill" class="btn btn-small btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
    // Toggle between select and text input for new category
    document.getElementById('category').addEventListener('change', function() {
        const newCategoryInput = document.getElementById('new_category');
        if (this.value === 'new') {
            newCategoryInput.style.display = 'block';
            newCategoryInput.required = true;
            // Update the form to use new category
            const originalInput = document.createElement('input');
            originalInput.type = 'hidden';
            originalInput.name = 'category';
            originalInput.value = '';
            this.parentNode.appendChild(originalInput);
        } else {
            newCategoryInput.style.display = 'none';
            newCategoryInput.required = false;
        }
    });
    
    // When new category is typed, update the hidden input
    document.getElementById('new_category').addEventListener('input', function() {
        const hiddenInput = document.querySelector('input[name="category"][type="hidden"]');
        if (hiddenInput) {
            hiddenInput.value = this.value;
        }
    });
    </script>
    
    <style>
    .proficiency-selector {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .proficiency-option {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.5rem;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .proficiency-option:hover {
        background: #f1f5f9;
    }
    
    .proficiency-option input[type="radio"] {
        margin: 0;
    }
    
    .proficiency-dots {
        display: flex;
        gap: 4px;
    }
    
    .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #e2e8f0;
    }
    
    .dot.active {
        background-color: var(--accent-color);
    }
    
    .proficiency-label {
        font-size: 0.875rem;
        color: var(--gray-color);
    }
    
    .skills-category-section {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .skills-category-section h3 {
        margin: 0 0 1rem 0;
        color: var(--primary-color);
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .skills-list-admin {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .skill-item-admin {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 4px;
    }
    
    .skill-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .skill-proficiency {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .proficiency-text {
        font-size: 0.875rem;
        color: var(--gray-color);
    }
    
    .skill-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .proficiency-form {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .proficiency-slider input[type="range"] {
        width: 100px;
    }
    </style>
    
    <script src="../js/script.js"></script>
</body>
</html>