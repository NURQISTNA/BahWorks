<?php
session_start();
include('db_connect.php');
include('header.php');

// Get Job ID and prevent SQL injection
$job_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// FIXED: Changed u.full_name to u.name to match your users table
$sql = "SELECT t.*, c.name as cat_name, u.name as employer 
        FROM tasks t 
        JOIN categories c ON t.category_id = c.id 
        JOIN users u ON t.created_by = u.id 
        WHERE t.id = '$job_id'";

$result = $conn->query($sql);
$job = $result->fetch_assoc();

if (!$job) {
    echo "<div class='dashboard-bg'><div class='container'><div class='alert alert-danger'>Job not found.</div></div></div>";
    exit();
}
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header mb-5">
            <h2 class="welcome-text">Gig Details</h2>
            <p class="sub-text">Reviewing requirements for this opportunity in Sabah.</p>
        </header>

        <div class="mb-4">
            <a href="freelancer_feed.php" class="btn-back-link">
                <i data-lucide="arrow-left"></i> Back to Feed
            </a>
        </div>

        <div class="ui-card detail-card">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <span class="badge-tag"><?php echo htmlspecialchars($job['cat_name']); ?></span>
                    <h1 class="job-display-title mt-3"><?php echo htmlspecialchars($job['title']); ?></h1>
                    
                    <div class="meta-info-row mt-2">
                        <span class="meta-item"><i data-lucide="map-pin"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                        <span class="meta-item ms-3"><i data-lucide="user"></i> Posted by <?php echo htmlspecialchars($job['employer']); ?></span>
                    </div>
                </div>
                <div class="text-end">
                    <h2 class="price-value">RM <?php echo number_format($job['price'], 2); ?></h2>
                    <span class="price-label">TOTAL BUDGET</span>
                </div>
            </div>

            <hr class="divider">

            <div class="content-section">
                <h5 class="section-title">JOB DESCRIPTION & REQUIREMENTS</h5>
                <div class="description-text">
                    <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                </div>
            </div>

            <div class="action-footer mt-5">
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'freelancer'): ?>
                    <a href="apply_job.php?job_id=<?php echo $job['id']; ?>" class="btn-apply-primary">
                        <i data-lucide="send"></i> Apply for this Gig
                    </a>
                <?php else: ?>
                    <div class="alert-login-notice">
                        <i data-lucide="info"></i>
                        <span>Please log in as a Freelancer to apply for this gig.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling to match your manage_jobs.php and post_job.php files */
    :root { 
        --primary: #164A41; 
        --border: #e2e8f0; 
        --text-main: #0f172a; 
        --text-muted: #64748b; 
        --bg-page: #f8fafc; 
    }

    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 900px; margin: 0 auto; padding: 0 20px; }
    
    .welcome-text { font-size: 28px; font-weight: 800; color: var(--text-main); }
    .sub-text { color: var(--text-muted); font-size: 15px; margin-top: 5px; }

    /* The Main Card */
    .ui-card { background: white; padding: 40px; border-radius: 24px; border: 1px solid var(--border); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.02); }
    
    .badge-tag { background: #f1f5f9; color: var(--text-main); font-size: 11px; font-weight: 800; padding: 6px 16px; border-radius: 30px; text-transform: uppercase; }
    .job-display-title { font-size: 32px; font-weight: 800; color: var(--text-main); line-height: 1.2; }
    
    .meta-info-row { display: flex; align-items: center; color: var(--text-muted); font-size: 14px; }
    .meta-item i { width: 16px; height: 16px; vertical-align: middle; margin-right: 6px; color: var(--primary); }

    .price-value { color: var(--primary); font-weight: 800; font-size: 30px; margin-bottom: 0; }
    .price-label { font-size: 10px; font-weight: 800; color: var(--text-muted); letter-spacing: 1px; }

    .divider { margin: 30px 0; opacity: 0.1; }

    .section-title { font-size: 13px; font-weight: 800; color: var(--text-main); margin-bottom: 20px; letter-spacing: 1px; }
    .description-text { font-size: 16px; line-height: 1.8; color: #475569; }

    /* Action Buttons */
    .btn-apply-primary {
        display: flex; align-items: center; justify-content: center; gap: 12px;
        background: var(--primary); color: white; padding: 20px; border-radius: 16px;
        text-decoration: none !important; font-weight: 800; font-size: 16px; transition: 0.3s;
    }
    .btn-apply-primary:hover { background: #0d2e29; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(22, 74, 65, 0.2); color: white; }

    .btn-back-link {
        display: inline-flex; align-items: center; gap: 8px; background: white; 
        padding: 10px 20px; border-radius: 12px; border: 1px solid var(--border);
        text-decoration: none !important; color: var(--text-main); font-weight: 700; font-size: 13px;
    }

    .alert-login-notice {
        background: #f8fafc; border: 1px solid var(--border); padding: 15px;
        border-radius: 12px; display: flex; align-items: center; gap: 10px; color: var(--text-muted); font-weight: 600;
    }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>