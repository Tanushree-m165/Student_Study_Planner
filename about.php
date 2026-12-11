<?php
/**
 * about.php
 * Explains the purpose of Student Study Planner and the technologies used.
 */

$pageTitle  = 'About';
$activePage = 'about';
include 'navbar.php';
?>

<section class="page-header">
    <h1>About Student Study Planner</h1>
    <p>Learn why this planner was created and how the core web technologies work together.</p>
</section>

<section class="content-card">
    <h2>Purpose of the Application</h2>
    <p class="about-paragraph">
        <strong>Student Study Planner</strong> is a beginner-friendly web application developed as a
        college Web Technology Lab Part-B project. College students often juggle multiple subjects,
        lab records, internal assessments, and project deadlines at the same time.
    </p>
    <p class="about-paragraph">
        This planner provides one clean dashboard to add study tasks with priority levels and due dates,
        track pending versus completed work, delete finished tasks, and follow a consistent weekly
        Monday-to-Saturday study timetable.
    </p>
</section>

<section class="about-grid">
    <article class="content-card">
        <h2>Key Features</h2>
        <ul class="feature-list">
            <li><strong>Dashboard Overview:</strong> Real-time counts of total, pending, and completed tasks.</li>
            <li><strong>Add Tasks:</strong> Simple form with subject, title, description, due date, and priority.</li>
            <li><strong>Manage Tasks:</strong> Searchable and filterable table with Complete and Delete actions.</li>
            <li><strong>Weekly Timetable:</strong> Structured Monday-to-Saturday study schedule stored in MySQL.</li>
            <li><strong>Secure Queries:</strong> Uses MySQLi prepared statements and escaped output.</li>
        </ul>
    </article>

    <article class="content-card">
        <h2>Technologies Used</h2>
        <div class="tech-grid">
            <div class="tech-item">
                <h3>HTML5</h3>
                <p>Provides semantic page structure for forms, tables, cards, and navigation.</p>
            </div>
            <div class="tech-item">
                <h3>CSS3</h3>
                <p>Creates the clean pastel theme, rounded cards, and responsive layout.</p>
            </div>
            <div class="tech-item">
                <h3>JavaScript</h3>
                <p>Handles client-side form validation, live filtering, and delete confirmations.</p>
            </div>
            <div class="tech-item">
                <h3>PHP</h3>
                <p>Processes forms, connects to MySQL, and performs CRUD operations on tasks.</p>
            </div>
            <div class="tech-item">
                <h3>MySQL</h3>
                <p>Stores tasks and timetable data in the <code>student_study_planner</code> database.</p>
            </div>
            <div class="tech-item">
                <h3>XAMPP</h3>
                <p>Runs the local Apache web server and MySQL database during development.</p>
            </div>
        </div>
    </article>
</section>

<?php
include 'footer.php';
?>
