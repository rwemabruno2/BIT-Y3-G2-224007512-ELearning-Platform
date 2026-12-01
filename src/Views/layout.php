<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="LearnSpace online learning platform">
    <title><?php echo h($pageTitle); ?> | LearnSpace</title>
    <link rel="stylesheet" href="assets/app.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?php echo h(url('courses')); ?>">Learn<span>Space</span></a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="<?php echo h(url('courses')); ?>">Courses</a>
            <?php if (currentUser() !== null): ?>
                <a href="<?php echo h(url('enrolments')); ?>">My learning</a>
                <?php if (in_array(currentUser()['role'], ['admin', 'instructor'], true)): ?>
                    <a href="<?php echo h(url('course-new')); ?>">Create course</a>
                <?php endif; ?>
                <?php if (currentUser()['role'] === 'admin'): ?>
                    <a href="<?php echo h(url('users')); ?>">Users</a>
                <?php endif; ?>
                <details class="profile-menu">
                    <summary class="profile-trigger" aria-label="Profile menu">
                        <span class="profile-avatar" aria-hidden="true"><?php echo h(strtoupper(substr(currentUser()['username'], 0, 1))); ?></span>
                        <span class="profile-name"><?php echo h(currentUser()['username']); ?></span>
                        <span class="profile-role"><?php echo h(ucfirst(currentUser()['role'])); ?></span>
                        <span class="profile-chevron" aria-hidden="true">⌄</span>
                    </summary>
                    <div class="profile-menu-panel">
                        <a href="<?php echo h(url('profile')); ?>">Account settings</a>
                        <form class="nav-form" method="post" action="<?php echo h(url('logout')); ?>">
                            <?php echo csrfField(); ?>
                            <button class="nav-logout" type="submit">Sign out</button>
                        </form>
                    </div>
                </details>
            <?php else: ?>
                <a href="<?php echo h(url('login')); ?>">Sign in</a>
                <a class="nav-register" href="<?php echo h(url('register')); ?>">Join free</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
    <?php foreach (takeFlashes() as $notice): ?>
        <div class="notice notice-<?php echo h($notice['type']); ?>" role="status"><?php echo h($notice['message']); ?></div>
    <?php endforeach; ?>
    <?php echo $content; ?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <span>LearnSpace · Learn at your own pace.</span>
        <span>Online learning, made clear.</span>
    </div>
</footer>
</body>
</html>
