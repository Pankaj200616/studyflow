<?php

require_once __DIR__ . '/../config/db.php';
require_login();

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $text = trim($_POST['reminder_text'] ?? '');
        $time = $_POST['reminder_time'] ?? '';

        if ($text && $time) {
            $stmt = $conn->prepare('INSERT INTO reminders (user_id, reminder_text, reminder_time) VALUES (?,?,?)');
            $stmt->bind_param('iss', $uid, $text, $time);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Reminder added!');
        } else {
            set_flash('error', 'Reminder text and time are required.');
        }
    }

    if ($action === 'dismiss') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare("UPDATE reminders SET notification_status='dismissed' WHERE id=? AND user_id=?");
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Reminder dismissed.');
        }
    }

    if ($action === 'mark_sent') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare("UPDATE reminders SET notification_status='sent' WHERE id=? AND user_id=?");
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Reminder marked as sent.');
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare('DELETE FROM reminders WHERE id=? AND user_id=?');
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Reminder deleted.');
        }
    }

    header('Location: /studyflow/modules/reminders.php');
    exit;
}

$reminders = $conn->query(
    "SELECT * FROM reminders WHERE user_id = $uid ORDER BY reminder_time ASC"
);

$pageTitle = 'Reminders';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2>⏰ My Reminders</h2>
    <div class="flex items-center gap-1">
        <div class="search-bar">
            <input type="text" id="reminderSearch" placeholder="Search reminders...">
        </div>
        <button class="btn btn-primary" onclick="openModal('addReminderModal')">+ New Reminder</button>
    </div>
</div>

<!-- Filter Tabs -->
<div class="filter-tabs" id="reminderFilters">
    <button class="filter-tab active" data-filter="all">All</button>
    <button class="filter-tab" data-filter="pending">Pending</button>
    <button class="filter-tab" data-filter="sent">Sent</button>
    <button class="filter-tab" data-filter="dismissed">Dismissed</button>
</div>

<?php if ($reminders->num_rows === 0): ?>
<div class="section-card">
    <div class="section-card-body empty">
        <span class="empty-icon">🔔</span>
        <p>No reminders set.</p>
        <button class="btn btn-primary mt-2" onclick="openModal('addReminderModal')">Add Reminder</button>
    </div>
</div>
<?php else: ?>
<div class="item-list" id="reminderList">
    <?php while ($r = $reminders->fetch_assoc()):
        $isPast = strtotime($r['reminder_time']) < time();
    ?>
    <div class="item-card" data-searchable data-status="<?php echo $r['notification_status']; ?>"
         style="<?php echo $r['notification_status'] === 'dismissed' ? 'opacity:.55;' : ''; ?>">
        <div class="item-card-body">
            <h3 class="reminder-title">
                <?php echo e($r['reminder_text']); ?>
                <span class="badge badge-<?php echo $r['notification_status']; ?>">
                    <?php echo ucfirst($r['notification_status']); ?>
                </span>
                <?php if ($isPast && $r['notification_status'] === 'pending'): ?>
                    <span class="badge badge-high">Overdue</span>
                <?php endif; ?>
            </h3>
            <div class="item-card-meta">
                <span>⏰ <?php echo date('M d, Y h:i A', strtotime($r['reminder_time'])); ?></span>
            </div>
        </div>
        <div class="item-card-actions">
            <?php if ($r['notification_status'] === 'pending'): ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="mark_sent">
                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                <button type="submit" class="btn btn-sm btn-secondary" title="Mark as Sent">✅</button>
            </form>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="dismiss">
                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                <button type="submit" class="btn btn-sm btn-secondary" title="Dismiss">🔕</button>
            </form>
            <?php endif; ?>
            <form method="POST" class="inline-form" onsubmit="return false;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                <button type="button" class="btn btn-sm btn-danger" title="Delete"
                    onclick="confirmDeleteReminder(this.closest('form'))">🗑️</button>
            </form>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<!-- Add Reminder Modal -->
<div class="modal-overlay" id="addReminderModal">
    <div class="modal">
        <div class="modal-header">
            <h3>New Reminder</h3>
            <button class="modal-close" onclick="closeModal('addReminderModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label for="addRText">Reminder</label>
                    <input type="text" id="addRText" name="reminder_text" class="form-control" placeholder="Submit project report" required>
                </div>
                <div class="form-group">
                    <label for="addRTime">Remind At</label>
                    <input type="datetime-local" id="addRTime" name="reminder_time" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addReminderModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Reminder</button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDeleteReminder(form) {
    showConfirm('Delete Reminder', 'Are you sure you want to delete this reminder?', () => form.submit());
}

initSearch('reminderSearch', '[data-searchable]', '.reminder-title');
initFilterTabs('#reminderFilters', '[data-searchable]', 'status');
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
