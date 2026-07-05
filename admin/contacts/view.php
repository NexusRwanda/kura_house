<?php
/**
 * View Contact Message Page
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

// Mark as read if not already read
if (!$contact['is_read']) {
    $stmt = $pdo->prepare("UPDATE contacts SET is_read = 1, handled_by = ? WHERE id = ?");
    $stmt->execute([getCurrentUserId(), $id]);
    $contact['is_read'] = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message - <?php echo SITE_NAME; ?> Admin</title>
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
        .detail-row {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
            width: 150px;
        }
        .message-content {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 15px;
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
                        <a class="nav-link active" href="list.php">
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
                    <h2 class="fw-bold">View Message</h2>
                    <a href="list.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
                
                <div class="view-container">
                    <h3 class="mb-4"><?php echo htmlspecialchars($contact['subject'] ?? 'No Subject'); ?></h3>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">From:</div>
                            <div class="col-md-9">
                                <strong><?php echo htmlspecialchars($contact['name']); ?></strong>
                                <?php if ($contact['email']): ?>
                                    <br><a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>"><?php echo htmlspecialchars($contact['email']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Phone:</div>
                            <div class="col-md-9">
                                <?php echo htmlspecialchars($contact['phone'] ?? 'Not provided'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Subject:</div>
                            <div class="col-md-9">
                                <?php echo htmlspecialchars($contact['subject'] ?? 'No subject'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Submitted:</div>
                            <div class="col-md-9">
                                <?php echo formatDateTime($contact['submitted_at']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-row">
                        <div class="row">
                            <div class="col-md-3 detail-label">Status:</div>
                            <div class="col-md-9">
                                <?php if ($contact['is_read']): ?>
                                    <span class="badge bg-success">Read</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Unread</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="message-content">
                        <h5 class="mb-3">Message:</h5>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($contact['message'])); ?></p>
                    </div>
                    
                    <div class="mt-4">
                        <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="btn btn-primary">
                            <i class="fas fa-reply me-2"></i>Reply via Email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
