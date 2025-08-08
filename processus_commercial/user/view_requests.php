<div class="d-flex justify-content-between align-items-center">
    <h3 class="mt-4">My Requests</h3>
    <div class="col-md-4">
        <input type="text" id="requestSearchInput" class="form-control" placeholder="Search by Project or Client...">
    </div>
</div>
<table class="table table-bordered table-hover mt-2">
    <thead>
        <tr>
            <th>Project Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="requestsTableBody">
        <?php
        $user_id = $_SESSION['user_id'];
        $result = mysql_query("SELECT * FROM requests WHERE user_id = $user_id ORDER BY created_at DESC");
        while ($row = mysql_fetch_assoc($result)):
            // Check if the row should be highlighted
            $highlight_class = ($row['user_notified'] == 0 && ($row['status'] == 'Validated' || $row['status'] == 'Declined')) ? 'table-info' : '';
        ?>
            <tr id="request-row-<?php echo $row['id']; ?>" class="<?php echo $highlight_class; ?>">
                <td><?php echo htmlspecialchars($row['project_name']); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td>
                    <a href="<?php echo BASE_URL; ?>print_request.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">View/Print</a>
                    <?php if ($row['status'] == 'Validated'): ?>
                        <a href="<?php echo BASE_URL; ?>user/edit_request.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Modify</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>