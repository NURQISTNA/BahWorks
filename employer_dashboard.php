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
$full_name = $_SESSION['user_name'] ?? 'Employer';
$first_name = explode(' ', trim($full_name))[0];

// --- DATABASE QUERIES (Employer Logic) ---
// 1. Total Investment (Total released payments for this employer's tasks)
$spent_q = mysqli_query($conn, "SELECT SUM(p.amount) as total 
                                FROM payments p 
                                JOIN bookings b ON p.booking_id = b.id 
                                JOIN tasks t ON b.task_id = t.id 
                                WHERE t.created_by = '$user_id' AND p.status = 'released'");
$total_spent = mysqli_fetch_assoc($spent_q)['total'] ?? 0;

// 2. Active Gigs (Jobs currently posted and live)
$active_q = mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks WHERE created_by = '$user_id' AND status = 'active'");
$active_gigs = mysqli_fetch_assoc($active_q)['count'] ?? 0;

// 3. Pending Apps (Total applications waiting for review)
$pending_q = mysqli_query($conn, "SELECT COUNT(b.id) as count 
                                  FROM bookings b 
                                  JOIN tasks t ON b.task_id = t.id 
                                  WHERE t.created_by = '$user_id' AND b.status = 'pending'");
$pending_apps = mysqli_fetch_assoc($pending_q)['count'] ?? 0;

// 4. Fetch My Recent Postings
$recent_postings_q = mysqli_query($conn, "
    SELECT t.id, t.title, t.status, t.created_at, c.name as cat_name,
    (SELECT COUNT(*) FROM bookings WHERE task_id = t.id) as app_count
    FROM tasks t 
    LEFT JOIN categories c ON t.category_id = c.id 
    WHERE t.created_by = '$user_id' 
    ORDER BY t.created_at DESC LIMIT 5
");
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header">
            <h2 class="welcome-text">Welcome back, <?php echo $first_name; ?>!</h2>
            <p class="sub-text">Managing your local Sabah gigs and hiring activity.</p>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Total Investment</span>
                    <i data-lucide="wallet" class="icon-muted"></i>
                </div>
                <div class="stat-value">RM <?php echo number_format($total_spent, 2); ?></div>
                <div class="stat-footer">Payments released</div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Active Gigs</span>
                    <i data-lucide="layers" class="icon-muted"></i>
                </div>
                <div class="stat-value"><?php echo $active_gigs; ?></div>
                <div class="stat-footer">Currently live</div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Employer Rating</span>
                    <i data-lucide="award" class="icon-muted"></i>
                </div>
                <div class="stat-value">5.0</div>
                <div class="stat-footer">Average feedback</div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Pending Apps</span>
                    <i data-lucide="users" class="icon-muted"></i>
                </div>
                <div class="stat-value text-success"><?php echo $pending_apps; ?></div>
                <div class="stat-footer">Awaiting review</div>
            </div>
        </div>

        <div class="main-layout">
            
            <div class="ui-card">
                <h3 class="ui-card-title">Quick Actions</h3>
                <div class="button-stack">
                    <a href="post_job.php" class="btn-primary-action">
                        <i data-lucide="plus-circle"></i> Post a New Gig
                    </a>
                    <a href="manage_applications.php" class="btn-outline-action">
                        <i data-lucide="clipboard-list"></i> Review Applications
                    </a>
                    <a href="company_profile.php" class="btn-outline-action">
                        <i data-lucide="building"></i> Company Profile
                    </a>
                </div>
            </div>

            <div class="ui-card">
                <div class="card-header-flex">
                    <h3 class="ui-card-title">My Recent Postings</h3>
                    <a href="manage_jobs.php" class="view-all-link">View All</a>
                </div>

                <div class="job-list">
                    <?php if(mysqli_num_rows($recent_postings_q) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($recent_postings_q)): ?>
                            <div class="job-row">
                                <div class="job-info">
                                    <span class="job-name"><?php echo $row['title']; ?></span>
                                    <span class="job-detail">
                                        <?php echo $row['cat_name']; ?> • 
                                        <strong><?php echo $row['app_count']; ?> applicants</strong>
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="badge badge-<?php echo $row['status']; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                    <a href="view_freelancer.php?job_id=<?php echo $row['id']; ?>" class="text-dark">
                                        <i data-lucide="chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i data-lucide="info" class="mb-2"></i>
                            <p>No gigs posted yet. Click 'Post a New Gig' to start.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* CONSISTENT CSS VARIABLES */
    :root {
        --primary: #164A41;
        --border: #e2e8f0;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --bg-page: #f8fafc;
        --white: #ffffff;
    }

    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    
    .welcome-text { font-size: 26px; font-weight: 800; color: var(--text-main); margin: 0; }
    .sub-text { color: var(--text-muted); font-size: 15px; margin-top: 5px; margin-bottom: 35px; }

    /* STATS GRID */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 40px; }
    .stat-card { background: var(--white); padding: 24px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .stat-inner { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .stat-title { font-size: 14px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-value { font-size: 28px; font-weight: 800; color: var(--text-main); }
    .stat-footer { font-size: 12px; color: #94a3b8; margin-top: 6px; }
    .icon-muted { width: 20px; color: #94a3b8; }

    /* LAYOUT */
    .main-layout { display: grid; grid-template-columns: 1fr 2fr; gap: 24px; }
    @media (max-width: 992px) { .main-layout { grid-template-columns: 1fr; } }

    .ui-card { background: var(--white); padding: 30px; border-radius: 16px; border: 1px solid var(--border); }
    .ui-card-title { font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 25px; }
    .card-header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .view-all-link { color: var(--primary); font-size: 14px; font-weight: 700; text-decoration: none; }

    /* BUTTONS */
    .button-stack { display: flex; flex-direction: column; gap: 12px; }
    .btn-primary-action { background: var(--primary); color: var(--white); padding: 14px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 12px; transition: 0.2s; }
    .btn-primary-action:hover { opacity: 0.9; transform: translateY(-2px); color: var(--white); }
    
    .btn-outline-action { background: var(--white); color: var(--text-main); padding: 14px; border-radius: 10px; border: 1px solid var(--border); text-decoration: none; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 12px; transition: 0.2s; }
    .btn-outline-action:hover { background: #f1f5f9; border-color: var(--primary); }

    /* JOB ROWS */
    .job-row { display: flex; justify-content: space-between; align-items: center; padding: 15px; border: 1px solid #f1f5f9; border-radius: 12px; margin-bottom: 12px; transition: 0.2s; }
    .job-row:hover { border-color: var(--primary); background-color: #fcfdfc; }
    .job-info { display: flex; flex-direction: column; }
    .job-name { font-weight: 700; font-size: 15px; color: var(--text-main); }
    .job-detail { font-size: 13px; color: #94a3b8; margin-top: 2px; }
    
    .badge { padding: 6px 12px; border-radius: 30px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
    .badge-active { background: #dcfce7; color: #166534; }
    .badge-closed { background: #f1f5f9; color: #475569; }

    .empty-state { text-align: center; color: #94a3b8; padding: 40px 0; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

<?php include('footer.php'); ?>