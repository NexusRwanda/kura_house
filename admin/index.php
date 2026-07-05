<?php
/**
 * Admin Dashboard - Main Page
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

// Get dashboard statistics
$stats = [];

// Total Events
$stmt = $pdo->query("SELECT COUNT(*) as count FROM events");
$stats['total_events'] = $stmt->fetch()['count'];

// Published Events
$stmt = $pdo->query("SELECT COUNT(*) as count FROM events WHERE status = 'published'");
$stats['published_events'] = $stmt->fetch()['count'];

// Draft Events
$stmt = $pdo->query("SELECT COUNT(*) as count FROM events WHERE status = 'draft'");
$stats['draft_events'] = $stmt->fetch()['count'];

// Total Projects
$stmt = $pdo->query("SELECT COUNT(*) as count FROM projects");
$stats['total_projects'] = $stmt->fetch()['count'];

// Published Projects
$stmt = $pdo->query("SELECT COUNT(*) as count FROM projects WHERE status = 'published'");
$stats['published_projects'] = $stmt->fetch()['count'];

// Team Members
$stmt = $pdo->query("SELECT COUNT(*) as count FROM team_members");
$stats['team_members'] = $stmt->fetch()['count'];

// Unread Messages
$stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts WHERE is_read = 0");
$stats['unread_messages'] = $stmt->fetch()['count'];

// Total Messages
$stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts");
$stats['total_messages'] = $stmt->fetch()['count'];

// Recent contacts
$stmt = $pdo->query("SELECT * FROM contacts ORDER BY submitted_at DESC LIMIT 5");
$recent_contacts = $stmt->fetchAll();

// Recent events
$stmt = $pdo->query("SELECT * FROM events ORDER BY created_at DESC LIMIT 5");
$recent_events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?> Admin</title>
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
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .table-responsive {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a class="nav-link" href="events/list.php">
                            <i class="fas fa-calendar-alt"></i> Events
                        </a>
                        <a class="nav-link" href="projects/list.php">
                            <i class="fas fa-project-diagram"></i> Projects
                        </a>
                        <a class="nav-link" href="team/list.php">
                            <i class="fas fa-users"></i> Team
                        </a>
                        <a class="nav-link" href="contacts/list.php">
                            <i class="fas fa-envelope"></i> Contacts
                            <?php if ($stats['unread_messages'] > 0): ?>
                                <span class="badge bg-danger ms-auto"><?php echo $stats['unread_messages']; ?></span>
                            <?php endif; ?>
                        </a>
                        <a class="nav-link" href="users/index.php">
                            <i class="fas fa-user-shield"></i> Admin
                        </a>
                        <a class="nav-link" href="media/index.php">
                            <i class="fas fa-images"></i> Media
                        </a>
                        <a class="nav-link" href="settings.php">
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
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Dashboard</h2>
                    <div class="d-flex align-items-center">
                        <span class="me-3">
                            <i class="fas fa-user-circle me-2"></i>
                            <?php echo htmlspecialchars(getCurrentUserName()); ?>
                        </span>
                        <a href="<?php echo SITE_URL; ?>/auth/logout.php" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
                
                <?php displayFlashMessage(); ?>
                
                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-primary text-white me-3">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Events</h6>
                                    <h3 class="fw-bold mb-0"><?php echo $stats['total_events']; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-success text-white me-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Published Events</h6>
                                    <h3 class="fw-bold mb-0"><?php echo $stats['published_events']; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-warning text-white me-3">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Draft Events</h6>
                                    <h3 class="fw-bold mb-0"><?php echo $stats['draft_events']; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-info text-white me-3">
                                    <i class="fas fa-project-diagram"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Projects</h6>
                                    <h3 class="fw-bold mb-0"><?php echo $stats['total_projects']; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-secondary text-white me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Team Members</h6>
                                    <h3 class="fw-bold mb-0"><?php echo $stats['team_members']; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-danger text-white me-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Messages</h6>
                                    <h3 class="fw-bold mb-0"><?php echo $stats['total_messages']; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Contacts -->
                <div class="table-responsive mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Recent Messages</h5>
                        <a href="contacts/list.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <?php if ($recent_contacts): ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_contacts as $contact): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                        <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                        <td><?php echo htmlspecialchars(truncateText($contact['subject'] ?? 'No subject', 30)); ?></td>
                                        <td><?php echo formatDateTime($contact['submitted_at']); ?></td>
                                        <td>
                                            <?php if ($contact['is_read']): ?>
                                                <span class="badge bg-success">Read</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Unread</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted text-center py-4">No messages yet</p>
                    <?php endif; ?>
                </div>
                
                <!-- Recent Events -->
                <div class="table-responsive">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Recent Events</h5>
                        <a href="events/list.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <?php if ($recent_events): ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_events as $event): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                                        <td><?php echo formatDate($event['event_date']); ?></td>
                                        <td><?php echo htmlspecialchars($event['location'] ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if ($event['status'] === 'published'): ?>
                                                <span class="badge bg-success">Published</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Draft</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo formatDateTime($event['created_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted text-center py-4">No events yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
