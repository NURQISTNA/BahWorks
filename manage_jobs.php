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

// Query to get your posted jobs
$query = mysqli_query($conn, "
    SELECT t.*, c.name as category_name,
    (SELECT COUNT(*) FROM bookings WHERE task_id = t.id) as total_apps
    FROM tasks t
    JOIN categories c ON t.category_id = c.id
    WHERE t.created_by = '$user_id'
    ORDER BY t.created_at DESC
");
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header mb-5">
            <h2 class="welcome-text">Manage My Gigs</h2>
            <p class="sub-text">Monitor your Sabah job postings and manage your hires.</p>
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
                            <span><i data-lucide="briefcase" class="me-2"></i> My Postings</span>
                            <span class="count-badge"><?php echo mysqli_num_rows($query); ?></span>
                        </div>
                        <a href="post_job.php" class="cat-item">
                            <span><i data-lucide="plus-circle" class="me-2"></i> Post New Gig</span>
                        </a>
                    </div>
                </div>
            </aside>

            <main class="feed-panel">
                <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <div class="ui-card mb-4 feed-card">
                            <div class="card-content-flex">
                                
                                <div class="job-main-info">
                                    <span class="badge-tag status-live">Active Posting</span>
                                    <h4 class="job-title-text mt-2 mb-1"><?php echo htmlspecialchars($row['title']); ?></h4>
                                    
                                    <div class="meta-row mb-2">
                                        <span class="meta-item text-primary fw-bold" style="font-size: 15px;">
                                            Rate: RM <?php echo number_format($row['price'], 2); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="meta-row gap-3">
                                        <span class="meta-item"><i data-lucide="tag"></i> <?php echo $row['category_name']; ?></span>
                                        <span class="meta-item"><i data-lucide="calendar"></i> Posted on <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                                    </div>
                                </div>

                                <div class="job-action-section">
                                    <div class="action-box-stack">
                                        <a href="view_freelancer.php?job_id=<?php echo $row['id']; ?>" class="modern-box-btn btn-primary-box">
                                            <span class="box-label">Applicants</span>
                                            <span class="box-badge"><?php echo $row['total_apps']; ?></span>
                                        </a>
                                        <a href="edit_job.php?id=<?php echo $row['id']; ?>" class="modern-box-btn btn-outline-box">
                                            <i data-lucide="edit-3"></i>
                                            <span class="box-label">Edit Gig</span>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="ui-card text-center py-5">
                        <i data-lucide="info" class="text-muted mb-3" style="width: 40px; height: 40px; opacity: 0.3;"></i>
                        <p class="text-muted">You haven't posted any gigs yet.</p>
                        <a href="post_job.php" class="btn-primary-box text-decoration-none mt-3 px-4 py-2 d-inline-flex align-items-center">
                            Post Your First Job
                        </a>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<style>
    :root {
        --primary: #164A41;
        --border: #e2e8f0;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --bg-page: #f8fafc;
    }

    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 50px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 0 30px; }
    .main-layout { display: grid; grid-template-columns: 280px 1fr; gap: 30px; align-items: start; }
    
    .ui-card { background: white; padding: 25px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .ui-card-title { font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 20px; }

    .card-content-flex { display: flex; justify-content: space-between; align-items: center; }
    .job-title-text { font-size: 19px; font-weight: 800; color: var(--text-main); }
    .meta-row { font-size: 13px; color: var(--text-muted); display: flex; align-items: center; }
    .meta-item i { width: 14px; height: 14px; margin-right: 5px; }

    .badge-tag.status-live { background: #dcfce7; color: #166534; font-size: 11px; font-weight: 800; padding: 5px 14px; border-radius: 30px; text-transform: uppercase; display: inline-block; }

    .action-box-stack { display: flex; flex-direction: column; gap: 10px; width: 150px; }
    
    .modern-box-btn { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        padding: 10px 15px; 
        border-radius: 12px; 
        text-decoration: none !important; 
        font-weight: 700; 
        font-size: 13px; 
        transition: 0.2s;
        border: 1px solid transparent;
    }

    .btn-primary-box { background: var(--primary); color: white; }
    .btn-primary-box:hover { opacity: 0.9; transform: translateX(-3px); color: white; }
    .box-badge { background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 6px; font-size: 11px; }

    .btn-outline-box { background: white; color: var(--text-main); border: 1px solid var(--border); }
    .btn-outline-box i { width: 14px; height: 14px; }
    .btn-outline-box:hover { border-color: var(--primary); background: #f8fafc; transform: translateX(-3px); color: var(--primary); }

    .category-list { display: flex; flex-direction: column; gap: 6px; }
    .cat-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; border-radius: 10px; text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 14px; }
    .cat-item:hover { background: #f1f5f9; color: var(--primary); }
    .cat-item.active { background: var(--primary); color: white; }
    .count-badge { font-size: 11px; background: #f1f5f9; padding: 2px 10px; border-radius: 10px; color: var(--text-muted); }
    .cat-item.active .count-badge { background: rgba(255,255,255,0.2); color: white; }
    .welcome-text { font-size: 24px; font-weight: 800; color: var(--text-main); margin: 0; }
    .sub-text { color: var(--text-muted); font-size: 15px; margin-top: 5px; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>

<?php include('footer.php'); ?>