<section class="page-heading">
    <span class="eyebrow"><?php echo currentUser()['role'] === 'admin' ? 'Platform overview' : 'Your learning journey'; ?></span>
    <h1><?php echo currentUser()['role'] === 'admin' ? 'All enrolments' : 'My learning'; ?></h1>
    <p class="muted"><?php echo currentUser()['role'] === 'admin' ? 'Track enrolments and student progress.' : 'Your courses, all in one place.'; ?></p>
</section>
<?php if (!$enrolments): ?>
    <div class="empty-state"><span class="empty-icon">✳</span><h2>No enrolments yet</h2><p>Choose a course and start learning today.</p><a class="button button-primary" href="<?php echo h(url('courses')); ?>">Explore courses</a></div>
<?php else: ?>
    <div class="enrolment-list">
        <?php foreach ($enrolments as $enrolment): ?>
            <article class="enrolment-card">
                <div class="enrolment-main"><span class="eyebrow"><?php echo currentUser()['role'] === 'admin' ? 'STUDENT · ' . h($enrolment['student_name']) : 'ENROLLED ' . h(date('M j, Y', strtotime($enrolment['enrolled_at']))); ?></span>
                    <h2><a href="<?php echo h(url('course', ['id' => $enrolment['course_id']])); ?>"><?php echo h($enrolment['course_title']); ?></a></h2>
                    <div class="progress-track" role="progressbar" aria-label="Course progress" aria-valuenow="<?php echo (int) $enrolment['progress_pct']; ?>" aria-valuemin="0" aria-valuemax="100"><span style="width: <?php echo (int) $enrolment['progress_pct']; ?>%"></span></div>
                    <span class="progress-caption"><?php echo (int) $enrolment['progress_pct']; ?>% complete</span>
                </div>
                <div class="enrolment-actions">
                    <a class="button button-quiet" href="<?php echo h(url('enrolment-edit', ['id' => $enrolment['enrolment_id']])); ?>">Update progress</a>
                    <form method="post" action="<?php echo h(url('enrolment-delete')); ?>" data-confirm="Remove this enrolment? Your saved progress will be lost.">
                        <?php echo csrfField(); ?><input type="hidden" name="id" value="<?php echo (int) $enrolment['enrolment_id']; ?>">
                        <button class="text-link text-danger" type="submit">Remove</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
