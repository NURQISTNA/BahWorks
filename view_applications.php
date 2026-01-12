<?php 
session_start();
include('db_connect.php');
include('header.php'); 

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'employer') {
    header("Location: auth.php");
    exit();
}

$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
$user_id = $_SESSION['user_id'];

// Verify the employer owns this job
$job_query = mysqli_query($conn, "SELECT title FROM tasks WHERE id = '$job_id' AND created_by = '$user_id'");
$job = mysqli_fetch_assoc($job_query);

if(!$job) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Gig not found or unauthorized.</div></div>";
    exit();
}

// Fetch all freelancers who applied for this specific job
$apps_q = mysqli_query($conn, "
    SELECT b.id as booking_id, b.status, u.name, u.bio, u.location, u.id as freelancer_id
    FROM bookings b 
    JOIN users u ON b.freelancer_id = u.id 
    WHERE b.task_id = '$job_id'
    ORDER BY b.created_at DESC
");
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="mb-5">
            <a href="manage_jobs.php" class="text-decoration-none text-muted small fw-bold d-block mb-2">
                <i data-lucide="arrow-left" style="width:14px;"></i> BACK TO MANAGE GIGS
            </a>
            <h2 class="welcome-text">Applicants for: <?php echo htmlspecialchars($job['title']); ?></h2>
            <p class="sub-text">Review and hire the best talent for this position.</p>
        </header>

        <div class="row g-4">
            <?php if(mysqli_num_rows($apps_q) > 0): ?>
                <?php while($app = mysqli_fetch_assoc($apps_q)): ?>
                    <div class="col-md-6">
                        <div class="ui-card h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($app['name']); ?></h5>
                                    <span class="small text-muted"><i data-lucide="map-pin" style="width:12px;"></i> <?php echo htmlspecialchars($app['location']); ?></span>
                                </div>
                                <span class="badge-tag <?php echo $app['status']; ?>">
                                    <?php echo strtoupper($app['status']); ?>
                                </span>
                            </div>

                            <div class="bio-preview p-3 rounded-3 mb-4 bg-light">
                                <p class="small mb-0 text-secondary">
                                    <?php echo nl2br(htmlspecialchars($app['bio'] ?? 'No bio provided.')); ?>
                                </p>
                            </div>

                            <div class="d-flex gap-2 mt-auto pt-3 border-top">
                                <?php if($app['status'] == 'pending'): ?>
                                    <a href="update_app_status.php?id=<?php echo $app['booking_id']; ?>&status=accepted&job_id=<?php echo $job_id; ?>" 
                                       class="btn-primary-action flex-grow-1 justify-content-center text-decoration-none">
                                        <i data-lucide="check-circle" style="width:16px;"></i> Hire Freelancer
                                    </a>
                                    <a href="update_app_status.php?id=<?php echo $app['booking_id']; ?>&status=declined&job_id=<?php echo $job_id; ?>" 
                                       class="btn-outline-action text-danger text-decoration-none">
                                        Decline
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-light w-100 fw-bold text-muted small" disabled>Decision Processed</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="ui-card border-dashed">
                        <i data-lucide="users" class="text-muted mb-3" style="width:48px; height:48px;"></i>
                        <h5>No applicants yet</h5>
                        <p class="text-muted small">Share your gig to attract Sabah's top freelancers.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    :root { --primary: #164A41; --border: #e2e8f0; --text-main: #0f172a; --text-muted: #64748b; --bg-page: #f8fafc; }
    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }
    .ui-card { background: white; padding: 25px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .welcome-text { font-size: 24px; font-weight: 800; color: var(--text-main); }
    
    .badge-tag { font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; }
    .badge-tag.pending { background: #fef9c3; color: #854d0e; }
    .badge-tag.accepted { background: #dcfce7; color: #166534; }
    .badge-tag.declined { background: #fee2e2; color: #991b1b; }

    .btn-primary-action { background: var(--primary); color: white; border-radius: 10px; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 8px; padding: 10px; transition: 0.2s; }
    .btn-outline-action { background: white; border: 1px solid var(--border); border-radius: 10px; font-weight: 700; font-size: 13px; padding: 10px; color: var(--text-main); transition: 0.2s; }
    .btn-primary-action:hover { opacity: 0.9; transform: translateY(-1px); color: white; }
    .border-dashed { border: 2px dashed #cbd5e1; background: transparent; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>