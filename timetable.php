<?php
/**
 * timetable.php
 * Displays the weekly study timetable from Monday to Saturday.
 */

require_once 'db_connect.php';

$daysOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$todayName = date('l');

$scheduleByDay = [];
foreach ($daysOrder as $day) {
    $scheduleByDay[$day] = [];
}

$sql = "SELECT day_name, study_time, subject, topic
        FROM timetable
        ORDER BY FIELD(day_name, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), id ASC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $day = $row['day_name'];
        if (isset($scheduleByDay[$day])) {
            $scheduleByDay[$day][] = $row;
        }
    }
    $stmt->close();
}

$pageTitle  = 'Study Timetable';
$activePage = 'timetable';
include 'navbar.php';
?>

<section class="page-header">
    <h1>Weekly Study Timetable</h1>
    <p>A simple Monday-to-Saturday study routine to balance every college subject.</p>
</section>

<section class="timetable-grid" aria-label="Monday to Saturday Study Timetable">
    <?php foreach ($scheduleByDay as $day => $slots): ?>
        <?php $isToday = ($day === $todayName); ?>
        <article class="day-card <?php echo $isToday ? 'day-today' : ''; ?>">
            <div class="day-card-header">
                <h2><?php echo esc($day); ?></h2>
                <?php if ($isToday): ?>
                    <span class="badge status-completed">Today</span>
                <?php endif; ?>
            </div>

            <?php if (empty($slots)): ?>
                <p class="day-empty">No study sessions scheduled.</p>
            <?php else: ?>
                <div class="slot-list">
                    <?php foreach ($slots as $slot): ?>
                        <div class="slot-item">
                            <span class="slot-time"><?php echo esc($slot['study_time']); ?></span>
                            <strong class="slot-subject"><?php echo esc($slot['subject']); ?></strong>
                            <p class="slot-topic"><?php echo esc($slot['topic']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

<section class="content-card timetable-table-section">
    <div class="card-header">
        <div>
            <h2>Complete Timetable Overview</h2>
            <p class="card-subtitle">All Monday-to-Saturday study timings at a glance</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Study Timing</th>
                    <th>Subject</th>
                    <th>Focus Topic</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($scheduleByDay as $day => $slots): ?>
                    <?php foreach ($slots as $slot): ?>
                        <tr>
                            <td class="nowrap"><strong><?php echo esc($day); ?></strong></td>
                            <td class="nowrap"><?php echo esc($slot['study_time']); ?></td>
                            <td><span class="subject-tag"><?php echo esc($slot['subject']); ?></span></td>
                            <td><?php echo esc($slot['topic']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
$conn->close();
include 'footer.php';
?>
