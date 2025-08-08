<?php
include_once('includes/session.php');

// Security check: only admins can run this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    die('Access Denied.');
}

$request_id = isset($_POST['request_id']) ? intval($_POST['request_id']) : 0;

if ($request_id > 0) {
    $query = "UPDATE requests 
              SET status = 'Validated', 
                  validated_at = NOW(), 
                  user_notified = 0 
              WHERE id = $request_id";
    
    if (mysql_query($query)) {
        echo 'success';
    } else {
        echo 'error';
    }
}
?>