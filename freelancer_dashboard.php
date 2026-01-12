<?php 
session_start();
include('header.php'); 

// Dummy Data for Prototype
$first_name = "Kaiden";
$total_earnings = "500.00";
$completed_jobs = 1;
$rating = 4.5;
$active_jobs = 2;

// Dummy Recent Jobs (Matches your screenshot layout)
$dummy_recent_jobs = [
    ['title' => 'Salon Receptionist', 'date' => 'Jan 12', 'status' => 'pending'],
    ['title' => 'Photographer for Wedding Reception', 'date' => 'Jan 10', 'status' => 'hired'],
    ['title' => 'Sumazau Dance Troupe', 'date' => 'Jan 10', 'status' => 'pending']
];
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header">
            <h2 class="welcome-text">Welcome back, <?php echo $first_name; ?>!</h2>
            <p class="sub-text">Here's an overview of your freelance activity.</p>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Total Earnings</span>
                    <i data-lucide="dollar-sign" class="icon-muted"></i>
                </div>
                <div class="stat-value">RM <?php echo $total_earnings; ?></div>
                <div class="stat-footer">All time earnings</div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Completed Jobs</span>
                    <i data-lucide="briefcase" class="icon-muted"></i>
                </div>
                <div class="stat-value"><?php echo $completed_jobs; ?></div>
                <div class="stat-footer">Successfully completed</div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Rating</span>
                    <i data-lucide="star" class="icon-muted"></i>
                </div>
                <div class="stat-value"><?php echo $rating; ?></div>
                <div class="stat-footer">Average rating</div>
            </div>

            <div class="stat-card">
                <div class="stat-inner">
                    <span class="stat-title">Active Jobs</span>
                    <i data-lucide="clock" class="icon-muted"></i>
                </div>
                <div class="stat-value"><?php echo $active_jobs; ?></div>
                <div class="stat-footer">Pending & in progress</div>
            </div>
        </div>

        <div class="main-layout">
            <div class="ui-card">
                <h3 class="ui-card-title">Quick Actions</h3>
                <div class="button-stack">
                    <a href="freelancer_feed.php" class="btn-primary-action">
                        <i data-lucide="search"></i> Browse Available Gigs
                    </a>
                    <a href="my_applications.php" class="btn-outline-action">
                        <i data-lucide="clipboard-list"></i> View My Applications
                    </a>
                    <a href="portfolio.php" class="btn-outline-action">
                        <i data-lucide="award"></i>Certificate
                    </a>
                    <a href="profile.php" class="btn-outline-action">
                        <i data-lucide="user"></i> Update Profile
                    </a>
                </div>
            </div>

            <div class="ui-card">
                <div class="card-header-flex">
                    <h3 class="ui-card-title">Recent Jobs</h3>
                    <a href="#" class="view-all-link">View All</a>
                </div>

                <div class="job-list">
                    <?php foreach($dummy_recent_jobs as $job): ?>
                        <div class="job-row">
                            <div class="job-info">
                                <span class="job-name"><?php echo $job['title']; ?></span>
                                <span class="job-detail">• <?php echo $job['date']; ?></span>
                            </div>
                            <span class="badge-status badge-<?php echo $job['status']; ?>">
                                <?php echo ucfirst($job['status']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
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

    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    
    .welcome-text { font-size: 28px; font-weight: 800; color: var(--text-main); margin: 0; }
    .sub-text { color: var(--text-muted); font-size: 15px; margin-top: 5px; margin-bottom: 35px; }

    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
    .stat-card { background: white; padding: 24px; border-radius: 12px; border: 1px solid var(--border); }
    .stat-inner { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .stat-title { font-size: 14px; font-weight: 600; color: var(--text-muted); }
    .stat-value { font-size: 26px; font-weight: 800; color: var(--text-main); }
    .stat-footer { font-size: 12px; color: #94a3b8; }
    .icon-muted { width: 20px; color: #94a3b8; }

    .main-layout { display: grid; grid-template-columns: 350px 1fr; gap: 30px; }

    .ui-card { background: white; padding: 30px; border-radius: 16px; border: 1px solid var(--border); }
    .ui-card-title { font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 25px; }
    .card-header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .view-all-link { color: var(--primary); font-size: 14px; font-weight: 700; text-decoration: none; }

    .button-stack { display: flex; flex-direction: column; gap: 12px; }
    .btn-primary-action { background: var(--primary); color: white; padding: 15px; border-radius: 10px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 12px; }
    .btn-outline-action { background: white; color: var(--text-main); padding: 15px; border-radius: 10px; border: 1px solid var(--border); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 12px; }

    /* Recent Jobs Specific Styles to match Screenshot */
    .job-row { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #f1f5f9; }
    .job-row:last-child { border-bottom: none; }
    .job-info { display: flex; flex-direction: column; }
    .job-name { font-weight: 700; font-size: 16px; color: var(--text-main); }
    .job-detail { font-size: 13px; color: #94a3b8; margin-top: 4px; }
    
    .badge-status { padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; text-transform: capitalize; }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-hired { background: #000; color: #fff; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>