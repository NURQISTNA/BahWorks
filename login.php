<?php include 'header.php'; ?>

<div class="auth-page-bg">
    <div class="main-wrapper auth-centered-flex">
        <div class="auth-form-card">
            <h2 class="auth-header-title">SIGN IN</h2>
            
            <form action="process_auth.php" method="POST">
                <input type="hidden" name="action" value="login">

                <div class="form-group-custom text-start">
                    <label class="label-gold-bold">EMAIL</label>
                    <input type="email" name="email" class="form-control auth-input-field" placeholder="name@example.com" required>
                </div>
                
                <div class="form-group-custom text-start">
                    <label class="label-gold-bold">PASSWORD</label>
                    <input type="password" name="password" class="form-control auth-input-field" placeholder="••••••••" required>
                </div>
                
                <div class="mt-5">
                    <button type="submit" class="btn-gold-fill w-100">LOGIN</button>
                </div>
                
                <p class="auth-footer-text mt-4">
                    New to BahWorks? <a href="register.php" class="link-gold">Join Now</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>