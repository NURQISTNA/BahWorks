<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// 1. Identify Profile
if (isset($_GET['id'])) {
    $profile_id = mysqli_real_escape_string($conn, $_GET['id']);
} elseif (isset($_SESSION['user_id'])) {
    $profile_id = $_SESSION['user_id'];
} else {
    header("Location: auth.php?mode=login");
    exit();
}

// 2. Security Check
$is_owner = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $profile_id);
$edit_mode = (isset($_GET['edit']) && $is_owner);

// 3. Save Logic
if (isset($_POST['save_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $loc = mysqli_real_escape_string($conn, $_POST['location']);
    $stat = mysqli_real_escape_string($conn, $_POST['status']);
    $ph = mysqli_real_escape_string($conn, $_POST['phone']);
    $em = mysqli_real_escape_string($conn, $_POST['email']);
    $bi = mysqli_real_escape_string($conn, $_POST['bio']);
    $sk = mysqli_real_escape_string($conn, $_POST['skills']);

    $update = "UPDATE users SET name='$name', location='$loc', availability='$stat', 
               phone='$ph', email='$em', bio='$bi', skills='$sk' WHERE id='$profile_id'";
    
    if (mysqli_query($conn, $update)) {
        header("Location: freelancer_profile.php?id=$profile_id");
        exit();
    }
}

// 4. Get Data
$res = mysqli_query($conn, "SELECT * FROM users WHERE id = '$profile_id'");
$user = mysqli_fetch_assoc($res);

// Safety defaults to prevent Undefined Key errors
$u_avail = $user['availability'] ?? 'available';
$u_skills = $user['skills'] ?? '';
$u_phone = $user['phone'] ?? '';
$u_bio = $user['bio'] ?? '';
$u_loc = $user['location'] ?? 'Sabah';
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        <header class="dashboard-header mb-5">
            <h2 class="welcome-text">Freelancer Profile</h2>
            <p class="sub-text mb-0"><?php echo ($edit_mode) ? 'Update your professional details' : 'Reviewing freelancer details'; ?></p>
        </header>

        <form method="POST">
            <div class="main-layout">
                <aside class="profile-sidebar">
                    <div class="ui-card sidebar-nav">
                        <span class="meta-label">NAVIGATION</span>
                        <a href="freelancer_dashboard.php" class="nav-item">
                            <i data-lucide="layout-dashboard"></i> Back to Dashboard
                        </a>
                        
                        <?php if ($is_owner): ?>
                            <?php if (!$edit_mode): ?>
                                <a href="freelancer_profile.php?edit=1" class="nav-item edit-link">
                                    <i data-lucide="edit-3"></i> Edit Profile
                                </a>
                            <?php else: ?>
                                <button type="submit" name="save_profile" class="nav-item save-link">
                                    <i data-lucide="save"></i> Save Changes
                                </button>
                                <a href="freelancer_profile.php" class="nav-item text-danger mt-2">Cancel</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </aside>

                <main class="content-panel">
                    <div class="ui-card mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-4 flex-grow-1">
                                <div class="profile-avatar-box"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></div>
                                <div class="flex-grow-1">
                                    <?php if ($edit_mode): ?>
                                        <input type="text" name="name" class="form-control mb-2" value="<?php echo htmlspecialchars($user['name']); ?>" placeholder="Full Name">
                                        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($u_loc); ?>" placeholder="Location">
                                    <?php else: ?>
                                        <h2 class="profile-name"><?php echo htmlspecialchars($user['name']); ?></h2>
                                        <p class="profile-location"><i data-lucide="map-pin"></i> <?php echo htmlspecialchars($u_loc); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div>
                                <?php if ($edit_mode): ?>
                                    <label class="meta-label">WORK STATUS</label>
                                    <select name="status" class="form-select">
                                        <option value="available" <?php if($u_avail == 'available') echo 'selected'; ?>>Available</option>
                                        <option value="not available" <?php if($u_avail == 'not available') echo 'selected'; ?>>Not Available</option>
                                    </select>
                                <?php else: ?>
                                    <span class="gig-status-badge <?php echo ($u_avail == 'available') ? 'status-green' : 'status-red'; ?>">
                                        <?php echo ($u_avail == 'available') ? 'Available for Work' : 'Currently Busy'; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="ui-card mb-4">
                        <h3 class="ui-card-title">A Bit About Me</h3>
                        <?php if ($edit_mode): ?>
                            <textarea name="bio" class="form-control" rows="4"><?php echo htmlspecialchars($u_bio); ?></textarea>
                        <?php else: ?>
                            <p class="bio-text"><?php echo nl2br(htmlspecialchars($u_bio ?: 'No bio added yet.')); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="ui-card mb-4">
                        <h3 class="ui-card-title">Skills & Expertise</h3>
                        <?php if ($edit_mode): ?>
                            <input type="text" name="skills" class="form-control" value="<?php echo htmlspecialchars($u_skills); ?>" placeholder="e.g. Photography, Dancing, Translation">
                            <small class="text-muted">Separate skills with commas</small>
                        <?php else: ?>
                            <div class="skills-flex">
                                <?php 
                                $skills_arr = explode(',', $u_skills);
                                foreach($skills_arr as $s) {
                                    if(trim($s)) echo '<span class="skill-pill">'.htmlspecialchars(trim($s)).'</span>';
                                }
                                if(empty(trim($u_skills))) echo '<p class="text-muted">No skills listed.</p>';
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="ui-card">
                        <h3 class="ui-card-title">Contact Information</h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <span class="meta-label">PHONE / WHATSAPP</span>
                                <?php if ($edit_mode): ?>
                                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($u_phone); ?>">
                                <?php else: ?>
                                    <p class="contact-value"><?php echo htmlspecialchars($u_phone ?: 'No phone provided'); ?></p>
                                    <?php if($u_phone): ?>
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $u_phone); ?>" target="_blank" class="btn-whatsapp-gig">
                                        <i data-lucide="message-circle"></i> Chat on WhatsApp
                                    </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <span class="meta-label">EMAIL ADDRESS</span>
                                <?php if ($edit_mode): ?>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
                                <?php else: ?>
                                    <p class="contact-value"><?php echo htmlspecialchars($user['email']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </form>
    </div>
</div>

<style>
    :root { --primary: #164A41; --border: #e2e8f0; --text-main: #0f172a; --text-muted: #64748b; --bg-page: #f8fafc; --whatsapp: #25D366; }
    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }
    .main-layout { display: grid; grid-template-columns: 260px 1fr; gap: 30px; }
    .ui-card { background: white; padding: 25px; border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03); }
    .sidebar-nav { padding: 10px; position: sticky; top: 20px; }
    .nav-item { display: flex; align-items: center; gap: 10px; padding: 12px; text-decoration: none !important; color: var(--text-main); font-weight: 700; font-size: 14px; border-radius: 12px; transition: 0.2s; border: none; width: 100%; background: none; text-align: left; cursor: pointer;}
    .nav-item:hover { background: #f1f5f9; }
    .edit-link { color: var(--primary); background: #f0fdf4; margin-top: 10px; border: 1px solid #dcfce7; }
    .save-link { background: var(--primary); color: white; margin-top: 10px; }
    .save-link:hover { background: #0d2e29; }
    .profile-avatar-box { width: 65px; height: 65px; background: var(--primary); color: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 26px; font-weight: 800; }
    .profile-name { font-size: 24px; font-weight: 800; margin: 0; }
    .status-green { background: #dcfce7; color: #166534; }
    .status-red { background: #fee2e2; color: #991b1b; }
    .gig-status-badge { font-size: 11px; font-weight: 800; padding: 7px 14px; border-radius: 20px; }
    .meta-label { font-size: 10px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 5px; }
    .btn-whatsapp-gig { display: inline-flex; align-items: center; gap: 8px; background: var(--whatsapp); color: white; padding: 9px 16px; border-radius: 10px; text-decoration: none !important; font-weight: 700; font-size: 13px; margin-top: 10px; }
    .skill-pill { background: #f1f5f9; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; margin: 0 8px 8px 0; display: inline-block; border: 1px solid var(--border); }
    .ui-card-title { font-size: 14px; font-weight: 800; color: var(--text-main); margin-bottom: 18px; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; }
    .bio-text { font-size: 15px; line-height: 1.7; color: #475569; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>