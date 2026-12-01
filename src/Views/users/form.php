<section class="form-page">
    <a class="back-link" href="<?php echo h(url('users')); ?>">← All users</a>
    <div class="form-card">
        <span class="eyebrow">Administration</span>
        <h1><?php echo $isEdit ? 'Edit user' : 'Add a user'; ?></h1>
        <?php if (isset($errors['form'])): ?><div class="notice notice-error"><?php echo h($errors['form']); ?></div><?php endif; ?>
        <form method="post" action="<?php echo h(url($formAction, isset($recordId) ? ['id' => $recordId] : [])); ?>" class="form-stack" novalidate>
            <?php echo csrfField(); ?>
            <label>Username
                <input name="username" value="<?php echo h($input['username']); ?>" minlength="3" maxlength="40" required>
                <?php echo fieldError($errors, 'username'); ?>
            </label>
            <label>Email
                <input type="email" name="email" value="<?php echo h($input['email']); ?>" maxlength="254" required>
                <?php echo fieldError($errors, 'email'); ?>
            </label>
            <label>Role
                <select name="role" required>
                    <?php foreach (['student' => 'Student', 'instructor' => 'Instructor', 'admin' => 'Administrator'] as $value => $label): ?>
                        <option value="<?php echo h($value); ?>" <?php echo $input['role'] === $value ? 'selected' : ''; ?>><?php echo h($label); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php echo fieldError($errors, 'role'); ?>
            </label>
            <label>Password<?php echo $isEdit ? ' (optional)' : ''; ?>
                <input type="password" name="password" minlength="8" autocomplete="new-password" <?php echo $isEdit ? '' : 'required'; ?>>
                <?php if ($isEdit): ?><span class="field-hint">Leave blank to keep the current password.</span><?php endif; ?>
                <?php echo fieldError($errors, 'password'); ?>
            </label>
            <div class="form-actions"><button class="button button-primary" type="submit"><?php echo $isEdit ? 'Save changes' : 'Create user'; ?></button><a class="button button-quiet" href="<?php echo h(url('users')); ?>">Cancel</a></div>
        </form>
    </div>
</section>
