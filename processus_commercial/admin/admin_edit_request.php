<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('ADMIN');

$request_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $project_name = mysql_real_escape_string($_POST['project_name']);
    $client_name = mysql_real_escape_string($_POST['client_name']);
    $admin_comments = mysql_real_escape_string($_POST['admin_comments']);
    
    $query = "UPDATE requests SET 
                project_name = '$project_name', 
                client_name = '$client_name', 
                admin_comments = '$admin_comments', 
                modified_at = NOW(),
                user_notified = 0
              WHERE id = $request_id";
    
    mysql_query($query);
    header('Location: ../templates/admin_dashboard.php');
    exit();
}

// Fetch existing request data
$result = mysql_query("SELECT * FROM requests WHERE id = $request_id");
$request = mysql_fetch_assoc($result);

include_once('../templates/header.php');
?>

<div class="container mt-5">
    <h2>Modify Feasibility Request (Admin)</h2>
    <p>You are editing request #<?php echo $request['id']; ?></p>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Project Name</label>
            <input type="text" name="project_name" class="form-control" value="<?php echo htmlspecialchars($request['project_name']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Client Name</label>
            <input type="text" name="client_name" class="form-control" value="<?php echo htmlspecialchars($request['client_name']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Admin Comments</label>
            <textarea name="admin_comments" class="form-control" rows="4"><?php echo htmlspecialchars($request['admin_comments']); ?></textarea>
            <div class="form-text">These comments will be visible to the user.</div>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="../templates/admin_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include_once('../templates/footer.php'); ?>