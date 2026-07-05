<?php
/**
 * Project Status Toggle (Publish/Unpublish)
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
$action = sanitize($_GET['action'] ?? '');

// Get project
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    setFlashMessage('error', 'Project not found.');
    redirect('list.php');
}

$newStatus = '';
$message = '';

if ($action === 'publish') {
    $newStatus = 'published';
    $message = 'Project published successfully!';
} elseif ($action === 'unpublish') {
    $newStatus = 'draft';
    $message = 'Project unpublished successfully!';
} else {
    setFlashMessage('error', 'Invalid action.');
    redirect('list.php');
}

// Update status
$stmt = $pdo->prepare("UPDATE projects SET status = ?, updated_at = NOW() WHERE id = ?");
$result = $stmt->execute([$newStatus, $id]);

if ($result) {
    setFlashMessage('success', $message);
} else {
    setFlashMessage('error', 'Failed to update project status.');
}

redirect('list.php');
