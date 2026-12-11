<?php
/**
 * index.php
 * Home / Dashboard page displaying welcome message, task counts,
 * and upcoming pending tasks from MySQL.
 */

require_once 'db_connect.php';

$totalTasks     = 0;
$pendingTasks   = 0;
$completedTasks = 0;

// Fetch total, pending, and completed counts
$statsSql = "SELECT
                COUNT(*) AS total_tasks,
                COALESCE(SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END), 0) AS pending_tasks,
                COALESCE(SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END), 0) AS completed_tasks
             FROM tasks";

$statsStmt = $conn->prepare($statsSql);
if ($statsStmt) {
    $statsStmt->execute();
    $statsRow = $statsStmt->get_result()->fetch_assoc();
    if ($statsRow) {
        $totalTasks     = (int) $statsRow['total_tasks'];
        $pendingTasks   = (int) $statsRow['pending_tasks'];
        $completedTasks = (int) $statsRow['completed_tasks'];
    }
    $statsStmt->close();
}

// Fetch next 5 pending tasks sorted by earliest due date
$upcomingTasks = [];
$pendingStatus = 'Pending';
$upcomingSql   = "SELECT id, subject, title, due_date, priority
                  FROM tasks
                  WHERE status = ?
                  ORDER BY due_date ASC, id DESC
                  LIMIT 5";

$upcomingStmt = $conn->prepare($upcomingSql);
if ($upcomingStmt) {
    $upcomingStmt->bind_param('s', $pendingStatus);
    $upcomingStmt->execute();
    $result = $upcomingStmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $upcomingTasks[] = $row;
    }
    $upcomingStmt->close();
}

$pageTitle  = 'Dashboard';
$activePage = 'home';
include 'navbar.php';
?>

<section class="hero-card">
    <div class="hero-text">
        <span class="pill-badge">Academic Productivity</span>
        <h1>Welcome to Your Study Planner</h1>
        <p>
            Stay organized with your college coursework, track upcoming deadlines,
            and manage your pending and completed tasks in one place.
        </p>
        <div class="hero-actions">
            <a href="add_task.php" class="btn btn-primary">+ Add New Task</a>
            <a href="view_tasks.php" class="btn btn-secondary">View All Tasks</a>
        </div>
    </div>
    <div class="hero-date-box">
        <span class="hero-date-label">Today</span>
        <strong class="hero-date-value"><?php echo esc(date('l, d M Y')); ?></strong>
    </div>
</section>

<section class="stats-grid" aria-label="Task statistics">
    <article class="stat-card stat-total">
        <div class="stat-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 11l3 3L22 4"></path>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-label">Total Tasks</span>
            <strong class="stat-number"><?php echo $totalTasks; ?></strong>
        </div>
    </article>

    <article class="stat-card stat-pending">
        <div class="stat-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-label">Pending Tasks</span>
            <strong class="stat-number"><?php echo $pendingTasks; ?></strong>
        </div>
    </article>

    <article class="stat-card stat-completed">
        <div class="stat-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-label">Completed Tasks</span>
            <strong class="stat-number"><?php echo $completedTasks; ?></strong>
        </div>
    </article>
</section>

<section class="content-card">
    <div class="card-header">
        <div>
            <h2>Upcoming Pending Tasks</h2>
            <p class="card-subtitle">Your next study tasks sorted by due date</p>
        </div>
        <a href="view_tasks.php" class="text-link">Manage all tasks &rarr;</a>
    </div>

    <?php if (empty($upcomingTasks)): ?>
        <div class="empty-state">
            <p>All caught up! You have no pending tasks right now.</p>
            <a href="add_task.php" class="btn btn-primary">Add a Study Task</a>
        </div>
    <?php else: ?>
        <div class="upcoming-list">
            <?php $todayDate = date('Y-m-d'); ?>
            <?php foreach ($upcomingTasks as $task): ?>
                <?php $isOverdue = ($task['due_date'] < $todayDate); ?>
                <div class="upcoming-item">
                    <div class="upcoming-main">
                        <span class="subject-tag"><?php echo esc($task['subject']); ?></span>
                        <h3><?php echo esc($task['title']); ?></h3>
                    </div>
                    <div class="upcoming-meta">
                        <span class="due-text">Due: <?php echo esc(date('d M Y', strtotime($task['due_date']))); ?></span>
                        <?php if ($isOverdue): ?>
                            <span class="badge status-not-completed">Not Completed</span>
                        <?php endif; ?>
                        <span class="badge priority-<?php echo esc(strtolower($task['priority'])); ?>">
                            <?php echo esc($task['priority']); ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
$conn->close();
include 'footer.php';
?>
