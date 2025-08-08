<?php
include_once('includes/session.php');
include_once('includes/functions.php');

if (!isset($_SESSION['user_id'])) { die('Access denied.'); }

$searchTerm = isset($_POST['searchTerm']) ? mysql_real_escape_string($_POST['searchTerm']) : '';
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

$query = "SELECT r.*, u.username FROM requests r JOIN users u ON r.user_id = u.id WHERE (r.project_name LIKE '%$searchTerm%' OR r.client_name LIKE '%$searchTerm%')";

if ($user_role === 'USER') {
    $query .= " AND r.user_id = '$user_id'";
}
$query .= " ORDER BY r.submitted_at DESC";
$result = mysql_query($query);

$html = '';
if (mysql_num_rows($result) > 0) {
    while ($row = mysql_fetch_assoc($result)) {
        // --- USER NOTIFICATION HIGHLIGHT ---
        $highlight_class = ($user_role === 'USER' && $row['user_notified'] == 0 && ($row['status'] == 'Validated' || $row['status'] == 'Declined')) ? 'table-info' : '';
        
        $html .= '<tr id="request-row-' . $row['id'] . '" class="' . $highlight_class . '">';
        $html .= '<td>' . htmlspecialchars($row['project_name']) . '</td>';

        if ($user_role === 'ADMIN') {
            $html .= '<td>' . htmlspecialchars($row['username']) . '</td>';
        }
        $html .= '<td class="status-cell">' . htmlspecialchars($row['status']) . '</td>';
        if ($user_role === 'ADMIN') {
            $html .= '<td>' . date("Y-m-d", strtotime($row['submitted_at'])) . '</td>';
        }

        $html .= '<td class="actions-cell">';
        if ($user_role === 'ADMIN') {
            if ($row['status'] == 'Sent' || $row['status'] == 'Modified') {
                $html .= '<button onclick="validateRequest(' . $row['id'] . ')" class="btn btn-success btn-sm approve-btn">Approve</button> ';
            }
            $html .= '<a href="' . BASE_URL . 'admin/admin_edit_request.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm">Modify</a> ';
            $html .= '<a href="' . BASE_URL . 'print_request.php?id=' . $row['id'] . '" class="btn btn-info btn-sm">View</a>';
        } else { // User Actions
            $html .= '<a href="' . BASE_URL . 'print_request.php?id=' . $row['id'] . '" class="btn btn-info btn-sm">View/Print</a> ';
            if ($row['status'] == 'Validated') {
                $html .= '<a href="' . BASE_URL . 'user/edit_request.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm">Modify</a>';
            }
        }
        $html .= '</td>';
        $html .= '</tr>';
    }
} else {
    $colspan = ($user_role === 'ADMIN') ? 5 : 3;
    $html .= '<tr><td colspan="' . $colspan . '" class="text-center">No requests found.</td></tr>';
}
echo $html;
?>