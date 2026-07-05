<?php
/**
 * Toggle Admin User Status (Enable/Disable)
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);

// Get user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    setFlashMessage('error', 'User not found.');
    redirect('index.php');
}

// Prevent disabling yourself
if ($user['id'] === getCurrentUserId()) {
    setFlashMessage('error', 'You cannot disable your own account.');
    redirect('index.php');
}

// Toggle status
$newStatus = $user['is_active'] ? 0 : 1;
$message = $newStatus ? 'Admin user enabled successfully!' : 'Admin user disabled successfully!';

$stmt = $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ?");
$result = $stmt->execute([$newStatus, $id]);

if ($result) {
    setFlashMessage('success', $message);
} else {
    setFlashMessage('error', 'Failed to update user status.');
}

redirect('index.php');
