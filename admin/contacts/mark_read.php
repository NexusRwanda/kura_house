<?php
/**
 * Mark Contact as Read
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);

// Get contact
$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->execute([$id]);
$contact = $stmt->fetch();

if (!$contact) {
    setFlashMessage('error', 'Message not found.');
    redirect('list.php');
}

// Mark as read
$stmt = $pdo->prepare("UPDATE contacts SET is_read = 1, handled_by = ? WHERE id = ?");
$result = $stmt->execute([getCurrentUserId(), $id]);

if ($result) {
    setFlashMessage('success', 'Message marked as read.');
} else {
    setFlashMessage('error', 'Failed to mark message as read.');
}

redirect('list.php');
