<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// Security: Only allow Employers
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'employer') {
    header("Location: auth.php?mode=login");
    exit();
}

$job_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : null;
$user_id = $_SESSION['user_id'];

// Fetch job details and verify ownership
$query = mysqli_query($conn, "SELECT * FROM tasks WHERE id = '$job_id' AND created_by = '$user_id'");
$job = mysqli_fetch_assoc($query);

if(!$job) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Gig not found or access denied.</div></div>";
    exit();
}

// Update Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $update_sql = "UPDATE tasks SET title='$title', price='$price', description='$description' WHERE id='$job_id'";
    
    if(mysqli_query($conn, $update_sql)) {
        echo "<script>window.location.href='manage_jobs.php?msg=updated';</script>";
    }
}
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header mb-5">
            <h2 class="welcome-text">Edit Your Gig</h2>
            <p class="sub-text">Update your gig details to attract the right freelancers.</p>
        </header>

        <div class="main-layout">
            <aside class="side-panel">
                <div class="ui-card side-nav-card">
                    <h3 class="side-title">Navigation</h3>
                    <div class="category-list">
                        <a href="employer_dashboard.php" class="cat-item">
                            <i data-lucide="layout-dashboard"></i> <span>Dashboard</span>
                        </a>
                        <a href="manage_jobs.php" class="cat-item active">
                            <i data-lucide="briefcase"></i> <span>My Postings</span>
                        </a>
                    </div>
                </div>
            </aside>

            <main class="feed-panel">
                <div class="ui-card form-card">
                    <form method="POST">
                        <div class="form-section">
                            <label class="input-label">Gig Title</label>
                            <input type="text" name="title" class="input-field" value="<?php echo htmlspecialchars($job['title']); ?>" required>
                        </div>

                        <div class="form-section">
                            <label class="input-label">Budget / Price (RM)</label>
                            <div class="price-input-wrapper">
                                <span class="currency-prefix">RM</span>
                                <input type="number" step="0.01" name="price" class="input-field price-field" value="<?php echo htmlspecialchars($job['price']); ?>" required>
                            </div>
                        </div>

                        <div class="form-section">
                            <label class="input-label">Description & Requirements</label>
                            <textarea name="description" rows="10" class="input-field textarea-field"><?php echo htmlspecialchars($job['description']); ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-save">
                                <i data-lucide="save"></i> Save Changes
                            </button>
                            <a href="manage_jobs.php" class="btn-cancel">Cancel</a>
                        </div>
                    </form>

                    <div class="danger-zone">
                        <h4 class="danger-title">Danger Zone</h4>
                        <p class="text-muted small">Deleting this gig will remove all applicant records associated with it. This action cannot be undone.</p>
                        <a href="delete_job.php?id=<?php echo $job_id; ?>" class="btn-delete" onclick="return confirm('ARE YOU SURE? This will permanently delete the gig and all applicant data.')">
                            <i data-lucide="trash-2"></i> Delete This Gig
                        </a>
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
        --danger: #dc2626;
    }

    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 60px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    .main-layout { display: grid; grid-template-columns: 260px 1fr; gap: 40px; align-items: start; }
    
    /* Header */
    .welcome-text { font-size: 28px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
    .sub-text { color: var(--text-muted); font-size: 15px; }

    /* Cards */
    .ui-card { background: white; border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
    .side-nav-card { padding: 25px; }
    .form-card { padding: 40px; }

    /* Form Elements */
    .form-section { margin-bottom: 30px; }
    .input-label { display: block; font-weight: 700; font-size: 12px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 12px; letter-spacing: 0.8px; }
    .input-field { width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid var(--border); background: #fcfdfe; font-size: 15px; color: var(--text-main); transition: 0.3s; }
    .input-field:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(22, 74, 65, 0.08); background: white; }
    .textarea-field { resize: vertical; min-height: 180px; line-height: 1.7; }

    /* Price Field Prefix */
    .price-input-wrapper { position: relative; display: flex; align-items: center; }
    .currency-prefix { position: absolute; left: 18px; font-weight: 700; color: var(--text-muted); font-size: 15px; }
    .price-field { padding-left: 50px; }

    /* Action Buttons Area */
    .form-actions { display: flex; align-items: center; gap: 20px; padding-bottom: 40px; margin-bottom: 40px; border-bottom: 1px solid #f1f5f9; }
    
    .btn-save { 
        background: var(--primary); 
        color: white; 
        border: none; 
        padding: 14px 30px; 
        border-radius: 12px; 
        font-weight: 700; 
        font-size: 15px; 
        display: flex; 
        align-items: center; 
        gap: 10px; 
        cursor: pointer; 
        transition: 0.3s;
        width: fit-content;
    }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(22, 74, 65, 0.2); }
    
    .btn-cancel { text-decoration: none !important; color: var(--text-muted); font-weight: 700; font-size: 15px; transition: 0.2s; }
    .btn-cancel:hover { color: var(--text-main); }

    /* Danger Zone */
    .danger-zone { padding-top: 10px; }
    .danger-title { color: #991b1b; font-size: 16px; font-weight: 800; margin-bottom: 5px; }
    .btn-delete { 
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        margin-top: 15px; 
        color: var(--danger); 
        background: #fef2f2; 
        border: 1px solid #fee2e2; 
        padding: 10px 20px; 
        border-radius: 10px; 
        font-weight: 700; 
        font-size: 13px; 
        text-decoration: none !important; 
        transition: 0.2s; 
    }
    .btn-delete:hover { background: var(--danger); color: white; }

    /* Sidebar Items */
    .side-title { font-size: 13px; font-weight: 800; color: var(--text-main); margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px; }
    .cat-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 10px; text-decoration: none !important; color: var(--text-muted); font-weight: 600; font-size: 14px; margin-bottom: 6px; transition: 0.2s; }
    .cat-item i { width: 18px; height: 18px; }
    .cat-item.active { background: var(--primary); color: white; }
    .cat-item:hover:not(.active) { background: #f1f5f9; color: var(--text-main); }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>