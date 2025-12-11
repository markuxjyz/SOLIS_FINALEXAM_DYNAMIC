<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

$db = new Database();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>John Mark Solis - Resume Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Mono:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h1>JMS</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="login.php" class="admin-btn"><i class="fas fa-lock"></i> Admin</a></li>
            </ul>
            <div class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h2 class="hero-title">John Mark Mercado Solis</h2>
                <p class="hero-subtitle">Computer Science Student & Aspiring Software Engineer</p>
                <p class="hero-desc">Passionate about creating impactful solutions through code and leadership</p>
                <div class="hero-contact">
                    <p><i class="fas fa-map-marker-alt"></i> Cavite, Philippines</p>
                    <p><i class="fas fa-phone"></i> (0951) 872 4343</p>
                    <p><i class="fas fa-envelope"></i> johnmark.solis.cvt@eac.edu.ph</p>
                </div>
                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">View Projects</a>
                    <a href="#contact" class="btn btn-secondary">Contact Me</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="profile-image">
                    <img src="<?php echo $base_url; ?>/upload/m.jpg" alt="John Mark Solis" class="profile-photo">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <div class="about-content">
                <?php
                $aboutSections = $db->select("SELECT * FROM about ORDER BY id");
                foreach ($aboutSections as $section):
                ?>
                <div class="about-card">
                    <h3><?php echo ucfirst($section['section']); ?></h3>
                    <p><?php echo htmlspecialchars($section['content']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section bg-light">
        <div class="container">
            <h2 class="section-title">Technical Skills</h2>
            <div class="skills-grid">
                <?php
                $skills = $db->select("SELECT * FROM skills ORDER BY category, skill_name");
                $currentCategory = '';
                foreach ($skills as $skill):
                    if ($currentCategory !== $skill['category']):
                        if ($currentCategory !== ''):
                            echo '</div></div>';
                        endif;
                        $currentCategory = $skill['category'];
                ?>
                <div class="skill-category">
                    <h3><?php echo $skill['category']; ?></h3>
                    <div class="skills-list">
                <?php endif; ?>
                        <div class="skill-item">
                            <span class="skill-name"><?php echo $skill['skill_name']; ?></span>
                            <div class="skill-bar">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="skill-dot <?php echo $i <= $skill['proficiency'] ? 'active' : ''; ?>"></div>
                                <?php endfor; ?>
                            </div>
                        </div>
                <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="section">
        <div class="container">
            <h2 class="section-title">Projects</h2>
            <div class="projects-grid">
                <?php
                $projects = $db->select("SELECT * FROM projects ORDER BY project_date DESC");
                if (empty($projects)):
                ?>
                <div class="no-projects">
                    <i class="fas fa-code-branch fa-3x"></i>
                    <h3>No Projects Yet</h3>
                    <p>Projects will be displayed here once added by admin.</p>
                </div>
                <?php else: ?>
                    <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <?php if (!empty($project['image_url'])): ?>
                        <div class="project-image">
                            <img src="uploads/<?php echo $project['image_url']; ?>" alt="<?php echo $project['title']; ?>">
                        </div>
                        <?php endif; ?>
                        <div class="project-content">
                            <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p><?php echo htmlspecialchars($project['description']); ?></p>
                            <div class="project-tech">
                                <?php
                                $techs = explode(',', $project['technologies']);
                                foreach ($techs as $tech):
                                ?>
                                <span class="tech-tag"><?php echo trim($tech); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="project-date">
                                <i class="far fa-calendar"></i> 
                                <?php echo date('F Y', strtotime($project['project_date'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education" class="section bg-light">
        <div class="container">
            <h2 class="section-title">Education & Certifications</h2>
            <div class="education-timeline">
                <?php
                $education = $db->select("SELECT * FROM education ORDER BY start_year DESC");
                foreach ($education as $edu):
                ?>
                <div class="timeline-item">
                    <div class="timeline-date">
                        <?php echo $edu['start_year']; ?> - 
                        <?php echo $edu['is_current'] ? 'Present' : $edu['end_year']; ?>
                    </div>
                    <div class="timeline-content">
                        <h3><?php echo htmlspecialchars($edu['institution']); ?></h3>
                        <h4><?php echo htmlspecialchars($edu['degree']); ?></h4>
                        <p><?php echo htmlspecialchars($edu['description']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <h3>John Mark Solis</h3>
                    <p>Aspiring Software Engineer & Student Leader</p>
                </div>
                <div class="footer-contact">
                    <h4>Contact Info</h4>
                    <p><i class="fas fa-envelope"></i> johnmark.solis.cvt@eac.edu.ph</p>
                    <p><i class="fas fa-phone"></i> (0951) 872 4343</p>
                    <p><i class="fas fa-map-marker-alt"></i> Cavite, Philippines</p>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <a href="#home">Home</a>
                    <a href="#about">About</a>
                    <a href="#projects">Projects</a>
                    <a href="#education">Education</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> John Mark Solis. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>