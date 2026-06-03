<?php

require_once __DIR__ . '/../config/db.php';
require_login();

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        if ($title && $content) {
            $stmt = $conn->prepare('INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)');
            $stmt->bind_param('iss', $uid, $title, $content);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Note created successfully!');
        } else {
            set_flash('error', 'Title and content are required.');
        }
    }

    if ($action === 'edit') {
        $id      = (int)($_POST['id'] ?? 0);
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        if ($id && $title && $content) {
            $stmt = $conn->prepare('UPDATE notes SET title=?, content=? WHERE id=? AND user_id=?');
            $stmt->bind_param('ssii', $title, $content, $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Note updated successfully!');
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $conn->prepare('DELETE FROM notes WHERE id=? AND user_id=?');
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Note deleted.');
        }
    }

    header('Location: /studyflow/modules/notes.php');
    exit;
}

$notes = $conn->query(
    "SELECT * FROM notes WHERE user_id = $uid ORDER BY updated_at DESC"
);

$pageTitle = 'Notes';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2>📝 My Notes</h2>
    <div class="flex items-center gap-1">
        <div class="search-bar">
            <input type="text" id="noteSearch" placeholder="Search notes...">
        </div>
        <button class="btn btn-primary" onclick="openModal('addNoteModal')">+ New Note</button>
    </div>
</div>

<?php if ($notes->num_rows === 0): ?>
<div class="section-card">
    <div class="section-card-body empty">
        <span class="empty-icon">📝</span>
        <p>You haven't created any notes yet.</p>
        <button class="btn btn-primary mt-2" onclick="openModal('addNoteModal')">Create Your First Note</button>
    </div>
</div>
<?php else: ?>
<div class="item-list" id="noteList">
    <?php while ($n = $notes->fetch_assoc()): ?>
    <div class="item-card" data-searchable>
        <div class="item-card-body">
            <h3 class="note-title"><?php echo e($n['title']); ?></h3>
            <p><?php echo e(mb_strimwidth($n['content'], 0, 200, '...')); ?></p>
            <div class="item-card-meta">
                <span>Created: <?php echo date('M d, Y h:i A', strtotime($n['created_at'])); ?></span>
                <span>Updated: <?php echo date('M d, Y h:i A', strtotime($n['updated_at'])); ?></span>
            </div>
        </div>
        <div class="item-card-actions">
            <button class="btn btn-sm btn-secondary" title="Edit"
                onclick='openEditNote(<?php echo json_encode($n); ?>)'>✏️</button>
            <form method="POST" class="inline-form" onsubmit="return false;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $n['id']; ?>">
                <button type="button" class="btn btn-sm btn-danger" title="Delete"
                    onclick="confirmDelete(this.closest('form'))">🗑️</button>
            </form>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<!-- Add Note Modal -->
<div class="modal-overlay" id="addNoteModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Create New Note</h3>
            <button class="modal-close" onclick="closeModal('addNoteModal')">&times;</button>
        </div>
        <form method="POST" id="addNoteForm">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label for="addTitle">Title</label>
                    <input type="text" id="addTitle" name="title" class="form-control"
                           placeholder="Note title" required>
                </div>
                <div class="form-group">
                    <label for="addContent">Content</label>
                    <textarea id="addContent" name="content" class="form-control"
                              placeholder="Write your note here..." required rows="6"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addNoteModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Note</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Note Modal -->
<div class="modal-overlay" id="editNoteModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Note</h3>
            <button class="modal-close" onclick="closeModal('editNoteModal')">&times;</button>
        </div>
        <form method="POST" id="editNoteForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editNoteId">
            <div class="modal-body">
                <div class="form-group">
                    <label for="editTitle">Title</label>
                    <input type="text" id="editTitle" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editContent">Content</label>
                    <textarea id="editContent" name="content" class="form-control" required rows="6"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editNoteModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Note</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditNote(note) {
    document.getElementById('editNoteId').value = note.id;
    document.getElementById('editTitle').value = note.title;
    document.getElementById('editContent').value = note.content;
    openModal('editNoteModal');
}

function confirmDelete(form) {
    showConfirm('Delete Note', 'Are you sure you want to delete this note? This action cannot be undone.', () => {
        form.submit();
    });
}

initSearch('noteSearch', '[data-searchable]', '.note-title');
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
