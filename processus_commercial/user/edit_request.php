<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('USER');

$request_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $project_name = mysql_real_escape_string($_POST['project_name']);
    $query = "UPDATE requests SET project_name = '$project_name', status = 'Modified', modified_at = NOW() WHERE id = $request_id";
    mysql_query($query);
    header('Location: ../templates/user_dashboard.php');
}

$result = mysql_query("SELECT * FROM requests WHERE id = $request_id");
$request = mysql_fetch_assoc($result);

include_once('../templates/header.php');
?>

<div class="container mt-5">
    <h2>Modifier Request</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nom du Projet</label>
            <input type="text" name="project_name" class="form-control" value="<?php echo $request['project_name']; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Demande de Mise à Jour</button>
    </form>
</div>

<?php include_once('../templates/footer.php'); ?>