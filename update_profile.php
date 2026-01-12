<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// 1. Determine which profile to show
if (isset($_GET['id'])) {
    $profile_id = mysqli_real_escape_string($conn, $_GET['id']);
} elseif (isset($_SESSION['user_id'])) {
    $profile_id = $_SESSION['user_id'];
} else {
    header("Location: auth.php?mode=login");
    exit();
}

// 2. Fetch live data from database
$query = "SELECT * FROM users WHERE id = '$profile_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Profile not found.");
}

// 3. Logic Gate: Check if the viewer is the owner
$is_owner = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id']);
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header mb-5 d-flex justify-content-between align-items-end">
            <div>
                <h2 class="welcome-text">Freelancer Profile</h2>
                <p class="sub-text mb-0">Reviewing details for your potential hire.</p>
            </div>
            
            <div class="d-flex gap-2">
                <?php if ($is_owner): ?>
                    <a href="update_profile.php" class="btn-back-box text-decoration-none" style="border-color: var(--primary); color: var(--primary);">
                        <i data-lucide="edit-3"></i>
                        <span>Update Profile</span>
                    </a>
                <?php endif; ?>

                <a href="<?php echo ($is_owner) ? 'freelancer_dashboard.php' : 'employer_dashboard.php'; ?>" class="btn-back-box text-decoration-none">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Back to Dashboard</span>
                </a>
            </div>
        </header>

        <div class="ui-card mb-4 profile-main-header">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-4">
                    <div class="profile-avatar-box">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div>
                        <h2 class="profile-name"><?php echo htmlspecialchars($user['name']); ?></h2>
                        <p class="profile-location">
                            <i data-lucide="map-pin"></i> <?php echo htmlspecialchars($user['location'] ?? 'Sabah'); ?>
                        </p>
                    </div>
                </div>
                <span class="gig-status-badge">Available for Work</span>
            </div>
        </div>

        <div class="main-layout">
            <aside class="info-sidebar">
                <div class="ui-card mb-3">
                    <span class="meta-label">DIRECT CONTACT</span>
                    <p class="contact-value"><?php echo htmlspecialchars($user['phone'] ?? '+60 --'); ?></p>
                    
                    <?php if (!empty($user['phone'])): ?>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $user['phone']); ?>" target="_blank" class="btn-whatsapp-gig">
                        <i data-lucide="message-circle"></i> Chat on WhatsApp
                    </a>
                    <?php endif; ?>
                </div>
                
                <div class="ui-card">
                    <span class="meta-label">EMAIL ADDRESS</span>
                    <p class="contact-value" style="font-size: 13px;"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
            </aside>

            <main class="content-panel">
                <div class="ui-card mb-3">
                    <h3 class="ui-card-title">A Bit About Me</h3>
                    <p class="bio-text">
                        <?php echo nl2br(htmlspecialchars($user['bio'] ?? 'This freelancer hasn\'t added a bio yet.')); ?>
                    </p>
                </div>

                <div class="ui-card">
                    <h3 class="ui-card-title">Skills & Expertise</h3>
                    <div class="skills-flex">
                        <span class="skill-pill">General Freelancer</span>
                        <span class="skill-pill">Sabah Based</span>
                    </div>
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
        --whatsapp: #25D366;
    }
    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    .main-layout { display: grid; grid-template-columns: 320px 1fr; gap: 25px; }
    .ui-card { background: white; padding: 25px; border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03); }
    .ui-card-title { font-size: 15px; font-weight: 800; color: var(--text-main); margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
    .welcome-text { font-size: 26px; font-weight: 800; color: var(--text-main); margin: 0; }
    .sub-text { color: var(--text-muted); font-size: 15px; }
    .btn-back-box { display: flex; align-items: center; gap: 10px; background: white; color: var(--text-main); border: 1px solid var(--border); padding: 12px 20px; border-radius: 12px; font-weight: 700; font-size: 13px; transition: 0.2s; }
    .btn-back-box i { width: 16px; height: 16px; color: var(--primary); }
    .btn-back-box:hover { border-color: var(--primary); background: #f8fafc; transform: translateY(-2px); }
    .profile-avatar-box { width: 70px; height: 70px; background: var(--primary); color: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 800; }
    .profile-name { font-size: 24px; font-weight: 800; color: var(--text-main); margin: 0; }
    .profile-location { color: var(--text-muted); font-size: 14px; margin-top: 4px; display: flex; align-items: center; gap: 6px; }
    .profile-location i { width: 14px; height: 14px; color: var(--primary); }
    .gig-status-badge { background: #dcfce7; color: #166534; font-size: 11px; font-weight: 800; padding: 6px 14px; border-radius: 30px; }
    .meta-label { font-size: 9px; font-weight: 800; color: var(--text-muted); letter-spacing: 0.8px; display: block; margin-bottom: 8px; }
    .contact-value { font-size: 15px; font-weight: 700; color: var(--text-main); margin-bottom: 0; }
    .btn-whatsapp-gig { display: flex; align-items: center; justify-content: center; gap: 8px; background: var(--whatsapp); color: white; padding: 12px; border-radius: 12px; text-decoration: none !important; font-weight: 700; font-size: 13px; margin-top: 15px; transition: 0.2s; }
    .bio-text { font-size: 14px; line-height: 1.6; color: #475569; }
    .skill-pill { background: #f1f5f9; color: var(--text-main); padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 700; border: 1px solid var(--border); }
    .skills-flex { display: flex; flex-wrap: wrap; gap: 8px; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>