<div class="container-fluid pb-5 <?php echo empty($courses) ? 'd-none' : ''; ?> <?php if (isset($_GET['url']) && $_GET['url'] === 'courses'): ?>mt-5 py-4<?php endif; ?>">
    <div class="container">
        <div class="courses-header d-flex justify-content-between align-items-start ">
            <div class="courses-heading">
                <p class="heading p-0 m-0">our Courses</p>
                <p class="sub-heading p-0 m-0 mb-5">Explore our wide range of courses designed to help you learn and grow.</p>
            </div>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="?url=adminCourses" class="btn btn-primary rounded-full mt-3">Add Course</a>
            <?php endif; ?>
        </div>
        <div class="row">
            <?php
            $counter = 0;
            foreach ($courses as $course):
                // Skip after 3 cards if not on courses page
                if (!isset($_GET['url']) || $_GET['url'] !== 'courses') {
                    if ($counter >= 3) continue;
                }
                $counter++;
            ?>
                <div class="px-2 col-lg-4 col-md-6 col-sm-12">
                    <div class="course-card mb-3" style="cursor:pointer;" data-course-id="<?= $course['id'] ?>">
                        <?php if (!empty($course['thumbnail'])): ?>
                            <img src="<?php echo (htmlspecialchars($course['thumbnail'])); ?>" alt="Course Thumbnail" class="img-fluid course-thumbnail">
                        <?php else: ?>
                            <p>N/A</p>
                        <?php endif; ?>
                        <div class="course-card-content">
                            <span class="badge1">Course: <?= htmlspecialchars($course['category']) ?></span>
                            <span class="badge2">Class: <?= htmlspecialchars($course['class']) ?></span>
                            <div class="course-heading">
                                <h3><?= htmlspecialchars($course['course_name']) ?></h3>
                                <h6 class="py-3 text-muted">From : <?= htmlspecialchars($course['teacher_name']) ?></h6>
                            </div>
                            <div class="card-bottom">
                                <?php if (isset($course['price']) && $course['price'] == 0): ?>
                                    <h2 style="color: green;">Free</h2>
                                <?php else: ?>
                                    <h2>₹ <?= htmlspecialchars($course['price']) ?></h2>
                                <?php endif; ?>
                                <form method="GET" action="?url=">
                                    <input type="hidden" name="url" value="course-details">
                                    <input type="hidden" name="course_id" value="<?= $course['id'] ?? '' ?>">
                                    <button type="submit">Explore</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if ((!isset($_GET['url']) || $_GET['url'] !== 'courses') && count($courses) > 3): ?>
                <div class="col-12 text-center mt-4">
                    <a href="?url=courses" class="btn">View All Courses</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>