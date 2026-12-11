<?php
/**
 * add_task.php
 * Shows the Add Task form and inserts validated tasks into MySQL
 * using a prepared statement.
 */

require_once 'db_connect.php';

$subject     = '';
$title       = '';
$description = '';
$dueDate     = '';
$priority    = 'Medium';

$errors            = [];
$successMessage    = '';
$allowedPriorities = ['Low', 'Medium', 'High'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject     = trim($_POST['subject'] ?? '');
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $dueDate     = trim($_POST['due_date'] ?? '');
    $priority    = trim($_POST['priority'] ?? 'Medium');

    // Server-side validation
    if ($subject === '') {
        $errors[] = 'Please enter a subject name.';
    } elseif (strlen($subject) > 100) {
        $errors[] = 'Subject name cannot exceed 100 characters.';
    }

    if ($title === '') {
        $errors[] = 'Please enter a task title.';
    } elseif (strlen($title) > 150) {
        $errors[] = 'Task title cannot exceed 150 characters.';
    }

    if ($description === '') {
        $errors[] = 'Please enter a description.';
    }

    $parsedDate = DateTime::createFromFormat('Y-m-d', $dueDate);
    if ($dueDate === '' || !$parsedDate || $parsedDate->format('Y-m-d') !== $dueDate) {
        $errors[] = 'Please choose a valid due date.';
    }

    if (!in_array($priority, $allowedPriorities, true)) {
        $errors[] = 'Please choose a valid priority (Low, Medium, or High).';
    }

    if (empty($errors)) {
        $sql  = 'INSERT INTO tasks (subject, title, description, due_date, priority) VALUES (?, ?, ?, ?, ?)';
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('sssss', $subject, $title, $description, $dueDate, $priority);

            if ($stmt->execute()) {
                $successMessage = 'Study task added successfully!';
                $subject        = '';
                $title          = '';
                $description    = '';
                $dueDate        = '';
                $priority       = 'Medium';
            } else {
                $errors[] = 'Could not save the task. Please try again.';
            }

            $stmt->close();
        } else {
            $errors[] = 'Database error while preparing the insert query.';
        }
    }
}

$pageTitle  = 'Add Task';
$activePage = 'add_task';
include 'navbar.php';
?>

<section class="page-header">
    <h1>Add New Study Task</h1>
    <p>Create a new assignment, revision topic, or lab task to stay on track.</p>
</section>

<section class="content-card form-card">
    <?php if ($successMessage !== ''): ?>
        <div class="alert alert-success" role="status">
            <span><?php echo esc($successMessage); ?></span>
            <a href="view_tasks.php" class="alert-link">View all tasks &rarr;</a>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo esc($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div id="clientErrorBox" class="alert alert-error hidden" role="alert"></div>

    <form id="addTaskForm" method="POST" action="add_task.php" novalidate>
        <div class="form-grid">
            <div class="form-group">
                <label for="subject">Subject Name <span class="required">*</span></label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    maxlength="100"
                    placeholder="e.g., Web Technology"
                    value="<?php echo esc($subject); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="title">Task Title <span class="required">*</span></label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="150"
                    placeholder="e.g., Prepare PHP &amp; MySQL Lab Notes"
                    value="<?php echo esc($title); ?>"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description <span class="required">*</span></label>
            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Write chapters, topics, or lab requirements..."
                required
            ><?php echo esc($description); ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="due_date">Due Date <span class="required">*</span></label>
                <input
                    type="date"
                    id="due_date"
                    name="due_date"
                    value="<?php echo esc($dueDate); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="priority">Priority <span class="required">*</span></label>
                <select id="priority" name="priority" required>
                    <?php foreach ($allowedPriorities as $level): ?>
                        <option value="<?php echo esc($level); ?>" <?php echo ($priority === $level) ? 'selected' : ''; ?>>
                            <?php echo esc($level); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add Task</button>
            <a href="view_tasks.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

<?php
$conn->close();
include 'footer.php';
?>
