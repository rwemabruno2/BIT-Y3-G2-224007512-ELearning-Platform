<section class="form-page">
    <div class="form-card">
        <span class="eyebrow">Your account</span>
        <h1>Account settings</h1>
        <p class="muted">Update your sign-in details. Your account role is <strong><?php echo h(ucfirst($role)); ?></strong> and can only be changed by an administrator.</p>
        <?php if (isset($errors['form'])): ?><div class="notice notice-error"><?php echo h($errors['form']); ?></div><?php endif; ?>
        <form method="post" action="<?php echo h(url('profile')); ?>" class="form-stack" novalidate>
            <?php echo csrfField(); ?>
            <label>Username
                <input name="username" value="<?php echo h($input['username']); ?>" minlength="3" maxlength="40" autocomplete="username" required>
                <?php echo fieldError($errors, 'username'); ?>
            </label>
            <label>Email
                <input type="email" name="email" value="<?php echo h($input['email']); ?>" maxlength="254" autocomplete="email" required>
                <?php echo fieldError($errors, 'email'); ?>
            </label>
            <div class="profile-password-divider">
                <strong>Change password <span>(optional)</span></strong>
                <p class="field-hint">Leave both new password fields blank to keep your current password.</p>
            </div>
            <label>New password
                <input type="password" name="new_password" minlength="8" autocomplete="new-password">
                <?php echo fieldError($errors, 'password'); ?>
            </label>
            <label>Confirm new password
                <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password">
                <?php echo fieldError($errors, 'password_confirmation'); ?>
            </label>
            <label>Current password
                <input type="password" name="current_password" autocomplete="current-password" required>
                <span class="field-hint">Required to save any account changes.</span>
                <?php echo fieldError($errors, 'current_password'); ?>
            </label>
            <div class="form-actions"><button class="button button-primary" type="submit">Save account</button></div>
        </form>
    </div>
</section>
