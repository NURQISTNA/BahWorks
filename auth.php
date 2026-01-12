<?php $mode = $_GET['mode'] ?? 'login'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BahWorks | <?php echo ucfirst($mode); ?></title>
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
            <h1 style="font-size:3rem; line-height:1.2;"><?php echo ($mode == 'login' ? 'Welcome Back!' : 'Join the Community'); ?></h1>
            <p style="opacity:0.8; font-size:1.1rem; margin-top:20px;">Connecting Sabah's talent with local opportunities.</p>
        </div>
    </div>

    <div class="auth-right">
        <div style="width:100%; max-width:400px;">
            <a href="index.php" style="text-decoration:none; color:var(--text-gray); font-size:14px; margin-bottom:20px; display:block;"><i data-lucide="arrow-left" style="width:14px;"></i> Back to Home</a>
            <h2 style="font-size:2rem; margin-bottom:10px;"><?php echo ($mode == 'login' ? 'Sign In' : 'Create Account'); ?></h2>
            <p style="margin-bottom:30px; color:var(--text-gray);">
                <?php echo ($mode == 'login' ? "Don't have an account?" : "Already have an account?"); ?>
                <a href="?mode=<?php echo ($mode == 'login' ? 'register' : 'login'); ?>" style="color:var(--primary); font-weight:700; text-decoration:none;">
                    <?php echo ($mode == 'login' ? 'Sign up' : 'Sign in'); ?>
                </a>
            </p>

            <form action="process_auth.php" method="POST">
                <input type="hidden" name="action" value="<?php echo $mode; ?>">

                <?php if($mode == 'register'): ?>
                    <div style="margin-bottom:15px;">
                        <label style="font-weight:700; font-size:13px; margin-bottom:8px; display:block;">Full Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" style="width:100%; height:50px; border:1px solid var(--border); border-radius:12px; padding:0 15px;" required>
                    </div>

                    <label style="font-weight:700; font-size:13px; margin-bottom:8px; display:block;">I want to:</label>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:20px;">
                        <label class="role-card">
                            <input type="radio" name="role" value="freelancer" checked>
                            <i data-lucide="user"></i><br><strong>Find Work</strong>
                        </label>
                        <label class="role-card">
                            <input type="radio" name="role" value="employer">
                            <i data-lucide="building-2"></i><br><strong>Hire Talent</strong>
                        </label>
                    </div>
                <?php endif; ?>

                <div style="margin-bottom:15px;">
                    <label style="font-weight:700; font-size:13px; margin-bottom:8px; display:block;">Email Address</label>
                    <input type="email" name="email" placeholder="name@example.com" style="width:100%; height:50px; border:1px solid var(--border); border-radius:12px; padding:0 15px;" required>
                </div>
                
                <div style="margin-bottom:25px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label style="font-weight:700; font-size:13px; margin-bottom:0;">Password</label>
                        <?php if($mode == 'login'): ?>
                            <a href="forgot_password.php" style="color:var(--primary); font-size:12px; font-weight:700; text-decoration:none;">Forgot password?</a>
                        <?php endif; ?>
                    </div>
                    <input type="password" name="password" placeholder="••••••••" style="width:100%; height:50px; border:1px solid var(--border); border-radius:12px; padding:0 15px;" required>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; height:55px;">Continue</button>
            </form>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>