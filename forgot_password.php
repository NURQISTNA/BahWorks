<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BahWorks | Forgot Password</title>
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
            <h1 style="font-size:3rem; line-height:1.2;">Don't worry, we've got you.</h1>
            <p style="opacity:0.8; font-size:1.1rem; margin-top:20px;">Forgot your password? No problem. We'll send you a link to get back into your account.</p>
        </div>
    </div>

    <div class="auth-right">
        <div style="width:100%; max-width:400px;">
            <a href="auth.php?mode=login" style="text-decoration:none; color:var(--text-gray); font-size:14px; margin-bottom:20px; display:block;">
                <i data-lucide="arrow-left" style="width:14px;"></i> Back to Login
            </a>
            
            <h2 style="font-size:2rem; margin-bottom:10px;">Reset Password</h2>
            <p style="margin-bottom:30px; color:var(--text-gray);">Enter your email address and we'll send you a recovery link.</p>

            <form action="process_reset_request.php" method="POST">
                <div style="margin-bottom:25px;">
                    <label style="font-weight:700; font-size:13px; margin-bottom:8px; display:block;">Email Address</label>
                    <input type="email" name="email" placeholder="name@example.com" style="width:100%; height:50px; border:1px solid var(--border); border-radius:12px; padding:0 15px;" required>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; height:55px;">Send Reset Link</button>
            </form>
            
            <p style="text-align:center; margin-top:30px; font-size:14px; color:var(--text-gray);">
                Suddenly remembered? <a href="auth.php?mode=login" style="color:var(--primary); font-weight:700; text-decoration:none;">Log in</a>
            </p>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>