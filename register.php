<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <a href="index.php" class="back-link"><i data-lucide="arrow-left"></i> Back to Home</a>
        <h2>Create Account</h2>
        <p>Already have an account? <a href="login.php">Sign in</a></p>

        <form action="register_process.php" method="POST">
            <label>I want to:</label>
            <div class="role-selection">
                <label class="role-box">
                    <input type="radio" name="role" value="freelancer" checked>
                    <div class="role-content">
                        <i data-lucide="user"></i>
                        <strong>Find Work</strong>
                        <span>I'm a freelancer</span>
                    </div>
                </label>
                <label class="role-box">
                    <input type="radio" name="role" value="employer">
                    <div class="role-content">
                        <i data-lucide="building-2"></i>
                        <strong>Hire Talent</strong>
                        <span>I'm an employer</span>
                    </div>
                </label>
            </div>

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-primary-wide">Create Account</button>
        </form>
    </div>
</div>
<script>lucide.createIcons();</script>
</body>
</html>