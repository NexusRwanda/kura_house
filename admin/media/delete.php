<?php
/**
 * Delete Media File
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);

// Get media file
$stmt = $pdo->prepare("SELECT * FROM media WHERE id = ?");
$stmt->execute([$id]);
$media = $stmt->fetch();

if (!$media) {
    setFlashMessage('error', 'Media file not found.');
    redirect('index.php');
}

// Delete physical file
if ($media['stored_filename']) {
    deleteFile(UPLOAD_DIR . $media['stored_filename']);
}

// Delete from database
$stmt = $pdo->prepare("DELETE FROM media WHERE id = ?");
$result = $stmt->execute([$id]);

if ($result) {
    setFlashMessage('success', 'Media file deleted successfully!');
} else {
    setFlashMessage('error', 'Failed to delete media file.');
}

redirect('index.php');
