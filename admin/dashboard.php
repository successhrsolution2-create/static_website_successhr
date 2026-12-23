<?php
// session_start();
include 'common/db_connection.php';
include 'comman/header.php';

$today = date("Y-m-d");

/* ---------------------------------------------
   Helper function for safe count queries
--------------------------------------------- */
function fetchCount($conn, $query, $param = null) {
    $stmt = $conn->prepare($query);
    if ($param) $stmt->bind_param("s", $param);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return $res['total'] ?? 0;
}

// Summary Data
$todo_count    = fetchCount($conn, "SELECT COUNT(*) as total FROM schedule WHERE date=? AND type='todo'", $today);
$meeting_count = fetchCount($conn, "SELECT COUNT(*) as total FROM schedule WHERE date=? AND type='meeting'", $today);
$total_tasks   = fetchCount($conn, "SELECT COUNT(*) as total FROM schedule");
?>

<div class="container title-card">
    <h2 class="mb-4">Dashboard</h2>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Today's To-Dos</h5>
                    <h3><?= $todo_count ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Today's Meetings</h5>
                    <h3><?= $meeting_count ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Tasks</h5>
                    <h3><?= $total_tasks ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div id='calendar'></div>

    <!-- Upcoming Tasks -->
    <h3 class="mt-5">Upcoming Tasks</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Type</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $stmt = $conn->prepare("SELECT * FROM schedule WHERE date >= ? ORDER BY date,time");
        $stmt->bind_param("s", $today);
        $stmt->execute();
        $tasks = $stmt->get_result();
        while($task = $tasks->fetch_assoc()):
            $status_class = $task['status'] == 'Completed' ? 'text-success' : 'text-danger';
        ?>
            <tr>
                <td><?= htmlspecialchars($task['date']) ?></td>
                <td><?= htmlspecialchars($task['title']) ?></td>
                <td><?= htmlspecialchars($task['type']) ?></td>
                <td><?= htmlspecialchars($task['time']) ?></td>
                <td class="<?= $status_class ?>"><?= htmlspecialchars($task['status']) ?></td>
                <td>
                    <?php if($task['status'] == 'Pending'): ?>
                        <form method="post" action="update_status.php"><?= csrfInput() ?><input type="hidden" name="id" value="<?= (int)$task['id'] ?>"><button name="status" value="Completed" class="btn btn-sm btn-success">Mark Complete</button></form>
                    <?php else: ?>
                        <form method="post" action="update_status.php"><?= csrfInput() ?><input type="hidden" name="id" value="<?= (int)$task['id'] ?>"><button name="status" value="Pending" class="btn btn-sm btn-warning">Mark Pending</button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Completed Tasks -->
    <h3 class="mt-5">Completed Tasks</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Type</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $stmt = $conn->prepare("SELECT * FROM schedule WHERE status='Completed' ORDER BY date DESC, time DESC");
        $stmt->execute();
        $completed = $stmt->get_result();
        while($task = $completed->fetch_assoc()):
        ?>
            <tr>
                <td><?= htmlspecialchars($task['date']) ?></td>
                <td><?= htmlspecialchars($task['title']) ?></td>
                <td><?= htmlspecialchars($task['type']) ?></td>
                <td><?= htmlspecialchars($task['time']) ?></td>
                <td class="text-success"><?= htmlspecialchars($task['status']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Past Tasks -->
    <h3 class="mt-5">Past Tasks</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Type</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $stmt2 = $conn->prepare("SELECT * FROM schedule WHERE date < ? ORDER BY date DESC, time DESC");
        $stmt2->bind_param("s", $today);
        $stmt2->execute();
        $past = $stmt2->get_result();
        while($task = $past->fetch_assoc()):
            $status_class = $task['status'] == 'Completed' ? 'text-success' : 'text-danger';
        ?>
            <tr>
                <td><?= htmlspecialchars($task['date']) ?></td>
                <td><?= htmlspecialchars($task['title']) ?></td>
                <td><?= htmlspecialchars($task['type']) ?></td>
                <td><?= htmlspecialchars($task['time']) ?></td>
                <td class="<?= $status_class ?>"><?= htmlspecialchars($task['status']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Add Schedule Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="save_schedule.php" class="modal-content"><?= csrfInput() ?>
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Add Task or Meeting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="date" id="event-date">
                <div class="mb-3">
                    <label>Type:</label>
                    <select name="type" class="form-select" required>
                        <option value="todo">To-Do</option>
                        <option value="meeting">Meeting</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Time:</label>
                    <input type="time" name="time" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Title:</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description:</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button class="btn btn-success" type="submit">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var scheduleModal = new bootstrap.Modal(document.getElementById('scheduleModal'));

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: 'fetch_events.php', // fetch events from DB
        dateClick: function(info) {
            document.getElementById('event-date').value = info.dateStr;
            scheduleModal.show();
        },
        eventDidMount: function(info) {
            // Show tooltip with event info
            new bootstrap.Tooltip(info.el, {
                title: 
                    "Title: " + info.event.title + "\n" +
                    "Description: " + info.event.extendedProps.description + "\n" +
                    "Type: " + info.event.extendedProps.type + "\n" +
                    "Time: " + info.event.extendedProps.time + "\n" +
                    "Status: " + info.event.extendedProps.status,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        },
        height: 650
    });

    calendar.render();
});
</script>

<?php include 'comman/footer.php'; ?>
