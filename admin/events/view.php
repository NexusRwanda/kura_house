<?php
/**
 * View Event Page
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);

// Get event
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    setFlashMessage('error', 'Event not found.');
    redirect('list.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Event - <?php echo SITE_NAME; ?> Admin</title>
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
        .view-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .event-image {
            max-width: 100%;
            border-radius: 12px;
            max-height: 400px;
            object-fit: cover;
        }
        .detail-row {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
            width: 150px;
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
                        <a class="nav-link active" href="list.php">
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
                        <a class="nav-link" href="../media/index.php">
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
                    <h2 class="fw-bold">View Event</h2>
                    <div>
                        <a href="edit.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="list.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to List
                        </a>
                    </div>
                </div>
                
                <div class="view-container">
                    <?php if ($event['image']): ?>
                        <div class="text-center mb-4">
                            <img src="<?php echo UPLOAD_URL . $event['image']; ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-image">
                        </div>
                    <?php endif; ?>
                    
                    <h3 class="mb-4"><?php echo htmlspecialchars($event['title']); ?></h3>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Status:</div>
                            <div class="col-md-9">
                                <?php if ($event['status'] === 'published'): ?>
                                    <span class="badge bg-success">Published</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Draft</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Slug:</div>
                            <div class="col-md-9">
                                <code><?php echo htmlspecialchars($event['slug']); ?></code>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Date:</div>
                            <div class="col-md-9">
                                <?php echo formatDate($event['event_date']); ?>
                                <?php if ($event['event_time']): ?>
                                    at <?php echo htmlspecialchars($event['event_time']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Location:</div>
                            <div class="col-md-9">
                                <?php echo htmlspecialchars($event['location'] ?? 'Not specified'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Description:</div>
                            <div class="col-md-9">
                                <?php echo nl2br(htmlspecialchars($event['description'] ?? 'No description provided.')); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Created:</div>
                            <div class="col-md-9">
                                <?php echo formatDateTime($event['created_at']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row" style="border-bottom: none;">
                        <div class="row">
                            <div class="col-md-3 detail-label">Last Updated:</div>
                            <div class="col-md-9">
                                <?php echo $event['updated_at'] ? formatDateTime($event['updated_at']) : 'Never'; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
