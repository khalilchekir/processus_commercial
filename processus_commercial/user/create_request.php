<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('USER');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $project_name = mysql_real_escape_string($_POST['project_name']);
    $client_name = mysql_real_escape_string($_POST['client_name']);
    $signature = mysql_real_escape_string($_POST['signature']);

    $query = "INSERT INTO requests (user_id, project_name, client_name, signature, created_at, submitted_at)
              VALUES ('$user_id', '$project_name', '$client_name', '$signature', NOW(), NOW())";
    mysql_query($query);
    header('Location: ../templates/user_dashboard.php');
}

include_once('../templates/header.php');
?>

<div class="container mt-5">
    <h2>Fiche d'etude de Faisabilité</h2>
    <form method="post" action="create_request.php">
        <table class="table table-bordered">
            <tr>
                <td>Referance</td>
                <td><input type="text" name="project_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Designation</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Matiére premiere</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Volume annuelle</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Tonnage</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Temps de sejour</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Temps de cycle</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Nombre d'empreinte</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Nombre opérateur</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Type d'injection</td>
                <td><input type="text" name="client_name" class="form-control" required></td>
            </tr>
        </table>
        <div class="mb-3">
            <label for="signature-pad">Signature:</label>
            <canvas id="signature-pad" class="signature-pad"></canvas>
            <button type="button" id="clear-signature" class="btn btn-secondary mt-2">Effacer</button>
            <input type="hidden" name="signature" id="signature">
        </div>
        <button type="submit" class="btn btn-primary">Soumettre la Demande</button>
    </form>
</div>

<?php include_once('../templates/footer.php'); ?>