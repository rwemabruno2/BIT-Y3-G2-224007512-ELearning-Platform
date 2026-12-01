<section class="form-page">
    <a class="back-link" href="<?php echo h(url('course', ['id' => $course['course_id']])); ?>">← <?php echo h($course['title']); ?></a>
    <div class="form-card form-card-wide">
        <span class="eyebrow">Course lesson</span><h1><?php echo $isEdit ? 'Edit lesson' : 'Add a lesson'; ?></h1>
        <p class="muted">Lessons appear in order within <?php echo h($course['title']); ?>.</p>
        <form method="post" action="<?php echo h(url($formAction, isset($recordId) ? ['id' => $recordId] : ['course_id' => $course['course_id']])); ?>" class="form-stack" novalidate>
            <?php echo csrfField(); ?>
            <label>Lesson title
                <input name="title" value="<?php echo h($input['title']); ?>" minlength="2" maxlength="150" required>
                <?php echo fieldError($errors, 'title'); ?>
            </label>
            <label>Lesson content
                <textarea name="content" rows="9" maxlength="20000" required><?php echo h($input['content']); ?></textarea>
                <?php echo fieldError($errors, 'content'); ?>
            </label>
            <label>Order number
                <input type="number" name="order_no" value="<?php echo h($input['order_no']); ?>" min="1" step="1" required>
                <?php echo fieldError($errors, 'order_no'); ?>
            </label>
            <div class="form-actions"><button class="button button-primary" type="submit"><?php echo $isEdit ? 'Save lesson' : 'Add lesson'; ?></button><a class="button button-quiet" href="<?php echo h(url('course', ['id' => $course['course_id']])); ?>">Cancel</a></div>
        </form>
    </div>
</section>
