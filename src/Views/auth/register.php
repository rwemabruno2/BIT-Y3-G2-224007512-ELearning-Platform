<section class="auth-wrap">
    <div class="auth-aside">
        <span class="eyebrow">A better way to learn</span>
        <h1>Make room for what’s next.</h1>
        <p>Discover practical courses, enrol in a few clicks, and track your progress along the way.</p>
        <div class="aside-mark" aria-hidden="true">LS</div>
    </div>
    <div class="auth-panel">
        <h2>Create your account</h2>
        <p class="muted">Student accounts are free to create.</p>
        <form method="post" action="<?php echo h(url('register')); ?>" class="form-stack" novalidate>
            <?php echo csrfField(); ?>
            <label>Username
                <input type="text" name="username" value="<?php echo h($input['username']); ?>" minlength="3" maxlength="40" autocomplete="username" required>
                <?php echo fieldError($errors, 'username'); ?>
            </label>
            <label>Email
                <input type="email" name="email" value="<?php echo h($input['email']); ?>" maxlength="254" autocomplete="email" required>
                <?php echo fieldError($errors, 'email'); ?>
            </label>
            <label>Password
                <input type="password" name="password" minlength="8" autocomplete="new-password" required>
                <span class="field-hint">At least 8 characters.</span>
                <?php echo fieldError($errors, 'password'); ?>
            </label>
            <button class="button button-primary button-wide" type="submit">Create student account</button>
        </form>
        <p class="auth-switch">Already registered? <a href="<?php echo h(url('login')); ?>">Sign in</a></p>
    </div>
</section>
