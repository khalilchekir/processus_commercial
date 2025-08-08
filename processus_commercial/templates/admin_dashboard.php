<?php include_once('../includes/session.php'); ?>
<?php include_once('../includes/functions.php'); ?>
<?php check_login('ADMIN'); ?>
<?php include_once('header.php'); ?>

<div class="container mt-5">
    <h2>Page Admin</h2>
    <ul class="nav nav-tabs" id="adminTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="requests-tab" data-bs-toggle="tab" href="#requests" role="tab" aria-controls="requests" aria-selected="true">Gérer les Demandes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="users-tab" data-bs-toggle="tab" href="#users" role="tab" aria-controls="users" aria-selected="false">Gérer les Utilisateurs</a>
        </li>
    </ul>
    <div class="tab-content" id="adminTabContent">
        <div class="tab-pane fade show active" id="requests" role="tabpanel" aria-labelledby="requests-tab">
            <?php include_once('../admin/manage_requests.php'); ?>
        </div>
        <div class="tab-pane fade" id="users" role="tabpanel" aria-labelledby="users-tab">
            <?php include_once('../admin/manage_users.php'); ?>
        </div>
    </div>
</div>

<?php include_once('footer.php'); ?>