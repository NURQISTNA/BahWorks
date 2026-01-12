<?php 
session_start();
include('db_connect.php');
include('header.php'); 

if(!isset($_SESSION['user_id'])) { header("Location: auth.php"); exit(); }

$user_id = $_SESSION['user_id'];

// Fetch all applications sent by this freelancer
$query = "
    SELECT b.id as booking_id, b.status, b.created_at, 
           t.title as task_title, t.price, 
           u.name as employer_name
    FROM bookings b
    JOIN tasks t ON b.task_id = t.id
    JOIN users u ON t.created_by = u.id
    WHERE b.freelancer_id = '$user_id'
    ORDER BY b.created_at DESC
";
$result = mysqli_query($conn, $query);
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        <div class="main-layout">
            
            <aside class="sidebar-wrapper">
                <div class="sidebar-card">
                    <h6 class="nav-title">Quick Actions</h6>
                    <div class="cat-list">
                        <a href="freelancer_feed.php" class="cat-item">
                            <i data-lucide="search" style="width:16px;"></i>
                            <span>Browse More Gigs</span>
                        </a>
                    </div>

                    <hr class="my-3" style="opacity: 0.05;">
                    
                    <a href="freelancer_dashboard.php" class="btn-outline-action w-100 justify-content-center">
                        <i data-lucide="arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </aside>

            <main>
                <header class="mb-4">
                    <h2 class="welcome-text">My Applications</h2>
                    <p class="sub-text">You have submitted <?php echo mysqli_num_rows($result); ?> proposals.</p>
                </header>
                
                <div class="application-list">
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <div class="ui-card-slim">
                                <div class="job-info">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="job-name"><?php echo htmlspecialchars($row['task_title']); ?></span>
                                        <span class="price-tag">Rate: RM <?php echo number_format($row['price'], 0); ?></span>
                                    </div>
                                    <span class="job-detail">
                                        Employer: <?php echo htmlspecialchars($row['employer_name']); ?> • 
                                        Sent on <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                    </span>
                                </div>
                                
                                <div class="status-box d-flex align-items-center gap-3">
                                    <?php if($row['status'] == 'accepted'): ?>
                                        <span class="badge-status" style="background: #dcfce7; color: #166534;">
                                            Hired
                                        </span>
                                        <a href="work_hub.php?id=<?php echo $row['booking_id']; ?>" class="btn-start-work">
                                            <i data-lucide="play" style="width: 14px;"></i> Start Work
                                        </a>
                                    <?php else: ?>
                                        <span class="badge-status badge-<?php echo $row['status']; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="ui-card-slim text-center py-5">
                            <i data-lucide="clipboard-x" class="text-muted mb-2" style="width: 32px;"></i>
                            <p class="empty-state m-0">No applications found.</p>
                        </div>
                    <?php endif; ?>
                </div>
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
    
    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 20px 0 60px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    .main-layout { display: grid; grid-template-columns: 260px 1fr; gap: 30px; align-items: start; }
    .sidebar-wrapper { margin-top: 55px; }
    .sidebar-card { background: white; padding: 20px; border-radius: 16px; border: 1px solid var(--border); position: sticky; top: 30px; }
    .nav-title { font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; }
    .cat-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 10px; text-decoration: none; color: var(--text-main); font-weight: 600; font-size: 13px; transition: 0.2s; }
    .cat-item:hover { background: #f1f5f9; color: var(--primary); }
    .welcome-text { font-size: 24px; font-weight: 800; color: var(--text-main); margin: 0; }
    .sub-text { color: var(--text-muted); font-size: 14px; margin-top: 2px; }
    .application-list { display: flex; flex-direction: column; gap: 12px; margin-top: 10px; }
    
    .ui-card-slim { 
        background: white; 
        padding: 16px 20px; 
        border-radius: 12px; 
        border: 1px solid var(--border); 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        transition: 0.2s;
    }

    .job-name { font-weight: 700; font-size: 15px; color: var(--text-main); }
    .price-tag { font-size: 12px; font-weight: 800; color: var(--primary); background: #f0fdf4; padding: 2px 8px; border-radius: 6px; }
    .job-detail { font-size: 12px; color: var(--text-muted); display: block; }
    .badge-status { padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-declined { background: #fee2e2; color: #991b1b; }

    /* START WORK BUTTON STYLING */
    .btn-start-work {
        background: var(--primary);
        color: white;
        text-decoration: none;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }
    .btn-start-work:hover { background: #0f362f; transform: scale(1.05); color: white; }

    .btn-outline-action { background: white; color: var(--text-main); padding: 10px; border-radius: 10px; border: 1px solid var(--border); text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 8px; font-size: 13px; transition: 0.2s; }
    @media (max-width: 992px) { .main-layout { grid-template-columns: 1fr; } .sidebar-wrapper { margin-top: 0; } }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
<?php include('footer.php'); ?>