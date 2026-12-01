<section class="form-page">
    <a class="back-link" href="<?php echo h(url('enrolments')); ?>">← My learning</a>
    <div class="form-card">
        <span class="eyebrow">Progress update</span><h1><?php echo h($enrolment['course_title']); ?></h1>
        <p class="muted">Your progress is private to your account.</p>
        <form method="post" action="<?php echo h(url('enrolment-edit', ['id' => $enrolment['enrolment_id']])); ?>" class="form-stack" novalidate>
            <?php echo csrfField(); ?>
            <label>Completed (%)
                <input type="number" name="progress_pct" value="<?php echo h($input['progress_pct']); ?>" min="0" max="100" step="1" required>
                <?php echo fieldError($errors, 'progress_pct'); ?>
            </label>
            <div class="form-actions"><button class="button button-primary" type="submit">Save progress</button><a class="button button-quiet" href="<?php echo h(url('enrolments')); ?>">Cancel</a></div>
        </form>
    </div>
</section>
