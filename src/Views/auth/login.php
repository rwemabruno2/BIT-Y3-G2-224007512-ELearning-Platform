<section class="auth-wrap">
    <div class="auth-aside">
        <span class="eyebrow">Welcome back</span>
        <h1>Your next skill starts here.</h1>
        <p>Sign in to pick up where you left off and keep your learning moving forward.</p>
        <div class="aside-mark" aria-hidden="true">LS</div>
    </div>
    <div class="auth-panel">
        <h2>Sign in</h2>
        <p class="muted">Use your username or email address.</p>
        <?php if (isset($errors['form'])): ?><div class="notice notice-error"><?php echo h($errors['form']); ?></div><?php endif; ?>
        <form method="post" action="<?php echo h(url('login')); ?>" class="form-stack">
            <?php echo csrfField(); ?>
            <label>Username or email
                <input type="text" name="identity" value="<?php echo h($input['identity']); ?>" autocomplete="username" required>
            </label>
            <label>Password
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <button class="button button-primary button-wide" type="submit">Sign in</button>
        </form>
        <p class="auth-switch">New to LearnSpace? <a href="<?php echo h(url('register')); ?>">Create a student account</a></p>
    </div>
</section>
