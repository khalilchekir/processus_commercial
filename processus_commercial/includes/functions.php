<?php
include_once(__DIR__ . '/../config/database.php');

function login_user($username, $password) {
    $username = mysql_real_escape_string($username);
    $password = mysql_real_escape_string($password);

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password' AND is_active = 1";
    $result = mysql_query($query);

    if (mysql_num_rows($result) == 1) {
        $user = mysql_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] === 'ADMIN') {
            header('Location: ../templates/admin_dashboard.php');
        } else {
            header('Location: ../templates/user_dashboard.php');
        }
    }
}

function signup_user($username, $password, $sq, $sa) {
    $username = mysql_real_escape_string($username);
    $password = mysql_real_escape_string($password);
    $sq = mysql_real_escape_string($sq);
    $sa = mysql_real_escape_string($sa);

    $query = "INSERT INTO users (username, password, security_question, security_answer) VALUES ('$username', '$password', '$sq', '$sa')";
    mysql_query($query);
    header('Location: ../templates/login.php');
}

function check_login($role) {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== $role) {
        header('Location: ../templates/login.php');
        exit;
    }
}
?>