<?php

require_once __DIR__ . '/../config/db.php';
require_login();

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title    = trim($_POST['task_title'] ?? '');
        $desc     = trim($_POST['description'] ?? '');
        $date     = $_POST['task_date'] ?? '';
        $time     = $_POST['task_time'] ?? null;
        $priority = $_POST['priority'] ?? 'medium';

        if ($title && $date) {
            $stmt = $conn->prepare('INSERT INTO schedules (user_id, task_title, description, task_date, task_time, priority) VALUES (?,?,?,?,?,?)');
            $stmt->bind_param('isssss', $uid, $title, $desc, $date, $time, $priority);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Task added!');
        } else {
            set_flash('error', 'Title and date are required.');
        }
    }

    if ($action === 'edit') {
        $id       = (int)($_POST['id'] ?? 0);
        $title    = trim($_POST['task_title'] ?? '');
        $desc     = trim($_POST['description'] ?? '');
        $date     = $_POST['task_date'] ?? '';
        $time     = $_POST['task_time'] ?? null;
        $priority = $_POST['priority'] ?? 'medium';
        $status   = $_POST['status'] ?? 'pending';

        if ($id && $title && $date) {
            $stmt = $conn->prepare('UPDATE schedules SET task_title=?, description=?, task_date=?, task_time=?, priority=?, status=? WHERE id=? AND user_id=?');
            $stmt->bind_param('ssssssii', $title, $desc, $date, $time, $priority, $status, $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Task updated!');
        }
    }

    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            // Toggle between pending and completed
            $stmt = $conn->prepare("UPDATE schedules SET status = IF(status='completed','pending','completed') WHERE id=? AND user_id=?");
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Task status toggled.');
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare('DELETE FROM schedules WHERE id=? AND user_id=?');
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Task deleted.');
        }
    }

    header('Location: /studyflow/modules/schedules.php');
    exit;
}

$schedules = $conn->query(
    "SELECT * FROM schedules WHERE user_id = $uid ORDER BY task_date ASC, task_time ASC"
);

$pageTitle = 'Schedules';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2>📅 My Schedules</h2>
    <div class="flex items-center gap-1">
        <div class="search-bar">
            <input type="text" id="scheduleSearch" placeholder="Search tasks...">
        </div>
        <button class="btn btn-primary" onclick="openModal('addScheduleModal')">+ New Task</button>
    </div>
</div>

<!-- Filter Tabs -->
<div class="filter-tabs" id="statusFilters">
    <button class="filter-tab active" data-filter="all">All</button>
    <button class="filter-tab" data-filter="pending">Pending</button>
    <button class="filter-tab" data-filter="in_progress">In Progress</button>
    <button class="filter-tab" data-filter="completed">Completed</button>
    <button class="filter-tab" data-filter="high">🔴 High</button>
    <button class="filter-tab" data-filter="medium">🟡 Medium</button>
    <button class="filter-tab" data-filter="low">🟢 Low</button>
</div>

<?php if ($schedules->num_rows === 0): ?>
<div class="section-card">
    <div class="section-card-body empty">
        <span class="empty-icon">📅</span>
        <p>No tasks scheduled yet.</p>
        <button class="btn btn-primary mt-2" onclick="openModal('addScheduleModal')">Add Your First Task</button>
    </div>
</div>
<?php else: ?>
<div class="item-list" id="scheduleList">
    <?php while ($s = $schedules->fetch_assoc()): ?>
    <div class="item-card" data-searchable data-status="<?php echo $s['status']; ?>" data-priority="<?php echo $s['priority']; ?>"
         style="<?php echo $s['status'] === 'completed' ? 'opacity:.65;' : ''; ?>">
        <div class="item-card-body">
            <h3 class="task-title" style="<?php echo $s['status'] === 'completed' ? 'text-decoration:line-through;' : ''; ?>">
                <?php echo e($s['task_title']); ?>
                <span class="badge badge-<?php echo $s['priority']; ?>"><?php echo ucfirst($s['priority']); ?></span>
                <span class="badge badge-<?php echo $s['status']; ?>"><?php echo ucwords(str_replace('_', ' ', $s['status'])); ?></span>
            </h3>
            <?php if ($s['description']): ?>
                <p><?php echo e(mb_strimwidth($s['description'], 0, 150, '...')); ?></p>
            <?php endif; ?>
            <div class="item-card-meta">
                <span>📅 <?php echo date('M d, Y', strtotime($s['task_date'])); ?></span>
                <?php if ($s['task_time']): ?>
                <span>🕐 <?php echo date('h:i A', strtotime($s['task_time'])); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="item-card-actions">
            <!-- Toggle complete -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                <button type="submit" class="btn btn-sm btn-secondary" title="Toggle Complete">
                    <?php echo $s['status'] === 'completed' ? '↩️' : '✅'; ?>
                </button>
            </form>
            <button class="btn btn-sm btn-secondary" title="Edit"
                onclick='openEditSchedule(<?php echo json_encode($s); ?>)'>✏️</button>
            <form method="POST" class="inline-form" onsubmit="return false;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                <button type="button" class="btn btn-sm btn-danger" title="Delete"
                    onclick="confirmDeleteSchedule(this.closest('form'))">🗑️</button>
            </form>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<!-- Add Schedule Modal -->
<div class="modal-overlay" id="addScheduleModal">
    <div class="modal">
        <div class="modal-header">
            <h3>New Task</h3>
            <button class="modal-close" onclick="closeModal('addScheduleModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label for="addSTitle">Task Title</label>
                    <input type="text" id="addSTitle" name="task_title" class="form-control" placeholder="Complete assignment" required>
                </div>
                <div class="form-group">
                    <label for="addSDesc">Description</label>
                    <textarea id="addSDesc" name="description" class="form-control" placeholder="Task details..." rows="3"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="addSDate">Date</label>
                        <input type="date" id="addSDate" name="task_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="addSTime">Time</label>
                        <input type="time" id="addSTime" name="task_time" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="addSPriority">Priority</label>
                    <select id="addSPriority" name="priority" class="form-control">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addScheduleModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Task</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Schedule Modal -->
<div class="modal-overlay" id="editScheduleModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Task</h3>
            <button class="modal-close" onclick="closeModal('editScheduleModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editSId">
            <div class="modal-body">
                <div class="form-group">
                    <label for="editSTitle">Task Title</label>
                    <input type="text" id="editSTitle" name="task_title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editSDesc">Description</label>
                    <textarea id="editSDesc" name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editSDate">Date</label>
                        <input type="date" id="editSDate" name="task_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="editSTime">Time</label>
                        <input type="time" id="editSTime" name="task_time" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editSPriority">Priority</label>
                        <select id="editSPriority" name="priority" class="form-control">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editSStatus">Status</label>
                        <select id="editSStatus" name="status" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editScheduleModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Task</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditSchedule(s) {
    document.getElementById('editSId').value = s.id;
    document.getElementById('editSTitle').value = s.task_title;
    document.getElementById('editSDesc').value = s.description || '';
    document.getElementById('editSDate').value = s.task_date;
    document.getElementById('editSTime').value = s.task_time || '';
    document.getElementById('editSPriority').value = s.priority;
    document.getElementById('editSStatus').value = s.status;
    openModal('editScheduleModal');
}

function confirmDeleteSchedule(form) {
    showConfirm('Delete Task', 'Are you sure you want to delete this task?', () => form.submit());
}

initSearch('scheduleSearch', '[data-searchable]', '.task-title');

document.querySelectorAll('#statusFilters .filter-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('#statusFilters .filter-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const f = tab.dataset.filter;
        document.querySelectorAll('[data-searchable]').forEach(item => {
            if (f === 'all') {
                item.style.display = '';
            } else if (['high','medium','low'].includes(f)) {
                item.style.display = item.dataset.priority === f ? '' : 'none';
            } else {
                item.style.display = item.dataset.status === f ? '' : 'none';
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
