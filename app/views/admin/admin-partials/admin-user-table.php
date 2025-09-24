<h3 class="user-table-heading">User Management</h3>
<div class="admin-user-table">
    <table class=" table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Number</th>
                <th>City</th>
                <th>Class</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['number']) ?></td>
                        <td><?= htmlspecialchars($user['city']) ?></td>
                        <td><?= htmlspecialchars($user['class']) ?></td>
                        <td><?= htmlspecialchars($user['course']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No users found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>