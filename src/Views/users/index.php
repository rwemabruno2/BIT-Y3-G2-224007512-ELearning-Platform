<section class="page-heading heading-row">
    <div><span class="eyebrow">Administration</span><h1>Users</h1><p class="muted">Manage platform accounts and access roles.</p></div>
    <a class="button button-primary" href="<?php echo h(url('user-new')); ?>">Add user</a>
</section>
<?php if (!$users): ?>
    <div class="empty-state"><h2>No users yet</h2><p>Accounts will appear here when created.</p></div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><strong><?php echo h($user['username']); ?></strong></td>
                    <td><?php echo h($user['email']); ?></td>
                    <td><span class="role-pill"><?php echo h(ucfirst($user['role'])); ?></span></td>
                    <td><?php echo h(date('M j, Y', strtotime($user['created_at']))); ?></td>
                    <td class="actions">
                        <a class="text-link" href="<?php echo h(url('user-edit', ['id' => $user['user_id']])); ?>">Edit</a>
                        <?php if ((int) $user['user_id'] !== (int) currentUser()['user_id']): ?>
                            <form method="post" action="<?php echo h(url('user-delete')); ?>" data-confirm="Delete this user? Users referenced by courses or enrolments cannot be removed.">
                                <?php echo csrfField(); ?><input type="hidden" name="id" value="<?php echo (int) $user['user_id']; ?>">
                                <button class="text-link text-danger" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
