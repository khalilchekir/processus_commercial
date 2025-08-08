<?php
include_once('includes/session.php');



// The rest of the code is ignored for now
session_destroy();
header('Location: ' . BASE_URL . 'templates/login.php');
exit();
?>