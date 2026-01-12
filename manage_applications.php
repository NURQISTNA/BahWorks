<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// Security: Only allow Employers
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'employer') {
    header("Location: auth.php?mode=login");
    exit();
}

$user_id = $_SESSION['user_id'];

// FIXED QUERY: Changed u.user_name to u.name
$sql = "SELECT b.id as booking_id, b.status as app_status, b.created_at, 
               t.title as job_title, u.name as freelancer_name, u.id as freelancer_id
        FROM bookings b
        JOIN tasks t ON b.task_id = t.id
        JOIN users u ON b.freelancer_id = u.id
        WHERE t.created_by = '$user_id'
        ORDER BY b.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header mb-5">
            <h2 class="welcome-text">Review Applications</h2>
            <p class="sub-text">Manage freelancers who applied for your Sabah gigs.</p>
        </header>

        <div class="main-layout">
            <aside class="side-panel">
                <div class="ui-card">
                    <h3 class="ui-card-title">Navigation</h3>
                    <div class="category-list">
                        <a href="employer_dashboard.php" class="cat-item">
                            <span><i data-lucide="layout-dashboard" class="me-2"></i> Dashboard</span>
                        </a>
                        <div class="cat-item active">
                            <span><i data-lucide="clipboard-list" class="me-2"></i> Applications</span>
                            <span class="count-badge"><?php echo mysqli_num_rows($result); ?></span>
                        </div>
                        <a href="post_job.php" class="cat-item">
                            <span><i data-lucide="plus-circle" class="me-2"></i> Post New Gig</span>
                        </a>
                    </div>
                </div>
            </aside>

            <main class="feed-panel">
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <div class="ui-card mb-4 feed-card">
                            <div class="card-content-flex">
                                <div class="job-main-info">
                                    <span class="badge-tag <?php echo $row['app_status']; ?>">
                                        <?php echo ucfirst($row['app_status']); ?>
                                    </span>
                                    <h4 class="job-title-text mt-2 mb-1"><?php echo htmlspecialchars($row['freelancer_name']); ?></h4>
                                    <div class="meta-row mb-2">
                                        <span class="meta-item">Applied for: <strong><?php echo htmlspecialchars($row['job_title']); ?></strong></span>
                                    </div>
                                    <div class="meta-row">
                                        <span class="meta-item"><i data-lucide="calendar"></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                                    </div>
                                </div>

                                <div class="job-action-section text-end">
                                    <?php if($row['app_status'] == 'pending'): ?>
                                        <div class="d-flex flex-column gap-2">
                                            <a href="update_app_status.php?id=<?php echo $row['booking_id']; ?>&status=accepted" class="btn-primary-action text-decoration-none justify-content-center">
                                                <i data-lucide="check-circle"></i> Accept
                                            </a>
                                            <a href="update_app_status.php?id=<?php echo $row['booking_id']; ?>&status=declined" class="btn-outline-action text-decoration-none justify-content-center">
                                                <i data-lucide="x-circle"></i> Decline
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted fw-bold small">Decision Processed</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="ui-card text-center py-5">
                        <i data-lucide="inbox" class="mb-3 text-muted" style="width: 48px; height: 48px;"></i>
                        <p class="text-muted">No applications received yet for your postings.</p>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<style>
    /* SHARED THEME FROM FREELANCER FEED & DASHBOARD */
    :root {
        --primary: #164A41;
        --border: #e2e8f0;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --bg-page: #f8fafc;
    }

    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 50px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 0 30px; }
    .welcome-text { font-size: 24px; font-weight: 800; color: var(--text-main); margin: 0; }
    .sub-text { color: var(--text-muted); font-size: 15px; margin-top: 5px; }

    .main-layout { display: grid; grid-template-columns: 280px 1fr; gap: 30px; align-items: start; }
    @media (max-width: 992px) { .main-layout { grid-template-columns: 1fr; } }

    .ui-card { background: white; padding: 25px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .ui-card-title { font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 20px; }
    
    .card-content-flex { display: flex; justify-content: space-between; align-items: center; }
    .job-title-text { font-size: 19px; font-weight: 800; color: var(--text-main); }
    .meta-row { font-size: 13px; color: var(--text-muted); display: flex; align-items: center; }
    .meta-item i { width: 14px; height: 14px; margin-right: 5px; vertical-align: middle; }

    /* STATUS BADGES */
    .badge-tag { font-size: 11px; font-weight: 800; padding: 5px 14px; border-radius: 30px; text-transform: uppercase; display: inline-block; }
    .badge-tag.pending { background: #fef9c3; color: #854d0e; }
    .badge-tag.accepted { background: #dcfce7; color: #166534; }
    .badge-tag.declined { background: #fee2e2; color: #991b1b; }

    /* BUTTONS */
    .btn-primary-action { background: var(--primary); color: white; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; border: none; }
    .btn-outline-action { background: white; color: var(--text-main); border: 1px solid var(--border); padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; }
    .btn-primary-action:hover { opacity: 0.9; color: white; transform: translateY(-1px); }

    /* SIDEBAR */
    .category-list { display: flex; flex-direction: column; gap: 6px; }
    .cat-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; border-radius: 10px; text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 14px; }
    .cat-item:hover { background: #f1f5f9; color: var(--primary); }
    .cat-item.active { background: var(--primary); color: white; }
    .count-badge { font-size: 11px; background: #f1f5f9; padding: 2px 10px; border-radius: 10px; color: var(--text-muted); }
    .cat-item.active .count-badge { background: rgba(255,255,255,0.2); color: white; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>

<?php include('footer.php'); ?>