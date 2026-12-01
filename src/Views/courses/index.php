<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">A little progress adds up</span>
        <h1>Learn something<br><span>that moves you.</span></h1>
        <p>Explore thoughtful courses built by instructors who care about helping you grow.</p>
        <a class="button button-light" href="#course-list">Explore courses <span aria-hidden="true">↓</span></a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-orbit orbit-one"></div><div class="hero-orbit orbit-two"></div>
        <div class="hero-card"><span class="hero-card-icon">✳</span><strong>Keep learning.</strong><small>One lesson at a time.</small></div>
        <span class="hero-dot dot-one"></span><span class="hero-dot dot-two"></span><span class="hero-dot dot-three"></span>
    </div>
</section>
<section id="course-list" class="section-block">
    <div class="section-heading">
        <div><span class="eyebrow">Find your next course</span><h2>Explore the library</h2></div>
        <label class="search-box"><span class="sr-only">Search courses</span><span aria-hidden="true">⌕</span>
            <input id="course-search" type="search" name="search" placeholder="Search courses..." value="<?php echo h($search); ?>" data-api="<?php echo h(url('api-courses')); ?>">
        </label>
    </div>
    <p id="search-status" class="search-status" aria-live="polite"></p>
    <div id="course-grid" class="course-grid">
        <?php foreach ($courses as $index => $course): ?>
            <article class="course-card">
                <div class="course-art course-art-<?php echo $index % 4; ?>"><span><?php echo h(strtoupper(substr($course['title'], 0, 1))); ?></span><small><?php echo h($course['lesson_count']); ?> lessons</small></div>
                <div class="course-card-body">
                    <span class="card-meta">BY <?php echo h(strtoupper($course['instructor_name'])); ?></span>
                    <h3><a href="<?php echo h(url('course', ['id' => $course['course_id']])); ?>"><?php echo h($course['title']); ?></a></h3>
                    <p class="course-summary"><?php echo h(strlen($course['description']) > 112 ? substr($course['description'], 0, 109) . '...' : $course['description']); ?></p>
                    <div class="course-card-bottom"><span class="price"><?php echo (float) $course['price'] == 0.0 ? 'Free' : '$' . h(number_format((float) $course['price'], 2)); ?></span><a class="text-link" href="<?php echo h(url('course', ['id' => $course['course_id']])); ?>">View course <span aria-hidden="true">→</span></a></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <div id="empty-courses" class="empty-state <?php echo $courses ? 'hidden' : ''; ?>"><h3>No courses found</h3><p>Try a different search or check back later.</p></div>
</section>
