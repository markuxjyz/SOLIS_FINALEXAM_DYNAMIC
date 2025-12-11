<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

$auth = new Auth();
$auth->requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Resume CMS</title>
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
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="edit_about.php"><i class="fas fa-user-edit"></i> Edit About</a>
            <a href="edit_skills.php"><i class="fas fa-code"></i> Edit Skills</a>
            <a href="edit_projects.php"><i class="fas fa-project-diagram"></i> Manage Projects</a>
            <a href="edit_education.php"><i class="fas fa-graduation-cap"></i> Edit Education</a>
            <a href="upload_image.php"><i class="fas fa-image"></i> Upload Images</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>
    
    <div class="admin-main">
        <header class="admin-header">
            <h1>Dashboard</h1>
            <div class="admin-info">
                <span><i class="far fa-user"></i> <?php echo $_SESSION['username']; ?></span>
                <a href="../index.php" target="_blank" class="btn btn-small"><i class="fas fa-eye"></i> View Site</a>
            </div>
        </header>
        
        <div class="admin-content">
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #4CAF50;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3>About Sections</h3>
                        <p>6 Sections</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #2196F3;">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Skills</h3>
                        <p>15 Skills</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #FF9800;">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Projects</h3>
                        <p>0 Projects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #9C27B0;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Education</h3>
                        <p>3 Entries</p>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="edit_about.php" class="action-btn">
                        <i class="fas fa-user-edit"></i>
                        <span>Update About Info</span>
                    </a>
                    <a href="edit_projects.php" class="action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add New Project</span>
                    </a>
                    <a href="upload_image.php" class="action-btn">
                        <i class="fas fa-upload"></i>
                        <span>Upload Images/GIFs</span>
                    </a>
                </div>
            </div>
            
            <div class="recent-activity">
                <h2>Recent Activity</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div class="activity-content">
                            <p>About section updated</p>
                            <small>Just now</small>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div class="activity-content">
                            <p>You logged in</p>
                            <small>5 minutes ago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../js/script.js"></script>
</body>
</html>