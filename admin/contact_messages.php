<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Mark message as read & delete
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $conn->query("UPDATE contact_messages SET is_read = 1 WHERE id = " . (int)$_GET['read']);
    header("Location: contact_messages.php");
    exit();
}
if (isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
    $conn->query("DELETE FROM contact_messages WHERE id = " . (int)$_POST['delete_id']);
    header("Location: contact_messages.php");
    exit();
}
if (isset($_GET['mark_all'])) {
    $conn->query("UPDATE contact_messages SET is_read = 1");
    header("Location: contact_messages.php");
    exit();
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$unread_count = $conn->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; display: flex; min-height: 100vh; font-family: 'Outfit', sans-serif; }
        .sidebar { background: #1e293b; color: white; min-height: 100vh; position: sticky; top: 0; }
        .sidebar-link { color: #94a3b8; padding: 10px 16px; text-decoration: none; border-radius: 8px; margin-bottom: 3px; display: flex; align-items: center; transition: all 0.2s; font-size: 0.95rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-section-label { color: #475569; font-size: 0.68rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 0 16px; margin-bottom: 4px; margin-top: 0; }
        .msg-card { background: white; border-radius: 14px; border: 1.5px solid #f1f5f9; padding: 20px 24px; margin-bottom: 16px; transition: all 0.2s; }
        .msg-card.unread { border-left: 4px solid #4f46e5; background: #fafbff; }
        .msg-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.07); transform: translateY(-1px); }
        .msg-avatar { width: 46px; height: 46px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; flex-shrink: 0; }
    </style>
</head>
<body>
<div class="d-flex flex-grow-1 flex-column flex-lg-row">
    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="flex-grow-1 p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                    <i class="bi bi-envelope-open fs-3"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">Contact Messages</h2>
                    <p class="text-muted mb-0"><?= $unread_count ?> unread message<?= $unread_count != 1 ? 's' : '' ?></p>
                </div>
            </div>
            <?php if ($unread_count > 0): ?>
                <a href="?mark_all=1" class="btn btn-outline-primary rounded-pill px-4" onclick="return confirm('Mark all messages as read?')">
                    <i class="bi bi-check2-all me-2"></i>Mark All Read
                </a>
            <?php endif; ?>
        </div>

        <?php if ($messages->num_rows > 0): ?>
            <?php while($msg = $messages->fetch_assoc()): 
                $initials = strtoupper(substr($msg['name'], 0, 1));
                $colors = ['#4f46e5','#10b981','#f59e0b','#ec4899','#3b82f6','#8b5cf6'];
                $color = $colors[crc32($msg['email']) % count($colors)];
            ?>
            <div class="msg-card <?= !$msg['is_read'] ? 'unread' : '' ?>">
                <div class="d-flex align-items-start gap-3">
                    <div class="msg-avatar text-white" style="background: <?= $color ?>;"><?= $initials ?></div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-start mb-1 flex-wrap gap-2">
                            <div>
                                <span class="fw-bold text-dark me-2"><?= htmlspecialchars($msg['name']) ?></span>
                                <?php if (!$msg['is_read']): ?>
                                    <span class="badge bg-primary rounded-pill" style="font-size:0.65rem;">NEW</span>
                                <?php endif; ?>
                                <div class="small text-muted">
                                    <i class="bi bi-envelope me-1 text-primary"></i><?= htmlspecialchars($msg['email']) ?>
                                    &nbsp;·&nbsp;
                                    <i class="bi bi-clock me-1"></i><?= date('M d, Y h:i A', strtotime($msg['created_at'])) ?>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <?php if (!$msg['is_read']): ?>
                                    <a href="?read=<?= $msg['id'] ?>" class="btn btn-sm btn-outline-success rounded-pill px-3" title="Mark as Read">
                                        <i class="bi bi-check2"></i> Read
                                    </a>
                                <?php endif; ?>
                                <a href="mailto:<?= htmlspecialchars($msg['email']) ?>?subject=Re: <?= urlencode($msg['subject']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3" title="Reply via Email">
                                    <i class="bi bi-reply"></i> Reply
                                </a>
                                <form action="" method="POST" class="d-inline">
                                    <input type="hidden" name="delete_id" value="<?= $msg['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" onclick="return confirm('Delete this message?')" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-2 mt-2"><?= htmlspecialchars($msg['subject'] ?? 'No Subject') ?></h6>
                        <p class="text-muted mb-0" style="line-height:1.6;"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted opacity-25" style="font-size:5rem;"></i>
                <h3 class="text-muted mt-3">No Messages Yet</h3>
                <p class="text-muted">Messages from the Contact page will appear here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
