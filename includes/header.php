<?php

if (!isset($pageTitle)) $pageTitle = 'StudyFlow Productivity';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="StudyFlow Productivity – A smart organizer for students and professionals.">
    <title><?php echo e($pageTitle); ?> | StudyFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/studyflow/assets/css/style.css">
</head>
<body>
<?php if (isset($_SESSION['user_id'])): ?>
<div class="app-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <span class="logo-icon">📚</span>
                <span class="logo-text">StudyFlow</span>
            </div>
            <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">&times;</button>
        </div>

        <nav class="sidebar-nav">
            <a href="/studyflow/dashboard.php" class="nav-link <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
                <span class="nav-icon">🏠</span><span class="nav-label">Dashboard</span>
            </a>
            <a href="/studyflow/modules/notes.php" class="nav-link <?php echo $currentPage === 'notes' ? 'active' : ''; ?>">
                <span class="nav-icon">📝</span><span class="nav-label">Notes</span>
            </a>
            <a href="/studyflow/modules/meetings.php" class="nav-link <?php echo $currentPage === 'meetings' ? 'active' : ''; ?>">
                <span class="nav-icon">🤝</span><span class="nav-label">Meetings</span>
            </a>
            <a href="/studyflow/modules/schedules.php" class="nav-link <?php echo $currentPage === 'schedules' ? 'active' : ''; ?>">
                <span class="nav-icon">📅</span><span class="nav-label">Schedules</span>
            </a>
            <a href="/studyflow/modules/reminders.php" class="nav-link <?php echo $currentPage === 'reminders' ? 'active' : ''; ?>">
                <span class="nav-icon">⏰</span><span class="nav-label">Reminders</span>
            </a>
            <a href="/studyflow/modules/profile.php" class="nav-link <?php echo $currentPage === 'profile' ? 'active' : ''; ?>">
                <span class="nav-icon">👤</span><span class="nav-label">Profile</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="theme-toggle" id="themeToggle" title="Toggle dark mode">
                <span class="theme-icon" id="themeIcon">🌙</span>
                <span class="nav-label">Dark Mode</span>
            </div>
            <a href="/studyflow/auth/logout.php" class="nav-link logout-link">
                <span class="nav-icon">🚪</span><span class="nav-label">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main content area -->
    <main class="main-content">
        <header class="topbar">
            <button class="hamburger" id="hamburger" aria-label="Open sidebar">
                <span></span><span></span><span></span>
            </button>
            <h1 class="topbar-title"><?php echo e($pageTitle); ?></h1>
            <div class="topbar-right">
                <span class="user-greeting">Hi, <?php echo e($_SESSION['full_name'] ?? 'User'); ?></span>
            </div>
        </header>

        <div class="content-area">
<?php endif; ?>
