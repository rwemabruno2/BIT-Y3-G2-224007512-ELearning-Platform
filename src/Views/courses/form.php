<section class="form-page">
    <a class="back-link" href="<?php echo isset($recordId) ? h(url('course', ['id' => $recordId])) : h(url('courses')); ?>">← <?php echo isset($recordId) ? 'Course details' : 'All courses'; ?></a>
    <div class="form-card form-card-wide">
        <span class="eyebrow">Course editor</span><h1><?php echo $isEdit ? 'Shape your course' : 'Create a course'; ?></h1>
        <p class="muted">Give learners a clear idea of what they will get out of it.</p>
        <form method="post" action="<?php echo h(url($formAction, isset($recordId) ? ['id' => $recordId] : [])); ?>" class="form-stack" novalidate>
            <?php echo csrfField(); ?>
            <label>Course title
                <input name="title" value="<?php echo h($input['title']); ?>" minlength="3" maxlength="150" required>
                <?php echo fieldError($errors, 'title'); ?>
            </label>
            <label>Description
                <textarea name="description" rows="6" maxlength="10000" required><?php echo h($input['description']); ?></textarea>
                <?php echo fieldError($errors, 'description'); ?>
            </label>
            <label>Price (USD)
                <input type="number" name="price" value="<?php echo h($input['price']); ?>" min="0" max="999999.99" step="0.01" required>
                <?php echo fieldError($errors, 'price'); ?>
            </label>
            <div class="form-actions"><button class="button button-primary" type="submit"><?php echo $isEdit ? 'Save course' : 'Create course'; ?></button><a class="button button-quiet" href="<?php echo isset($recordId) ? h(url('course', ['id' => $recordId])) : h(url('courses')); ?>">Cancel</a></div>
        </form>
    </div>
</section>
