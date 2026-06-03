<?php

require_once __DIR__ . '/../config/db.php';
require_login();

$uid = $_SESSION['user_id'];

$stmt = $conn->prepare('SELECT full_name, email, created_at FROM users WHERE id = ?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');

        if (!$full_name || !$email) {
            set_flash('error', 'Name and email are required.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Invalid email address.');
        } else {
            $check = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $check->bind_param('si', $email, $uid);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                set_flash('error', 'This email is already in use.');
            } else {
                $stmt = $conn->prepare('UPDATE users SET full_name=?, email=? WHERE id=?');
                $stmt->bind_param('ssi', $full_name, $email, $uid);
                $stmt->execute();
                $stmt->close();

                $_SESSION['full_name'] = $full_name;
                $_SESSION['email']     = $email;
                set_flash('success', 'Profile updated!');
            }
            $check->close();
        }
        header('Location: /studyflow/modules/profile.php');
        exit;
    }

    if ($action === 'change_password') {
        $current  = $_POST['current_password'] ?? '';
        $newPass  = $_POST['new_password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (!$current || !$newPass || !$confirm) {
            set_flash('error', 'All password fields are required.');
        } elseif (strlen($newPass) < 6) {
            set_flash('error', 'New password must be at least 6 characters.');
        } elseif ($newPass !== $confirm) {
            set_flash('error', 'New passwords do not match.');
        } else {
            $stmt = $conn->prepare('SELECT password FROM users WHERE id = ?');
            $stmt->bind_param('i', $uid);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!password_verify($current, $row['password'])) {
                set_flash('error', 'Current password is incorrect.');
            } else {
                $hash = password_hash($newPass, PASSWORD_BCRYPT);
                $stmt = $conn->prepare('UPDATE users SET password=? WHERE id=?');
                $stmt->bind_param('si', $hash, $uid);
                $stmt->execute();
                $stmt->close();
                set_flash('success', 'Password changed successfully!');
            }
        }
        header('Location: /studyflow/modules/profile.php');
        exit;
    }
}

$pageTitle = 'Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h2>👤 My Profile</h2>
</div>

<div class="section-grid">
    <!-- Profile Info -->
    <div class="section-card">
        <div class="section-card-header">
            <h2>Profile Information</h2>
        </div>
        <div class="section-card-body">
            <form method="POST">
                <input type="hidden" name="action" value="update_profile">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="full_name" class="form-control"
                           value="<?php echo e($user['full_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?php echo e($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Member Since</label>
                    <input type="text" class="form-control" disabled
                           value="<?php echo date('F d, Y', strtotime($user['created_at'])); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
    </div>

    <!-- Change Password -->
    <div class="section-card">
        <div class="section-card-header">
            <h2>Change Password</h2>
        </div>
        <div class="section-card-body">
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                <div class="form-group">
                    <label for="currentPassword">Current Password</label>
                    <input type="password" id="currentPassword" name="current_password" class="form-control"
                           placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label for="newPassword">New Password</label>
                    <input type="password" id="newPassword" name="new_password" class="form-control"
                           placeholder="Min. 6 characters" required>
                </div>
                <div class="form-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password" class="form-control"
                           placeholder="Re-enter new password" required>
                </div>
                <button type="submit" class="btn btn-primary">Change Password</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
