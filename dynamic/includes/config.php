<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'resume_db');

define('SITE_URL', 'http://localhost/resume-website');
define('UPLOAD_PATH', 'uploads/');

// Set default timezone
date_default_timezone_set('Asia/Manila');
?>