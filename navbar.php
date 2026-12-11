<?php
/**
 * navbar.php
 * Shared HTML <head> and top navigation bar for every page.
 */

if (!function_exists('esc')) {
    // Escapes text before printing into HTML to prevent XSS
    function esc($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$pageTitle  = $pageTitle  ?? 'Student Study Planner';
$activePage = $activePage ?? 'home';

$navItems = [
    'home'       => ['label' => 'Home',       'href' => 'index.php'],
    'add_task'   => ['label' => 'Add Task',   'href' => 'add_task.php'],
    'view_tasks' => ['label' => 'View Tasks', 'href' => 'view_tasks.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc($pageTitle); ?> | Student Study Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-container">
            <a href="index.php" class="brand-logo">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                </span>
                <span>Student Study Planner</span>
            </a>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <nav class="nav-links" id="navLinks">
                <?php foreach ($navItems as $key => $item): ?>
                    <a
                        href="<?php echo esc($item['href']); ?>"
                        class="nav-link <?php echo ($activePage === $key) ? 'active' : ''; ?>"
                    >
                        <?php echo esc($item['label']); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main class="container main-content">
