<?php 
session_start();
include('db_connect.php');
include('header.php'); 

if(!isset($_SESSION['user_id'])) { header("Location: auth.php"); exit(); }

$user_id = $_SESSION['user_id'];

// Fetch current data
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query);

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    // Using empty string as fallback if columns were just created
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $update = "UPDATE users SET 
                name='$company_name', 
                bio='$bio', 
                location='$location' 
              WHERE id='$user_id'";
              
    if(mysqli_query($conn, $update)) {
        // Update session name so the header refreshes too
        $_SESSION['user_name'] = $company_name;
        echo "<script>alert('Profile Updated Successfully!'); window.location='employer_dashboard.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        <header class="dashboard-header mb-4">
            <h2 class="welcome-text">Company Profile</h2>
            <p class="sub-text">Update your details so freelancers in Sabah can trust your brand.</p>
        </header>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="ui-card shadow-sm">
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label-custom">COMPANY / EMPLOYER NAME</label>
                            <input type="text" name="company_name" class="form-input-custom" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom">OFFICE LOCATION</label>
                            <input type="text" name="location" class="form-input-custom" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>" placeholder="e.g. Inanam, Kota Kinabalu">
                        </div>

                        <div class="mb-5">
                            <label class="form-label-custom">ABOUT YOUR BUSINESS</label>
                            <textarea name="bio" class="form-textarea-custom" rows="5" placeholder="Briefly describe your company..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn-primary-action border-0 w-100 justify-content-center py-3">
                                <i data-lucide="save"></i> Save Changes
                            </button>
                            <a href="employer_dashboard.php" class="btn-outline-action w-50 justify-content-center py-3 text-decoration-none">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root { --primary: #164A41; --border: #e2e8f0; --text-main: #0f172a; --text-muted: #64748b; --bg-page: #f8fafc; }
    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    .ui-card { background: white; padding: 40px; border-radius: 16px; border: 1px solid var(--border); }
    .welcome-text { font-size: 24px; font-weight: 800; color: var(--text-main); }
    .sub-text { color: var(--text-muted); font-size: 15px; }
    
    .form-label-custom { display: block; font-size: 11px; font-weight: 800; color: var(--text-muted); letter-spacing: 1px; margin-bottom: 8px; text-transform: uppercase; }
    .form-input-custom, .form-textarea-custom { width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid var(--border); font-size: 14px; }
    .form-input-custom:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(22, 74, 65, 0.1); }
    
    .btn-primary-action { background: var(--primary); color: white; border-radius: 10px; font-weight: 700; display: flex; align-items: center; gap: 10px; cursor: pointer; border:none; }
    .btn-outline-action { background: white; border: 1px solid var(--border); border-radius: 10px; font-weight: 700; display: flex; align-items: center; gap: 10px; color: var(--text-main); }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>