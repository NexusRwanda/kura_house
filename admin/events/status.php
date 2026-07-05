<?php
/**
 * Event Status Toggle (Publish/Unpublish)
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
$action = sanitize($_GET['action'] ?? '');

// Get event
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    setFlashMessage('error', 'Event not found.');
    redirect('list.php');
}

$newStatus = '';
$message = '';

if ($action === 'publish') {
    $newStatus = 'published';
    $message = 'Event published successfully!';
} elseif ($action === 'unpublish') {
    $newStatus = 'draft';
    $message = 'Event unpublished successfully!';
} else {
    setFlashMessage('error', 'Invalid action.');
    redirect('list.php');
}

// Update status
$stmt = $pdo->prepare("UPDATE events SET status = ?, updated_at = NOW() WHERE id = ?");
$result = $stmt->execute([$newStatus, $id]);

if ($result) {
    setFlashMessage('success', $message);
} else {
    setFlashMessage('error', 'Failed to update event status.');
}

redirect('list.php');
