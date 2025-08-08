<?php include_once('../includes/session.php'); ?>
<?php include_once('../includes/functions.php'); ?>
<?php check_login('USER'); ?>
<?php include_once('header.php'); ?>

<div class="container mt-5">
    <h2>Page utilisateur</h2>
    <a href="../user/create_request.php" class="btn btn-primary mb-3">Nouvelle Demande d'Étude de Faisabilité</a>
    <?php include_once('../user/view_requests.php'); ?>
</div>

<?php include_once('footer.php'); ?>