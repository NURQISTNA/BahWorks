<?php 
session_start();
include('db_connect.php');
include('header.php'); 

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'employer') {
    header("Location: auth.php");
    exit();
}

$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;

// Get Job Details
$job_query = mysqli_query($conn, "SELECT * FROM tasks WHERE id = $job_id AND created_by = '".$_SESSION['user_id']."'");
$job = mysqli_fetch_assoc($job_query);

if(!$job) {
    echo "<div class='container mt-5'>Gig not found or access denied.</div>";
    include('footer.php');
    exit();
}

$applicants_query = mysqli_query($conn, "
    SELECT b.*, u.name, u.location as user_location, u.id as freelancer_id
    FROM bookings b
    JOIN users u ON b.freelancer_id = u.id
    WHERE b.task_id = $job_id
    ORDER BY b.created_at DESC
");
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header mb-5">
            <h2 class="welcome-text">Review Applicants</h2>
            <p class="sub-text">Managing candidates for: <strong><?php echo htmlspecialchars($job['title']); ?></strong></p>
            <div class="mt-3">
                <span class="badge-tag" style="background: #e0f2fe; color: #0369a1; text-transform: none; font-size: 14px;">
                    Gig Rate: RM <?php echo number_format($job['price'], 2); ?>
                </span>
            </div>
        </header>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'hired'): ?>
            <div class="alert alert-success d-flex align-items-center border-0 shadow-sm mb-4" style="border-radius: 12px; background: #dcfce7; color: #166534;">
                <i data-lucide="check-circle" class="me-2"></i>
                <span class="fw-bold">Success! Freelancer has been hired for this rate.</span>
            </div>
        <?php endif; ?>

        <div class="main-layout">
            <aside class="side-panel">
                <div class="ui-card">
                    <h3 class="ui-card-title">Navigation</h3>
                    <div class="category-list">
                        <a href="manage_jobs.php" class="cat-item">
                            <span><i data-lucide="arrow-left" class="me-2"></i> Back to My Gigs</span>
                        </a>
                        <div class="cat-item active">
                            <span><i data-lucide="users" class="me-2"></i> Candidates</span>
                            <span class="count-badge"><?php echo mysqli_num_rows($applicants_query); ?></span>
                        </div>
                        <a href="employer_dashboard.php" class="cat-item">
                            <span><i data-lucide="layout-dashboard" class="me-2"></i> Dashboard</span>
                        </a>
                    </div>
                </div>
            </aside>

            <main class="feed-panel">
                <?php if(mysqli_num_rows($applicants_query) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($applicants_query)): ?>
                        <div class="ui-card mb-4 feed-card">
                            <div class="card-content-flex">
                                
                                <div class="job-main-info">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-placeholder" style="background: var(--primary); color: white; width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 22px;">
                                            <?php echo substr($row['name'], 0, 1); ?>
                                        </div>
                                        <div>
                                            <h4 class="job-title-text mb-1"><?php echo htmlspecialchars($row['name']); ?></h4>
                                            <div class="meta-row">
                                                <span class="meta-item"><i data-lucide="map-pin"></i> <?php echo htmlspecialchars($row['user_location'] ?? 'Sabah'); ?></span>
                                                <span class="ms-3 badge-tag <?php echo ($row['status'] == 'accepted') ? 'status-live' : 'bg-light text-muted'; ?>">
                                                    Status: <?php echo ($row['status'] == 'accepted') ? 'Hired' : ucfirst($row['status']); ?>
                                                </span>
                                            </div>
                                            <div class="mt-2 text-primary fw-bold" style="font-size: 13px;">
                                                Rate: RM <?php echo number_format($job['price'], 2); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="job-action-section">
                                    <div class="action-box-stack">
                                        <a href="view_profile.php?id=<?php echo $row['freelancer_id']; ?>" class="modern-box-btn btn-outline-box">
                                            <i data-lucide="user"></i>
                                            <span class="box-label">View Profile</span>
                                        </a>
                                        
                                        <?php if($row['status'] == 'pending'): ?>
                                            <a href="update_app_status.php?id=<?php echo $row['id']; ?>&status=accepted&job_id=<?php echo $job_id; ?>" class="modern-box-btn btn-primary-box">
                                                <i data-lucide="check-circle"></i>
                                                <span class="box-label">Hire Now</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="ui-card text-center py-5">
                        <i data-lucide="user-minus" class="text-muted opacity-25 mb-3" style="width: 48px; height: 48px;"></i>
                        <p class="text-muted">No one has applied for this gig yet, bah.</p>
                        <a href="manage_jobs.php" class="text-primary fw-bold text-decoration-none">Back to My Postings</a>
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
    .feed-card { transition: 0.2s; }
    .feed-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }

    .card-content-flex { display: flex; justify-content: space-between; align-items: center; }
    .job-title-text { font-size: 19px; font-weight: 800; color: var(--text-main); }
    .meta-row { font-size: 13px; color: var(--text-muted); display: flex; align-items: center; }
    .meta-item i { width: 14px; height: 14px; margin-right: 5px; vertical-align: middle; }

    .badge-tag { font-size: 11px; font-weight: 800; padding: 5px 14px; border-radius: 30px; text-transform: uppercase; display: inline-block; }
    .status-live { background: #dcfce7; color: #166534; }

    .action-box-stack { display: flex; flex-direction: column; gap: 10px; width: 160px; }
    .modern-box-btn { display: flex; justify-content: space-between; align-items: center; padding: 10px 15px; border-radius: 12px; text-decoration: none !important; font-weight: 700; font-size: 13px; transition: 0.2s; border: 1px solid transparent; }
    .btn-primary-box { background: var(--primary); color: white; }
    .btn-outline-box { background: white; color: var(--text-main); border: 1px solid var(--border); }
    .btn-outline-box:hover { border-color: var(--primary); color: var(--primary); }

    .category-list { display: flex; flex-direction: column; gap: 6px; }
    .cat-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; border-radius: 10px; text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 14px; }
    .cat-item.active { background: var(--primary); color: white; }
    .count-badge { font-size: 11px; background: rgba(255,255,255,0.2); padding: 2px 10px; border-radius: 10px; color: white; }
    .welcome-text { font-size: 24px; font-weight: 800; color: var(--text-main); margin: 0; }
    .sub-text { color: var(--text-muted); font-size: 15px; margin-top: 5px; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>

<?php include('footer.php'); ?>