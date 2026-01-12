<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// Security: Only allow Freelancers
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'freelancer') {
    header("Location: auth.php?mode=login");
    exit();
}

// SQL Query based on your bahworks_db.sql
$query = "SELECT t.*, c.name as cat_name, u.name as employer_name 
          FROM tasks t 
          JOIN categories c ON t.category_id = c.id 
          JOIN users u ON t.created_by = u.id 
          WHERE t.status = 'active' 
          ORDER BY t.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<div class="feed-bg">
    <div class="feed-container">
        
        <header class="feed-header">
            <div class="header-left">
                <a href="freelancer_dashboard.php" class="btn-back" title="Back to Dashboard">
                    <i data-lucide="arrow-left"></i>
                </a>
                <div>
                    <h1 class="feed-title">Cari Kerja Bah!</h1>
                    <p class="feed-subtitle">Available gigs in Sabah</p>
                </div>
            </div>
            
            <div class="search-box">
                <i data-lucide="search" class="search-icon"></i>
                <input type="text" id="jobSearch" placeholder="Search tasks..." onkeyup="searchFunction()">
            </div>
        </header>

        <div class="job-grid" id="jobGrid">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($job = mysqli_fetch_assoc($result)): ?>
                    <div class="job-card">
                        <div class="card-top">
                            <span class="type-badge">
                                <?php echo htmlspecialchars($job['cat_name']); ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <h3 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h3>
                            <div class="price-box">
                                RM<?php echo number_format($job['price'], 2); ?>
                            </div>
                        </div>
                        
                        <div class="meta-info">
                            <div class="meta-item">
                                <i data-lucide="map-pin"></i> 
                                <span><?php echo htmlspecialchars($job['location']); ?></span>
                            </div>
                        </div>

                        <div class="card-footer">
                            <span class="employer-info">By <strong><?php echo htmlspecialchars($job['employer_name']); ?></strong></span>
                            <a href="view_job.php?id=<?php echo $job['id']; ?>" class="btn-details">Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>No active jobs found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    :root { 
        --primary: #164A41; 
        --bg-color: #f8fafc; 
        --text-main: #1e293b; 
    }

    .feed-bg { background: var(--bg-color); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .feed-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    
    /* Header & Navigation */
    .feed-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px; }
    .header-left { display: flex; align-items: center; gap: 15px; }
    
    .btn-back { 
        display: flex; align-items: center; justify-content: center;
        width: 42px; height: 42px; border-radius: 10px;
        background: white; border: 1px solid #e2e8f0; color: var(--primary);
        text-decoration: none; transition: 0.3s;
    }
    .btn-back:hover { background: var(--primary); color: white; transform: translateX(-3px); }

    .feed-title { font-size: 28px; font-weight: 800; color: var(--text-main); margin: 0; }
    .feed-subtitle { color: #64748b; font-size: 15px; margin: 0; }

    /* Search Box Fixed Icon */
    .search-box { position: relative; width: 320px; }
    .search-box .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; width: 18px; pointer-events: none; }
    .search-box input { width: 100%; padding: 12px 15px 12px 45px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; }

    /* Job Card Layout */
    .job-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; }
    .job-card { background: white; border-radius: 20px; padding: 25px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; transition: 0.3s; }
    .job-card:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(0,0,0,0.06); }

    .card-top { margin-bottom: 15px; }
    .type-badge { background: #E6FFFA; color: #2C7A7B; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }

    .job-title { font-size: 19px; font-weight: 700; color: var(--text-main); margin-bottom: 8px; line-height: 1.3; }

    /* Price styling directly under Title */
    .price-box { font-size: 20px; font-weight: 800; color: var(--primary); margin-bottom: 15px; }

    .meta-info { display: flex; gap: 12px; margin-bottom: 20px; padding-top: 15px; border-top: 1px solid #f1f5f9; }
    .meta-item { display: flex; align-items: center; gap: 6px; font-size: 14px; color: #64748b; }

    .card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 15px; margin-top: auto; }
    .employer-info { font-size: 14px; color: var(--text-main); }
    .btn-details { background: var(--primary); color: white; padding: 8px 20px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14px; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
    function searchFunction() {
        let input = document.getElementById('jobSearch').value.toLowerCase();
        let cards = document.getElementsByClassName('job-card');
        for (let i = 0; i < cards.length; i++) {
            let title = cards[i].querySelector('.job-title').innerText.toLowerCase();
            cards[i].style.display = title.includes(input) ? "" : "none";
        }
    }
</script>