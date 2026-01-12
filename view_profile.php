<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// Get the ID of the freelancer from the URL
$profile_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($profile_id === 0) {
    echo "<div class='container mt-5'>No profile selected.</div>";
    include('footer.php');
    exit();
}

// Fetch Freelancer Data
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $profile_id");
$user = mysqli_fetch_assoc($user_query);

if (!$user) {
    echo "<div class='container mt-5'>Profile not found.</div>";
    include('footer.php');
    exit();
}

$is_employer = (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'employer');
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="profile-dashboard-bg">
    <div class="profile-container">
        
        <header class="mb-5">
            <h2 class="title-main">Freelancer Profile</h2>
            <p class="subtitle-text">Reviewing details for <strong><?php echo htmlspecialchars($user['name']); ?></strong></p>
        </header>

        <div class="profile-grid">
            
            <aside class="profile-sidebar">
                <div class="nav-card">
                    <h3 class="nav-header-label">NAVIGATION</h3>
                    <div class="nav-menu">
                        <?php if($is_employer): ?>
                            <a href="employer_dashboard.php" class="nav-link">
                                <i data-lucide="layout-grid"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="manage_jobs.php" class="nav-link active">
                                <i data-lucide="briefcase"></i>
                                <span>My Postings</span>
                            </a>
                        <?php endif; ?>
                        <a href="javascript:history.back()" class="nav-link">
                            <i data-lucide="arrow-left"></i>
                            <span>Previous Page</span>
                        </a>
                    </div>
                </div>
            </aside>

            <main class="profile-main-content">
                
                <div class="content-box">
                    <div class="identity-flex">
                        <div class="avatar-box">
                            <?php echo substr($user['name'], 0, 1); ?>
                        </div>
                        <div class="identity-details">
                            <h3 class="user-name"><?php echo htmlspecialchars($user['name']); ?></h3>
                            <p class="user-loc"><i data-lucide="map-pin"></i> <?php echo htmlspecialchars($user['location'] ?? 'Sabah'); ?></p>
                            <span class="status-badge">Available for Work</span>
                        </div>
                    </div>
                </div>

                <div class="content-box">
                    <h4 class="section-label">A BIT ABOUT ME</h4>
                    <p class="bio-text"><?php echo nl2br(htmlspecialchars($user['bio'] ?? 'No bio provided.')); ?></p>
                </div>

                <div class="content-box">
                    <h4 class="section-label">SKILLS & EXPERTISE</h4>
                    <div class="skills-wrap">
                        <span class="skill-tag"><?php echo htmlspecialchars($user['skills'] ?? 'General Labor'); ?></span>
                    </div>
                </div>

                <div class="content-box">
                    <h4 class="section-label">CONTACT INFORMATION</h4>
                    <div class="contact-grid">
                        <div class="contact-item">
                            <label>PHONE / WHATSAPP</label>
                            <p class="contact-value"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                            <?php if(!empty($user['phone'])): ?>
                                <a href="https://wa.me/<?php echo $user['phone']; ?>" class="whatsapp-btn">
                                    <i data-lucide="message-square"></i> Chat on WhatsApp
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="contact-item">
                            <label>EMAIL ADDRESS</label>
                            <p class="contact-value"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-bah: #164A41;
        --nav-text: #64748b;
        --nav-active-bg: #164A41;
        --bg-shade: #f8fafc;
        --border-color: #eef2f6;
    }

    .profile-dashboard-bg { background: var(--bg-shade); min-height: 100vh; padding: 50px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .profile-container { max-width: 1200px; margin: 0 auto; padding: 0 30px; }
    .profile-grid { display: grid; grid-template-columns: 280px 1fr; gap: 30px; align-items: start; }

    .nav-card { background: white; border-radius: 20px; border: 1px solid var(--border-color); padding: 24px 15px; }
    .nav-header-label { font-size: 11px; font-weight: 800; color: #94a3b8; padding-left: 15px; margin-bottom: 20px; text-transform: uppercase; }
    .nav-menu { display: flex; flex-direction: column; gap: 5px; }
    .nav-link { display: flex; align-items: center; gap: 15px; padding: 14px 20px; border-radius: 14px; text-decoration: none !important; color: var(--nav-text); font-weight: 600; font-size: 15px; transition: 0.2s; }
    .nav-link:hover { background: #f1f5f9; color: var(--primary-bah); }
    .nav-link.active { background: var(--nav-active-bg); color: white; }
    .nav-link i { width: 20px; height: 20px; }

    .content-box { background: white; border-radius: 20px; border: 1px solid var(--border-color); padding: 30px; margin-bottom: 25px; }
    .title-main { font-weight: 800; color: #0f172a; font-size: 28px; }
    .subtitle-text { color: #64748b; font-size: 16px; }

    .identity-flex { display: flex; align-items: center; gap: 25px; }
    .avatar-box { background: var(--primary-bah); color: white; width: 75px; height: 75px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: 800; }
    .user-name { font-weight: 800; font-size: 24px; margin: 0; }
    .user-loc { color: #64748b; font-size: 14px; margin: 5px 0; display: flex; align-items: center; gap: 8px; }
    .status-badge { background: #dcfce7; color: #166534; padding: 5px 15px; border-radius: 30px; font-size: 12px; font-weight: 700; }

    .section-label { font-size: 11px; font-weight: 800; color: #94a3b8; margin-bottom: 20px; letter-spacing: 1px; }
    .bio-text { line-height: 1.8; color: #475569; font-size: 15.5px; }
    .skill-tag { background: #f1f5f9; padding: 8px 18px; border-radius: 10px; font-weight: 600; font-size: 13px; color: #475569; border: 1px solid var(--border-color); }

    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
    .contact-value { font-weight: 700; font-size: 17px; color: #0f172a; margin-bottom: 15px; }
    .whatsapp-btn { background: #22c55e; color: white; padding: 12px 20px; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; }
</style>

<script>lucide.createIcons();</script>

<?php include('footer.php'); ?>