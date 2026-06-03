<?php

require_once __DIR__ . '/config/db.php';
require_login();

$uid = $_SESSION['user_id'];

$counts = [];
$tables = ['notes', 'meeting_notes', 'schedules', 'reminders'];
foreach ($tables as $t) {
    $r = $conn->query("SELECT COUNT(*) as c FROM $t WHERE user_id = $uid");
    $counts[$t] = $r->fetch_assoc()['c'];
}

$r = $conn->query("SELECT COUNT(*) as c FROM schedules WHERE user_id = $uid AND status != 'completed'");
$counts['pending'] = $r->fetch_assoc()['c'];

$recentNotes = $conn->query(
    "SELECT id, title, content, created_at FROM notes WHERE user_id = $uid ORDER BY created_at DESC LIMIT 5"
);

$upcomingSchedules = $conn->query(
    "SELECT id, task_title, task_date, task_time, priority, status FROM schedules
     WHERE user_id = $uid AND status != 'completed' ORDER BY task_date ASC, task_time ASC LIMIT 5"
);

$upcomingReminders = $conn->query(
    "SELECT id, reminder_text, reminder_time, notification_status FROM reminders
     WHERE user_id = $uid AND notification_status = 'pending'
     ORDER BY reminder_time ASC LIMIT 5"
);

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Welcome Banner -->
<div class="welcome-banner" style="
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: var(--radius-lg);
    padding: 32px 36px;
    color: #fff;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
">
    <div style="position:relative;z-index:1;">
        <h2 style="font-size:1.6rem;font-weight:800;margin-bottom:6px;">
            Welcome back, <?php echo e($_SESSION['full_name']); ?>! 👋
        </h2>
        <p style="opacity:.8;font-size:.95rem;">Here's an overview of your productivity today.</p>
    </div>
    <div style="position:absolute;right:-30px;top:-30px;width:160px;height:160px;background:rgba(255,255,255,.08);border-radius:50%;"></div>
    <div style="position:absolute;right:60px;bottom:-40px;width:120px;height:120px;background:rgba(255,255,255,.05);border-radius:50%;"></div>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📝</div>
        <div class="stat-info">
            <h3><?php echo $counts['notes']; ?></h3>
            <p>Total Notes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🤝</div>
        <div class="stat-info">
            <h3><?php echo $counts['meeting_notes']; ?></h3>
            <p>Meeting Notes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-info">
            <h3><?php echo $counts['schedules']; ?></h3>
            <p>Schedules</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <h3><?php echo $counts['pending']; ?></h3>
            <p>Pending Tasks</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⏰</div>
        <div class="stat-info">
            <h3><?php echo $counts['reminders']; ?></h3>
            <p>Reminders</p>
        </div>
    </div>
</div>

<!-- Recent Sections -->
<div class="section-grid">
    <!-- Recent Notes -->
    <div class="section-card">
        <div class="section-card-header">
            <h2>📝 Recent Notes</h2>
            <a href="/studyflow/modules/notes.php" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <div class="section-card-body <?php echo $recentNotes->num_rows === 0 ? 'empty' : ''; ?>">
            <?php if ($recentNotes->num_rows === 0): ?>
                <span class="empty-icon">📄</span>
                <p>No notes yet. Create your first note!</p>
            <?php else: ?>
                <div class="item-list">
                    <?php while ($n = $recentNotes->fetch_assoc()): ?>
                    <div class="item-card" style="padding:14px 18px;">
                        <div class="item-card-body">
                            <h3 style="font-size:.93rem;"><?php echo e($n['title']); ?></h3>
                            <p style="font-size:.82rem;"><?php echo e(mb_strimwidth($n['content'], 0, 80, '...')); ?></p>
                            <div class="item-card-meta">
                                <span><?php echo date('M d, Y', strtotime($n['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upcoming Schedules -->
    <div class="section-card">
        <div class="section-card-header">
            <h2>📅 Upcoming Tasks</h2>
            <a href="/studyflow/modules/schedules.php" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <div class="section-card-body <?php echo $upcomingSchedules->num_rows === 0 ? 'empty' : ''; ?>">
            <?php if ($upcomingSchedules->num_rows === 0): ?>
                <span class="empty-icon">✅</span>
                <p>No pending tasks. Well done!</p>
            <?php else: ?>
                <div class="item-list">
                    <?php while ($s = $upcomingSchedules->fetch_assoc()): ?>
                    <div class="item-card" style="padding:14px 18px;">
                        <div class="item-card-body">
                            <h3 style="font-size:.93rem;">
                                <?php echo e($s['task_title']); ?>
                                <span class="badge badge-<?php echo $s['priority']; ?>"><?php echo ucfirst($s['priority']); ?></span>
                            </h3>
                            <div class="item-card-meta">
                                <span>📅 <?php echo date('M d, Y', strtotime($s['task_date'])); ?></span>
                                <?php if ($s['task_time']): ?>
                                <span>🕐 <?php echo date('h:i A', strtotime($s['task_time'])); ?></span>
                                <?php endif; ?>
                                <span class="badge badge-<?php echo $s['status']; ?>"><?php echo ucwords(str_replace('_', ' ', $s['status'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upcoming Reminders -->
    <div class="section-card">
        <div class="section-card-header">
            <h2>⏰ Upcoming Reminders</h2>
            <a href="/studyflow/modules/reminders.php" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <div class="section-card-body <?php echo $upcomingReminders->num_rows === 0 ? 'empty' : ''; ?>">
            <?php if ($upcomingReminders->num_rows === 0): ?>
                <span class="empty-icon">🔔</span>
                <p>No upcoming reminders.</p>
            <?php else: ?>
                <div class="item-list">
                    <?php while ($rem = $upcomingReminders->fetch_assoc()): ?>
                    <div class="item-card" style="padding:14px 18px;">
                        <div class="item-card-body">
                            <h3 style="font-size:.93rem;"><?php echo e($rem['reminder_text']); ?></h3>
                            <div class="item-card-meta">
                                <span>⏰ <?php echo date('M d, Y h:i A', strtotime($rem['reminder_time'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
