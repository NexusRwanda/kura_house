<?php
/**
 * Media Management Page
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

// Get all media files
$stmt = $pdo->query("SELECT * FROM media ORDER BY uploaded_at DESC");
$mediaFiles = $stmt->fetchAll();

// Handle file upload
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        $error = 'Invalid request. Please try again.';
    } else {
        $uploadResult = uploadFile($_FILES['file'], UPLOAD_DIR);
        if (!$uploadResult['success']) {
            $error = $uploadResult['message'];
        } else {
            // Insert into media table
            $stmt = $pdo->prepare("INSERT INTO media (stored_filename, original_filename, mime_type, size, uploaded_by, uploaded_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $result = $stmt->execute([
                $uploadResult['filename'],
                $_FILES['file']['name'],
                $_FILES['file']['type'],
                $_FILES['file']['size'],
                getCurrentUserId()
            ]);
            
            if ($result) {
                setFlashMessage('success', 'File uploaded successfully!');
                redirect('index.php');
            } else {
                $error = 'Failed to save file information.';
            }
        }
    }
}

$csrfToken = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media - <?php echo SITE_NAME; ?> Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 5px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .sidebar .nav-link i {
            width: 25px;
        }
        .media-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .media-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .media-item:hover {
            transform: translateY(-5px);
        }
        .media-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .media-item .media-info {
            padding: 10px;
            background: white;
        }
        .media-item .media-info h6 {
            font-size: 12px;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .media-item .media-info small {
            color: #666;
        }
        .media-item .media-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: none;
        }
        .media-item:hover .media-actions {
            display: block;
        }
        .media-item .media-actions .btn {
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .media-item .media-actions .btn:hover {
            background: rgba(0,0,0,0.9);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-4">
                    <h4 class="fw-bold mb-4"><?php echo SITE_NAME; ?></h4>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="../index.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a class="nav-link" href="../events/list.php">
                            <i class="fas fa-calendar-alt"></i> Events
                        </a>
                        <a class="nav-link" href="../projects/list.php">
                            <i class="fas fa-project-diagram"></i> Projects
                        </a>
                        <a class="nav-link" href="../team/list.php">
                            <i class="fas fa-users"></i> Team
                        </a>
                        <a class="nav-link" href="../contacts/list.php">
                            <i class="fas fa-envelope"></i> Contacts
                        </a>
                        <a class="nav-link" href="../users/index.php">
                            <i class="fas fa-user-shield"></i> Admin
                        </a>
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-images"></i> Media
                        </a>
                        <a class="nav-link" href="../settings.php">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                        <hr class="my-3" style="border-color: rgba(255,255,255,0.3);">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/index.php" target="_blank">
                            <i class="fas fa-external-link-alt"></i> View Site
                        </a>
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/auth/logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Media Library</h2>
                </div>
                
                <?php displayFlashMessage(); ?>
                
                <!-- Upload Section -->
                <div class="media-container mb-4">
                    <h5 class="mb-3">Upload New File</h5>
                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <div class="row">
                            <div class="col-md-8">
                                <input type="file" class="form-control" name="file" accept="image/*" required>
                                <small class="text-muted">Allowed: JPG, PNG, GIF, WebP (Max 5MB)</small>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-upload me-2"></i>Upload
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Media Grid -->
                <div class="media-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">All Media Files (<?php echo count($mediaFiles); ?>)</h5>
                    </div>
                    
                    <?php if ($mediaFiles): ?>
                        <div class="media-grid">
                            <?php foreach ($mediaFiles as $media): ?>
                                <div class="media-item">
                                    <img src="<?php echo UPLOAD_URL . $media['stored_filename']; ?>" alt="<?php echo htmlspecialchars($media['original_filename']); ?>">
                                    <div class="media-actions">
                                        <a href="<?php echo UPLOAD_URL . $media['stored_filename']; ?>" target="_blank" class="btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="delete.php?id=<?php echo $media['id']; ?>" class="btn btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this file?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                    <div class="media-info">
                                        <h6><?php echo htmlspecialchars($media['original_filename']); ?></h6>
                                        <small><?php echo number_format($media['size'] / 1024, 2); ?> KB</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-images fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No media files uploaded yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
