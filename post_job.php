<?php 
session_start();
include('db_connect.php');
include('header.php'); 

// Security: Only allow Employers
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'employer') {
    header("Location: auth.php?mode=login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $job_type = mysqli_real_escape_string($conn, $_POST['job_type']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    
    // Logic: If it's not a Gig, we set duration to NULL or empty
    $duration = ($job_type === 'Gig') ? mysqli_real_escape_string($conn, $_POST['duration']) : '';

    $sql = "INSERT INTO tasks (title, category_id, job_type, duration, price, description, location, created_by, status) 
            VALUES ('$title', '$category_id', '$job_type', '$duration', '$price', '$description', '$location', '$user_id', 'active')";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>window.location.href='manage_jobs.php?msg=posted';</script>";
        exit();
    }
}

$categories_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>

<div class="dashboard-bg">
    <div class="dashboard-container">
        
        <header class="dashboard-header mb-5">
            <h2 class="welcome-text">Post a New Gig</h2>
            <p class="sub-text">Fill in the details below. Specific boxes will appear based on your work type.</p>
        </header>

        <div class="main-layout">
            <aside class="side-panel">
                <div class="ui-card side-nav-card">
                    <h3 class="side-title">Navigation</h3>
                    <div class="category-list">
                        <a href="employer_dashboard.php" class="cat-item">
                            <i data-lucide="layout-dashboard"></i> <span>Dashboard</span>
                        </a>
                        <a href="manage_jobs.php" class="cat-item">
                            <i data-lucide="briefcase"></i> <span>My Postings</span>
                        </a>
                    </div>
                </div>
            </aside>

            <main class="feed-panel">
                <div class="ui-card form-card">
                    <form method="POST" id="postGigForm">
                        <div class="form-section">
                            <label class="input-label">Gig Title</label>
                            <input type="text" name="title" class="input-field" placeholder="e.g. Grass Cutting for Garden" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">Work Type</label>
                                    <select name="job_type" id="job_type" class="input-field select-field" onchange="toggleGigFields()" required>
                                        <option value="Gig">One-time Task / Gig</option>
                                        <option value="Part-Time">Part-Time</option>
                                        <option value="Full-Time">Full-Time</option>
                                        <option value="Contract">Contract</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6" id="duration_wrapper">
                                <div class="form-section">
                                    <label class="input-label">How many hours? (Est.)</label>
                                    <div class="duration-card-input">
                                        <i data-lucide="clock"></i>
                                        <input type="text" name="duration" class="input-field border-0" placeholder="e.g. 2 Hours">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">Category</label>
                                    <select name="category_id" class="input-field select-field" required>
                                        <option value="">Select Category</option>
                                        <?php while($cat = mysqli_fetch_assoc($categories_query)): ?>
                                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">Rate (RM)</label>
                                    <div class="price-input-wrapper">
                                        <span class="currency-prefix">RM</span>
                                        <input type="number" step="0.01" name="price" class="input-field price-field" placeholder="0.00" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <label class="input-label">Location (in Sabah)</label>
                            <input type="text" name="location" class="input-field" placeholder="e.g. Penampang, KK" required>
                        </div>

                        <div class="form-section">
                            <label class="input-label">Description & Requirements</label>
                            <textarea name="description" rows="6" class="input-field textarea-field" placeholder="Describe the task details..."></textarea>
                        </div>

                        <div class="form-actions mt-4">
                            <button type="submit" class="btn-save">
                                <i data-lucide="send"></i> Post Gig
                            </button>
                            <a href="manage_jobs.php" class="btn-cancel">Cancel</a>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</div>

<script>
// The logic that handles the showing/hiding of the hours box
function toggleGigFields() {
    var jobType = document.getElementById("job_type").value;
    var durationBox = document.getElementById("duration_wrapper");

    if (jobType === "Gig") {
        durationBox.style.display = "block";
    } else {
        durationBox.style.display = "none";
    }
}

// Run once on page load to set initial state
window.onload = toggleGigFields;
</script>

<style>
    :root { --primary: #164A41; --border: #e2e8f0; --text-main: #0f172a; --text-muted: #64748b; --bg-page: #f8fafc; }
    
    .dashboard-bg { background: var(--bg-page); min-height: 100vh; padding: 60px 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .dashboard-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    .main-layout { display: grid; grid-template-columns: 260px 1fr; gap: 40px; align-items: start; }
    
    .ui-card { background: white; border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
    .side-nav-card { padding: 25px; }
    .form-card { padding: 40px; }

    .input-label { display: block; font-weight: 700; font-size: 12px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 10px; letter-spacing: 0.8px; }
    .input-field { width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid var(--border); background: #fcfdfe; font-size: 15px; color: var(--text-main); transition: 0.3s; }
    .input-field:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(22, 74, 65, 0.08); background: white; }

    /* The Specialized Duration Card Look */
    .duration-card-input {
        display: flex;
        align-items: center;
        background: #f1f5f9;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 0 15px;
    }
    .duration-card-input i { color: var(--primary); margin-right: 10px; width: 18px; }
    .border-0 { border: none !important; background: transparent !important; }

    .price-input-wrapper { position: relative; display: flex; align-items: center; }
    .currency-prefix { position: absolute; left: 18px; font-weight: 700; color: var(--text-muted); }
    .price-field { padding-left: 50px; }

    .form-actions { display: flex; align-items: center; gap: 20px; padding-top: 30px; border-top: 1px solid #f1f5f9; }
    .btn-save { background: var(--primary); color: white; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; font-size: 15px; display: flex; align-items: center; gap: 10px; cursor: pointer; transition: 0.3s; }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(22, 74, 65, 0.2); }
    .btn-cancel { text-decoration: none !important; color: var(--text-muted); font-weight: 700; }

    .cat-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 10px; text-decoration: none !important; color: var(--text-muted); font-weight: 600; font-size: 14px; margin-bottom: 6px; }
    .cat-item.active { background: var(--primary); color: white; }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>