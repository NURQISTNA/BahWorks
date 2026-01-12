<?php 
// In a real app, you would verify the token here
$token = $_GET['token'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BahWorks | Create New Password</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="auth-page">
    <div class="auth-left">
        <div style="max-width:400px;">
            <a href="index.php" class="logo" style="color:white; margin-bottom:40px;">
                <div class="logo-icon" style="background:rgba(255,255,255,0.2);"><i data-lucide="briefcase"></i></div>
                BahWorks
            </a>
            <h1 style="font-size:3rem; line-height:1.2;">Secure Your Account.</h1>
            <p style="opacity:0.8; font-size:1.1rem; margin-top:20px;">Choose a strong password to keep your profile and earnings safe.</p>
        </div>
    </div>

    <div class="auth-right">
        <div style="width:100%; max-width:400px;">
            <h2 style="font-size:2rem; margin-bottom:10px;">New Password</h2>
            <p style="margin-bottom:30px; color:var(--text-gray);">Please create a new password for your account.</p>

            <form action="process_new_password.php" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <div style="margin-bottom:20px;">
                    <label style="font-weight:700; font-size:13px; margin-bottom:8px; display:block;">New Password</label>
                    <input type="password" name="password" placeholder="••••••••" style="width:100%; height:50px; border:1px solid var(--border); border-radius:12px; padding:0 15px;" required>
                </div>

                <div style="margin-bottom:25px;">
                    <label style="font-weight:700; font-size:13px; margin-bottom:8px; display:block;">Confirm New Password</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" style="width:100%; height:50px; border:1px solid var(--border); border-radius:12px; padding:0 15px;" required>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; height:55px;">Update Password</button>
            </form>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>