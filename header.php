<nav style="background: white; border-bottom: 1px solid #e2e8f0; padding: 15px 0;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <a href="index.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: #164A41; font-weight: 800; font-size: 20px;">
            <div style="background: #164A41; color: white; padding: 5px; border-radius: 8px; display: flex;">
                <i data-lucide="briefcase" style="width: 20px; height: 20px;"></i>
            </div>
            BahWorks
        </a>
        
        <div style="display: flex; gap: 25px; align-items: center;">
            <a href="freelancer_feed.php" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px;">Browse Jobs</a>
            <a href="my_jobs.php" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px;">My Gigs</a>
            <div style="width: 35px; height: 35px; background: #164A41; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
            </div>
            <a href="logout.php" style="text-decoration: none; color: #ef4444; font-weight: 700; font-size: 14px;">Logout</a>
        </div>
    </div>
</nav>