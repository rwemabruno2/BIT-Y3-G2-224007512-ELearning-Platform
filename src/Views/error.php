<section class="empty-state">
    <span class="eyebrow">Something went wrong</span>
    <h1><?php echo h($pageTitle); ?></h1>
    <p><?php echo h($message); ?></p>
    <a class="button button-primary" href="<?php echo h(url('courses')); ?>">Back to courses</a>
</section>
