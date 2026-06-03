<?php

require_once __DIR__ . '/../config/db.php';
require_login();

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title        = trim($_POST['meeting_title'] ?? '');
        $participants = trim($_POST['participants'] ?? '');
        $meeting_date = $_POST['meeting_date'] ?? '';
        $discussion   = trim($_POST['discussion'] ?? '');
        $action_items = trim($_POST['action_items'] ?? '');

        if ($title && $meeting_date) {
            $stmt = $conn->prepare('INSERT INTO meeting_notes (user_id, meeting_title, participants, meeting_date, discussion, action_items) VALUES (?,?,?,?,?,?)');
            $stmt->bind_param('isssss', $uid, $title, $participants, $meeting_date, $discussion, $action_items);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Meeting note created!');
        } else {
            set_flash('error', 'Title and date are required.');
        }
    }

    if ($action === 'edit') {
        $id           = (int)($_POST['id'] ?? 0);
        $title        = trim($_POST['meeting_title'] ?? '');
        $participants = trim($_POST['participants'] ?? '');
        $meeting_date = $_POST['meeting_date'] ?? '';
        $discussion   = trim($_POST['discussion'] ?? '');
        $action_items = trim($_POST['action_items'] ?? '');

        if ($id && $title && $meeting_date) {
            $stmt = $conn->prepare('UPDATE meeting_notes SET meeting_title=?, participants=?, meeting_date=?, discussion=?, action_items=? WHERE id=? AND user_id=?');
            $stmt->bind_param('sssssii', $title, $participants, $meeting_date, $discussion, $action_items, $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Meeting note updated!');
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare('DELETE FROM meeting_notes WHERE id=? AND user_id=?');
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Meeting note deleted.');
        }
    }

    header('Location: /studyflow/modules/meetings.php');
    exit;
}

$meetings = $conn->query(
    "SELECT * FROM meeting_notes WHERE user_id = $uid ORDER BY meeting_date DESC"
);

$pageTitle = 'Meeting Notes';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2>🤝 Meeting Notes</h2>
    <div class="flex items-center gap-1">
        <div class="search-bar">
            <input type="text" id="meetingSearch" placeholder="Search meetings...">
        </div>
        <button class="btn btn-primary" onclick="openModal('addMeetingModal')">+ New Meeting</button>
    </div>
</div>

<?php if ($meetings->num_rows === 0): ?>
<div class="section-card">
    <div class="section-card-body empty">
        <span class="empty-icon">🤝</span>
        <p>No meeting notes yet.</p>
        <button class="btn btn-primary mt-2" onclick="openModal('addMeetingModal')">Add Meeting Note</button>
    </div>
</div>
<?php else: ?>
<div class="item-list" id="meetingList">
    <?php while ($m = $meetings->fetch_assoc()): ?>
    <div class="item-card" data-searchable>
        <div class="item-card-body">
            <h3 class="meeting-title"><?php echo e($m['meeting_title']); ?></h3>
            <?php if ($m['participants']): ?>
                <p><strong>Participants:</strong> <?php echo e($m['participants']); ?></p>
            <?php endif; ?>
            <?php if ($m['discussion']): ?>
                <p style="margin-top:6px;"><?php echo e(mb_strimwidth($m['discussion'], 0, 150, '...')); ?></p>
            <?php endif; ?>
            <?php if ($m['action_items']): ?>
                <p style="margin-top:4px;color:var(--accent-orange);font-size:.85rem;">
                    <strong>Action Items:</strong> <?php echo e(mb_strimwidth($m['action_items'], 0, 100, '...')); ?>
                </p>
            <?php endif; ?>
            <div class="item-card-meta">
                <span>📅 <?php echo date('M d, Y', strtotime($m['meeting_date'])); ?></span>
                <span>Created: <?php echo date('M d, Y', strtotime($m['created_at'])); ?></span>
            </div>
        </div>
        <div class="item-card-actions">
            <button class="btn btn-sm btn-secondary" title="Edit"
                onclick='openEditMeeting(<?php echo json_encode($m); ?>)'>✏️</button>
            <form method="POST" class="inline-form" onsubmit="return false;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                <button type="button" class="btn btn-sm btn-danger" title="Delete"
                    onclick="confirmDeleteMeeting(this.closest('form'))">🗑️</button>
            </form>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<!-- Add Meeting Modal -->
<div class="modal-overlay" id="addMeetingModal">
    <div class="modal">
        <div class="modal-header">
            <h3>New Meeting Note</h3>
            <button class="modal-close" onclick="closeModal('addMeetingModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label for="addMTitle">Meeting Title</label>
                    <input type="text" id="addMTitle" name="meeting_title" class="form-control" placeholder="Sprint Review" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="addMDate">Date</label>
                        <input type="date" id="addMDate" name="meeting_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="addMParticipants">Participants</label>
                        <input type="text" id="addMParticipants" name="participants" class="form-control" placeholder="Alice, Bob, Charlie">
                    </div>
                </div>
                <div class="form-group">
                    <label for="addMDiscussion">Discussion</label>
                    <textarea id="addMDiscussion" name="discussion" class="form-control" placeholder="Key discussion points..." rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label for="addMActions">Action Items</label>
                    <textarea id="addMActions" name="action_items" class="form-control" placeholder="Follow-up tasks..." rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addMeetingModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Meeting</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Meeting Modal -->
<div class="modal-overlay" id="editMeetingModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Meeting Note</h3>
            <button class="modal-close" onclick="closeModal('editMeetingModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editMId">
            <div class="modal-body">
                <div class="form-group">
                    <label for="editMTitle">Meeting Title</label>
                    <input type="text" id="editMTitle" name="meeting_title" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editMDate">Date</label>
                        <input type="date" id="editMDate" name="meeting_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="editMParticipants">Participants</label>
                        <input type="text" id="editMParticipants" name="participants" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="editMDiscussion">Discussion</label>
                    <textarea id="editMDiscussion" name="discussion" class="form-control" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label for="editMActions">Action Items</label>
                    <textarea id="editMActions" name="action_items" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editMeetingModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Meeting</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditMeeting(m) {
    document.getElementById('editMId').value = m.id;
    document.getElementById('editMTitle').value = m.meeting_title;
    document.getElementById('editMDate').value = m.meeting_date;
    document.getElementById('editMParticipants').value = m.participants || '';
    document.getElementById('editMDiscussion').value = m.discussion || '';
    document.getElementById('editMActions').value = m.action_items || '';
    openModal('editMeetingModal');
}

function confirmDeleteMeeting(form) {
    showConfirm('Delete Meeting Note', 'Are you sure you want to delete this meeting note?', () => form.submit());
}

initSearch('meetingSearch', '[data-searchable]', '.meeting-title');
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
