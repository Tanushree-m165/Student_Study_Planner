<?php
/**
 * view_tasks.php
 * Lists all study tasks from MySQL in a table with Complete and Delete buttons.
 */

require_once 'db_connect.php';

$flashMessages = [
    'completed' => ['type' => 'success', 'text' => 'Task marked as completed!'],
    'deleted'   => ['type' => 'success', 'text' => 'Task deleted successfully.'],
    'error'     => ['type' => 'error',   'text' => 'Unable to process the requested action.'],
];

$msgKey = $_GET['msg'] ?? '';
$flash  = $flashMessages[$msgKey] ?? null;

$tasks = [];
$sql   = "SELECT id, subject, title, description, due_date, priority, status
          FROM tasks
          ORDER BY FIELD(status, 'Pending', 'Completed'), due_date ASC, id DESC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
    $stmt->close();
}

$pageTitle  = 'View Tasks';
$activePage = 'view_tasks';
include 'navbar.php';
?>

<section class="page-header page-header-flex">
    <div>
        <h1>All Study Tasks</h1>
        <p>Track your assignments, mark completed tasks, or remove finished items.</p>
    </div>
    <a href="add_task.php" class="btn btn-primary">+ Add Task</a>
</section>

<?php if ($flash !== null): ?>
    <div class="alert alert-<?php echo esc($flash['type']); ?>" role="status">
        <span><?php echo esc($flash['text']); ?></span>
    </div>
<?php endif; ?>

<section class="content-card">
    <div class="table-controls">
        <div class="filter-buttons" role="group" aria-label="Filter tasks by status">
            <button type="button" class="filter-btn active" data-filter="all">All</button>
            <button type="button" class="filter-btn" data-filter="pending">Pending</button>
            <button type="button" class="filter-btn" data-filter="not-completed">Not Completed</button>
            <button type="button" class="filter-btn" data-filter="completed">Completed</button>
        </div>
        <div class="search-box">
            <input
                type="search"
                id="taskSearch"
                placeholder="Search by subject or title..."
                aria-label="Search tasks"
            >
        </div>
    </div>

    <?php if (empty($tasks)): ?>
        <div class="empty-state">
            <p>No study tasks found yet. Start by adding your first task!</p>
            <a href="add_task.php" class="btn btn-primary">+ Add First Task</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table" id="tasksTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Task Title</th>
                        <th>Description</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $rowNumber = 1;
                        $todayDate = date('Y-m-d');
                    ?>
                    <?php foreach ($tasks as $task): ?>
                        <?php
                            $isCompleted  = ($task['status'] === 'Completed');
                            $isOverdue    = (!$isCompleted && $task['due_date'] < $todayDate);
                            $displayStatus = $isCompleted
                                ? 'Completed'
                                : ($isOverdue ? 'Not Completed' : 'Pending');
                            $statusSlug   = $isCompleted
                                ? 'completed'
                                : ($isOverdue ? 'not-completed' : 'pending');
                            $prioritySlug = strtolower($task['priority']);
                        ?>
                        <tr
                            class="task-row <?php echo $isCompleted ? 'row-completed' : ''; ?>"
                            data-status="<?php echo esc($statusSlug); ?>"
                            data-search="<?php echo esc(strtolower($task['subject'] . ' ' . $task['title'] . ' ' . $task['description'])); ?>"
                        >
                            <td><?php echo $rowNumber++; ?></td>
                            <td>
                                <span class="subject-tag"><?php echo esc($task['subject']); ?></span>
                            </td>
                            <td class="task-title-cell"><?php echo esc($task['title']); ?></td>
                            <td class="task-desc-cell"><?php echo esc($task['description']); ?></td>
                            <td class="nowrap"><?php echo esc(date('d M Y', strtotime($task['due_date']))); ?></td>
                            <td>
                                <span class="badge priority-<?php echo esc($prioritySlug); ?>">
                                    <?php echo esc($task['priority']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge status-<?php echo esc($statusSlug); ?>">
                                    <?php echo esc($displayStatus); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if (!$isCompleted): ?>
                                        <form method="POST" action="complete_task.php" class="inline-form">
                                            <input type="hidden" name="id" value="<?php echo (int) $task['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                Complete
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="done-label">&#10003; Done</span>
                                    <?php endif; ?>

                                    <form method="POST" action="delete_task.php" class="inline-form delete-form">
                                        <input type="hidden" name="id" value="<?php echo (int) $task['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p id="noFilterResults" class="empty-filter-msg hidden">
            No tasks match your current filter.
        </p>
    <?php endif; ?>
</section>

<?php
$conn->close();
include 'footer.php';
?>
