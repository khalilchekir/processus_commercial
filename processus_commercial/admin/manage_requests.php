<div class="d-flex justify-content-between align-items-center">
    <h3 class="mt-4">All Requests</h3>
    <div class="col-md-4">
        <input type="text" id="requestSearchInput" class="form-control" placeholder="Search by Project or Client...">
    </div>
</div>
<table class="table table-bordered table-hover mt-2">
    <thead>
        <tr>
            <th>Project Name</th>
            <th>User</th>
            <th>Status</th>
            <th>Submitted At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="requestsTableBody">
        <?php
        $query = "SELECT r.*, u.username FROM requests r JOIN users u ON r.user_id = u.id ORDER BY r.submitted_at DESC";
        $result = mysql_query($query);
        while ($row = mysql_fetch_assoc($result)):
        ?>
            <tr id="request-row-<?php echo $row['id']; ?>">
                <td><?php echo htmlspecialchars($row['project_name']); ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td class="status-cell"><?php echo htmlspecialchars($row['status']); ?></td>
                <td><?php echo date("Y-m-d", strtotime($row['submitted_at'])); ?></td>
                <td class="actions-cell">
                    <?php if ($row['status'] == 'Sent' || $row['status'] == 'Modified'): ?>
                        <button onclick="validateRequest(<?php echo $row['id']; ?>)" class="btn btn-success btn-sm approve-btn">Approve</button>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>admin/admin_edit_request.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Modify</a>
                    <a href="<?php echo BASE_URL; ?>print_request.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">View</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>