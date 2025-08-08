<?php
include_once('includes/session.php');
include_once('includes/functions.php');

// Security check: Ensure user is logged in to view this page
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'templates/login.php');
    exit();
}

$request_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($request_id === 0) {
    die('Invalid Request ID.');
}

// Fetch all request details
$query = "SELECT r.*, u.username FROM requests r JOIN users u ON r.user_id = u.id WHERE r.id = $request_id";
$result = mysql_query($query);
$request = mysql_fetch_assoc($result);

// --- User Notification Update ---
// If the logged-in user is viewing their own request that was updated, mark it as "seen"
if ($_SESSION['role'] === 'USER' && $_SESSION['user_id'] == $request['user_id'] && $request['user_notified'] == 0) {
    mysql_query("UPDATE requests SET user_notified = 1 WHERE id = $request_id");
}


// Include the standard header
include_once('templates/header.php');
?>

<!-- Link to the print-specific stylesheet (already done) -->
<link href="<?php echo BASE_URL; ?>css/print.css" rel="stylesheet" media="print">

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Feasibility Study Request #<?php echo htmlspecialchars($request['id']); ?></h2>
        <!-- The Print Button -->
        <button id="printButton" onclick="window.print();" class="btn btn-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm4 8a1 1 0 0 1 1-1h1v1a1 1 0 0 1-1 1H9zm-3 0a1 1 0 0 1 1-1h1v1a1 1 0 0 1-1 1H6z"/>
                <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
            </svg>
            Print Request
        </button>
    </div>

    <table class="table table-bordered">
        <tbody>
            <!-- Section: General Information -->
            <tr>
                <th colspan="2" class="table-primary">General Information</th>
            </tr>
            <tr>
                <td style="width: 25%;"><strong>Project Name</strong></td>
                <td><?php echo htmlspecialchars($request['project_name']); ?></td>
            </tr>
            <tr>
                <td><strong>Client Name</strong></td>
                <td><?php echo htmlspecialchars($request['client_name']); ?></td>
            </tr>
            <tr>
                <td><strong>Current Status</strong></td>
                <td>
                    <span class="badge bg-<?php echo strtolower($request['status']) == 'validated' ? 'success' : (strtolower($request['status']) == 'declined' ? 'danger' : 'secondary'); ?>">
                        <?php echo htmlspecialchars($request['status']); ?>
                    </span>
                </td>
            </tr>

            <!-- Section: Technical Specifications -->
            <tr>
                <th colspan="2" class="table-primary">Technical Specifications</th>
            </tr>
            <tr>
                <td><strong>Part Number</strong></td>
                <td><?php echo !empty($request['part_number']) ? htmlspecialchars($request['part_number']) : '<em class="text-muted">Not specified</em>'; ?></td>
            </tr>
            <tr>
                <td><strong>Annual Quantity</strong></td>
                <td><?php echo !empty($request['annual_quantity']) ? htmlspecialchars($request['annual_quantity']) : '<em class="text-muted">Not specified</em>'; ?></td>
            </tr>
            <tr>
                <td><strong>Material Type</strong></td>
                <td><?php echo !empty($request['material_type']) ? htmlspecialchars($request['material_type']) : '<em class="text-muted">Not specified</em>'; ?></td>
            </tr>
            <tr>
                <td><strong>Mold Type</strong></td>
                <td><?php echo !empty($request['mold_type']) ? htmlspecialchars($request['mold_type']) : '<em class="text-muted">Not specified</em>'; ?></td>
            </tr>
            <tr>
                <td><strong>Machine Tonnage</strong></td>
                <td><?php echo !empty($request['machine_tonnage']) ? htmlspecialchars($request['machine_tonnage']) : '<em class="text-muted">Not specified</em>'; ?></td>
            </tr>

            <!-- Section: Audit Trail -->
            <tr>
                <th colspan="2" class="table-primary">Audit Trail</th>
            </tr>
            <tr>
                <td><strong>Submitted By</strong></td>
                <td><?php echo htmlspecialchars($request['username']); ?></td>
            </tr>
            <tr>
                <td><strong>Creation Date</strong></td>
                <td><?php echo date("F j, Y, g:i a", strtotime($request['created_at'])); ?></td>
            </tr>
            <tr>
                <td><strong>Submission Date</strong></td>
                <td><?php echo date("F j, Y, g:i a", strtotime($request['submitted_at'])); ?></td>
            </tr>
            <tr>
                <td><strong>Validation Date</strong></td>
                <td><?php echo $request['validated_at'] ? date("F j, Y, g:i a", strtotime($request['validated_at'])) : '<em class="text-muted">Pending Validation</em>'; ?></td>
            </tr>
             <tr>
                <td><strong>Last Modified Date</strong></td>
                <td><?php echo $request['modified_at'] ? date("F j, Y, g:i a", strtotime($request['modified_at'])) : '<em class="text-muted">No modifications yet</em>'; ?></td>
            </tr>

            <!-- Section: Administrator Comments -->
            <tr>
                <th colspan="2" class="table-primary">Administrator Comments</th>
            </tr>
            <tr>
                <td colspan="2">
                    <?php if (!empty($request['admin_comments'])): ?>
                        <pre style="white-space: pre-wrap; font-family: inherit;"><?php echo htmlspecialchars($request['admin_comments']); ?></pre>
                    <?php else: ?>
                        <p class="text-muted mb-0">No comments from the administrator yet.</p>
                    <?php endif; ?>
                </td>
            </tr>

             <!-- Section: Signature -->
            <tr>
                <th colspan="2" class="table-primary">Digital Signature</th>
            </tr>
            <tr>
                <td colspan="2" class="text-center">
                    <?php if (!empty($request['signature'])): ?>
                        <img src="<?php echo $request['signature']; ?>" alt="Digital Signature" style="max-width: 300px; border: 1px solid #dee2e6; margin-top: 10px;">
                    <?php else: ?>
                        <p class="text-muted mb-0">No signature was provided.</p>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<?php
// We don't include the footer to keep the printed page clean
?>
</body>
</html>