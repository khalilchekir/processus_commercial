<?php
if (isset($_GET['action']) && isset($_GET['id'])) {
$action = $_GET['action'];
$user_id = $_GET['id'];
if ($action === 'deactivate') {
mysql_query("UPDATE users SET is_active = 0 WHERE id = $user_id");
} elseif ($action === 'activate') {
mysql_query("UPDATE users SET is_active = 1 WHERE id = $user_id");
} elseif ($action === 'delete') {
mysql_query("DELETE FROM users WHERE id = $user_id");
}
}
$users_result = mysql_query("SELECT * FROM users");
?>
<h3 class="mt-4">All Users</h3>
<table class="table table-bordered">
<thead>
<tr>
<th>Username</th>
<th>Role</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while ($user = mysql_fetch_assoc($users_result)): ?>
<tr>
<td><?php echo $user['username']; ?></td>
<td><?php echo $user['role']; ?></td>
<td><?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?></td>
<td>
<?php if ($user['is_active']): ?>
<a href="?action=deactivate&id=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm">Deactivate</a>
<?php else: ?>
<a href="?action=activate&id=<?php echo $user['id']; ?>" class="btn btn-success btn-sm">Activate</a>
<?php endif; ?>
<a href="?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>