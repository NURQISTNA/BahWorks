<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BahWorks | Sabah's Gig Marketplace</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<header class="header-nav">
    <div class="container">
        <a href="index.php" class="logo">
            <div class="logo-icon"><i data-lucide="briefcase"></i></div>
            Bah<span>Works</span>
        </a>
        <nav style="display:flex; gap:25px;">
            <a href="#" style="text-decoration:none; color:var(--text-gray); font-weight:600;">Find Talent</a>
            <a href="#" style="text-decoration:none; color:var(--text-gray); font-weight:600;">Browse Jobs</a>
        </nav>
        <div style="display:flex; gap:15px; align-items:center;">
            <a href="auth.php?mode=login" style="text-decoration:none; color:var(--text-dark); font-weight:700;">Log In</a>
            <a href="auth.php?mode=register" class="btn-primary">Sign Up</a>
        </div>
    </div>
</header>

<section style="text-align:center; padding: 100px 20px;">
    <div class="container block">
        <span style="color:var(--primary); background:var(--primary-light); padding:6px 16px; border-radius:30px; font-size:13px; font-weight:700;">Local Gigs & Micro-Internships</span>
        <h1 style="font-size:4rem; font-weight:800; margin:20px 0;">Find Local Talent.<br><span style="color:var(--primary)">Build Your Future.</span></h1>
        <p style="color:var(--text-gray); font-size:1.2rem; max-width:600px; margin:0 auto 40px;">Connecting Sabah youth and students with verified freelance opportunities.</p>
        <div style="display:flex; gap:15px; justify-content:center;">
            <a href="auth.php?mode=register" class="btn-primary" style="padding:16px 32px;">Get Started Free →</a>
            <a href="#" class="btn-outline" style="padding:16px 32px;">Post a Job</a>
        </div>
    </div>
</section>

<section style="background:white; text-align:center;">
    <div class="container block">
        <h2 style="font-size:2.5rem; font-weight:800;">Explore <span>Categories</span></h2>
        <div class="grid-4">
            <?php 
            $cats = [
                ['icon'=>'calendar', 'name'=>'Event & Promotion', 'count'=>'8 job types'],
                ['icon'=>'shopping-bag', 'name'=>'Retail & Sales', 'count'=>'6 job types'],
                ['icon'=>'palette', 'name'=>'Creative & Media', 'count'=>'6 job types'],
                ['icon'=>'monitor', 'name'=>'Digital & Tech', 'count'=>'5 job types']
            ];
            foreach($cats as $c): ?>
            <a href="#" class="card">
                <i data-lucide="<?php echo $c['icon']; ?>" style="color:var(--primary); margin-bottom:15px;"></i>
                <strong style="display:block; font-size:1.1rem;"><?php echo $c['name']; ?></strong>
                <small style="color:var(--text-gray);"><?php echo $c['count']; ?></small>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section style="text-align:center;">
    <div class="container block">
        <h2 style="font-size:2.5rem; font-weight:800;">How it <span>Works</span></h2>
        <div class="grid-4">
            <div style="text-align:center;">
                <div style="background:var(--primary); color:white; width:60px; height:60px; border-radius:15px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">1</div>
                <h3>Create Profile</h3>
                <p style="font-size:14px; color:var(--text-gray);">Sign up as freelancer or employer.</p>
            </div>
            <div style="text-align:center;">
                <div style="background:var(--primary); color:white; width:60px; height:60px; border-radius:15px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">2</div>
                <h3>Find Jobs</h3>
                <p style="font-size:14px; color:var(--text-gray);">Browse micro-internships & gigs.</p>
            </div>
            <div style="text-align:center;">
                <div style="background:var(--primary); color:white; width:60px; height:60px; border-radius:15px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">3</div>
                <h3>Complete Task</h3>
                <p style="font-size:14px; color:var(--text-gray);">Work and get verified certificates.</p>
            </div>
            <div style="text-align:center;">
                <div style="background:var(--primary); color:white; width:60px; height:60px; border-radius:15px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">4</div>
                <h3>Get Paid</h3>
                <p style="font-size:14px; color:var(--text-gray);">Secure payments through the platform.</p>
            </div>
        </div>
    </div>
</section>

<section style="background:white;">
    <div class="container block">
        <h2 style="text-align:center; font-size:2.5rem; font-weight:800;">What People <span>Say</span></h2>
        <div class="grid-3">
            <div class="card">
                <div style="color:var(--accent); margin-bottom:10px;">★★★★★</div>
                <p style="font-style:italic; margin-bottom:20px;">"BahWorks helped us find reliable part-time staff for our cafe in KK."</p>
                <strong>Encik Harun</strong><br><small>Cafe Owner</small>
            </div>
            <div class="card">
                <div style="color:var(--accent); margin-bottom:10px;">★★★★★</div>
                <p style="font-style:italic; margin-bottom:20px;">"As a UMS student, I can finally find gigs that fit my schedule."</p>
                <strong>Siti Aminah</strong><br><small>Freelancer</small>
            </div>
            <div class="card">
                <div style="color:var(--accent); margin-bottom:10px;">★★★★★</div>
                <p style="font-style:italic; margin-bottom:20px;">"The verified certificates are a game changer for my resume."</p>
                <strong>David Chen</strong><br><small>Event Crew</small>
            </div>
        </div>
    </div>
</section>

<section style="background:linear-gradient(135deg, var(--primary), #1a5c51); color:white; text-align:center;">
    <div class="container block">
        <h2 style="font-size:3rem; font-weight:800; margin-bottom:15px;">Ready to Get Started?</h2>
        <p style="margin-bottom:40px; opacity:0.9;">Join thousands of Sabahans building their future.</p>
        <div style="display:flex; gap:20px; justify-content:center;">
            <a href="auth.php?mode=register" class="btn-outline" style="color:white; border-color:rgba(255,255,255,0.3);">I'm a Freelancer →</a>
            <a href="auth.php?mode=register" class="btn-orange">I'm an Employer →</a>
        </div>
    </div>
</section>

<footer style="padding:60px 20px; background:white; border-top:1px solid var(--border);">
    <div class="container">
        <div>
            <a href="#" class="logo">Bah<span>Works</span></a>
            <p style="color:var(--text-gray); font-size:14px; margin-top:10px;">Kota Kinabalu, Sabah.</p>
        </div>
        <div style="display:flex; gap:40px;">
            <a href="#" style="text-decoration:none; color:var(--text-gray);">Privacy</a>
            <a href="#" style="text-decoration:none; color:var(--text-gray);">Terms</a>
            <a href="#" style="text-decoration:none; color:var(--text-gray);">Contact</a>
        </div>
    </div>
</footer>

<script>lucide.createIcons();</script>
</body>
</html>