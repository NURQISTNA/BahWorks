<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// Get the Job ID from the URL
$job_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch Job Details from Database
$query = mysqli_query($conn, "
    SELECT t.*, c.name as cat_name, u.name as employer_name 
    FROM tasks t 
    JOIN categories c ON t.category_id = c.id 
    JOIN users u ON t.created_by = u.id 
    WHERE t.id = '$job_id'
");
$job = mysqli_fetch_assoc($query);

// If job doesn't exist, stop
if (!$job) {
    echo "<div class='container mt-5'><p class='alert alert-danger'>Job not found.</p></div>";
    exit();
}

// Handle Job Application
if (isset($_POST['apply'])) {
    $freelancer_id = $_SESSION['user_id'];
    
    // Check if already applied
    $check = mysqli_query($conn, "SELECT * FROM bookings WHERE task_id = '$job_id' AND freelancer_id = '$freelancer_id'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "You have already applied for this gig!";
    } else {
        $apply = mysqli_query($conn, "INSERT INTO bookings (task_id, freelancer_id, status) VALUES ('$job_id', '$freelancer_id', 'pending')");
        $msg = "Application successful! The employer will review your profile.";
    }
}
?>

<div class="dashboard-bg" style="background: #f8fafc; min-height: 100vh; padding: 50px 0;">
    <div class="container" style="max-width: 900px;">
        
        <header class="mb-4">
            <a href="freelancer_feed.php" class="text-decoration-none text-muted small fw-bold">
                <i data-lucide="arrow-left" style="width:16px;"></i> BACK TO BROWSE
            </a>
        </header>

        <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
            <div class="card-body p-5">
                <span class="badge" style="background: #dcfce7; color: #164A41; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 800; text-transform: uppercase;">
                    <?php echo $job['cat_name']; ?>
                </span>

                <h1 class="fw-bold mt-3 mb-2" style="color: #0f172a;"><?php echo htmlspecialchars($job['title']); ?></h1>
                
                <div class="d-flex align-items-center gap-3 mb-4 text-muted small">
                    <span><i data-lucide="user" style="width:14px;"></i> Posted by: <strong><?php echo htmlspecialchars($job['employer_name']); ?></strong></span>
                    <span><i data-lucide="map-pin" style="width:14px;"></i> Sabah</span>
                </div>

                <hr class="my-4" style="opacity: 0.1;">

                <h5 class="fw-bold mb-3">Job Description</h5>
                <div class="job-desc mb-5" style="line-height: 1.8; color: #334155; white-space: pre-line;">
                    <?php echo htmlspecialchars($job['description']); ?>
                </div>

                <div class="p-4 rounded-4 d-flex justify-content-between align-items-center" style="background: #f1f5f9;">
                    <div>
                        <span class="text-muted small d-block fw-bold">TOTAL BUDGET</span>
                        <h2 class="fw-black mb-0" style="color: #164A41;">RM <?php echo number_format($job['price'], 2); ?></h2>
                    </div>

                    <?php if (isset($msg)): ?>
                        <div class="alert alert-info mb-0"><?php echo $msg; ?></div>
                    <?php else: ?>
                        <form method="POST">
                            <button type="submit" name="apply" class="btn px-5 py-3 fw-bold text-white" style="background: #164A41; border-radius: 12px;">
                                Apply for this Gig
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>