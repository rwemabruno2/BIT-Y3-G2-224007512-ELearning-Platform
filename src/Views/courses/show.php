<section class="course-detail">
    <a class="back-link" href="<?php echo h(url('courses')); ?>">← Browse courses</a>
    <div class="detail-hero">
        <div class="detail-copy">
            <span class="eyebrow">Course · by <?php echo h($course['instructor_name']); ?></span>
            <h1><?php echo h($course['title']); ?></h1>
            <p><?php echo nl2br(h($course['description'])); ?></p>
            <div class="detail-actions">
                <span class="price price-large"><?php echo (float) $course['price'] == 0.0 ? 'Free' : '$' . h(number_format((float) $course['price'], 2)); ?></span>
                <?php if (currentUser() !== null && canManageCourse($course)): ?>
                    <a class="button button-light" href="<?php echo h(url('course-edit', ['id' => $course['course_id']])); ?>">Edit course</a>
                    <form method="post" action="<?php echo h(url('course-delete')); ?>" data-confirm="Delete this course, all its lessons, and enrolments? This cannot be undone.">
                        <?php echo csrfField(); ?><input type="hidden" name="id" value="<?php echo (int) $course['course_id']; ?>">
                        <button class="button button-outline-light" type="submit">Delete</button>
                    </form>
                <?php elseif (currentUser() !== null && currentUser()['role'] === 'student' && $enrolment === null): ?>
                    <form method="post" action="<?php echo h(url('enrolment-store')); ?>">
                        <?php echo csrfField(); ?><input type="hidden" name="course_id" value="<?php echo (int) $course['course_id']; ?>">
                        <button class="button button-light" type="submit">Enrol now</button>
                    </form>
                <?php elseif ($enrolment !== null): ?>
                    <span class="progress-label">Your progress: <?php echo (int) $enrolment['progress_pct']; ?>%</span>
                <?php elseif (currentUser() === null): ?>
                    <a class="button button-light" href="<?php echo h(url('login')); ?>">Sign in to enrol</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="detail-stat"><strong><?php echo count($lessons); ?></strong><span>lessons</span><strong><?php echo h(date('M Y', strtotime($course['created_at']))); ?></strong><span>published</span></div>
    </div>
</section>
<section class="section-block lesson-section">
    <div class="section-heading">
        <div><span class="eyebrow">The curriculum</span><h2>Course lessons</h2></div>
        <?php if (currentUser() !== null && canManageCourse($course)): ?><a class="button button-primary" href="<?php echo h(url('lesson-new', ['course_id' => $course['course_id']])); ?>">Add lesson</a><?php endif; ?>
    </div>
    <?php if (!$lessons): ?>
        <div class="empty-state"><h3>Lessons are on their way</h3><p>The instructor has not added any lessons yet.</p></div>
    <?php else: ?>
        <ol class="lesson-list">
            <?php foreach ($lessons as $lesson): ?>
                <li class="lesson-item">
                    <span class="lesson-number"><?php echo (int) $lesson['order_no']; ?></span>
                    <div class="lesson-body"><h3><?php echo h($lesson['title']); ?></h3>
                        <?php if ($canAccess): ?><p><?php echo nl2br(h($lesson['content'])); ?></p><?php else: ?><p class="muted">Enrol in this course to access lesson content.</p><?php endif; ?>
                    </div>
                    <?php if (currentUser() !== null && canManageCourse($course)): ?>
                        <div class="lesson-controls">
                            <a class="text-link" href="<?php echo h(url('lesson-edit', ['id' => $lesson['lesson_id']])); ?>">Edit</a>
                            <form method="post" action="<?php echo h(url('lesson-delete')); ?>" data-confirm="Delete this lesson?">
                                <?php echo csrfField(); ?><input type="hidden" name="id" value="<?php echo (int) $lesson['lesson_id']; ?>">
                                <button class="text-link text-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>
