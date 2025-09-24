<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $course['description'] ?? 'Course details page' ?>">
    <?php include __DIR__ . '/partials/header-links.php'; ?>
    <title><?= $course['course_name'] ?? 'Course Details' ?></title>
    <script src="https://mercury.phonepe.com/web/bundle/checkout.js"></script>
</head>

<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    <div class="d-lg-none">
        <?php include __DIR__ . '/admin/admin-partials/admin-sidebar.php'; ?>
    </div>
    <div class="container mt-5 pt-4">
        <div class="course-details">
            <?php if (isset($course['file_type']) && $course['file_type'] === 'pdf'): ?>
                <?php if (!empty($course['thumbnail'])): ?>
                    <img class="rounded img-fluid mb-4" src="<?php echo (htmlspecialchars($course['thumbnail'])); ?>" alt="Course Thumbnail" class="img-fluid course-thumbnail">
                <?php endif; ?>
            <?php else: ?>
                <?php if (isset($course['file_type']) && $course['file_type'] === 'video'): ?>
                    <video class="rounded img-fluid mb-4" controls width="100%" height="auto">
                        <source src="<?php echo (htmlspecialchars($course['file_path'])); ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                <?php endif; ?>
            <?php endif; ?>
            <h1 class="text-uppercase mb-3"><?= $course['course_name'] ?? 'Course Details' ?></h1>
            <div class="d-flex column-gap-3 align-items-center flex-wrap mb-3">
                <p class="badge bg-primary-subtle text-primary"><i class="fa-solid fa-book me-2"></i> <strong>Class:</strong> <?= $course['class'] ?? 'N/A' ?></p>
                <p class="badge bg-success-subtle text-success"><i class="fa-solid fa-folder me-2"></i> <strong>Category:</strong> <?= $course['category'] ?? 'N/A' ?></p>
                <p class="badge bg-danger-subtle text-danger"><i class="fa-solid fa-person me-2"></i> <strong>Teacher:</strong> <?= $course['teacher_name'] ?? 'N/A' ?></p>
            </div>
            <?php if (isset($course['price']) && $course['price'] == 0): ?>
                <?php if (isset($course['file_type']) && $course['file_type'] === 'pdf'): ?>
                    <button id="downloadBtn" onclick="handleDownload(event, '<?= $course['file_path'] ?? '#' ?>')" type="button" class="btn btn-success w-100 fs-4 mb-4">Free</button>
                    <script>
                        function handleDownload(e, filePath) {
                            e.preventDefault();
                            const btn = document.getElementById('downloadBtn');
                            btn.disabled = true;
                            btn.textContent = 'Downloading...';
                            // Start download
                            const link = document.createElement('a');
                            link.href = filePath;
                            link.download = '';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            // Change button text after short delay
                            setTimeout(() => {
                                btn.textContent = 'Download Completed';
                                btn.disabled = false;
                            }, 1500);
                        }
                    </script>
                <?php endif; ?>
            <?php else: ?>
                <form action="buy-course" method="POST">
                    <input type="hidden" name="course_id" value="<?= $course['id'] ?? '' ?>">
                    <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?? '' ?>">
                    <input type="hidden" name="user_name" value="<?= $_SESSION['name'] ?? '' ?>">
                    <input type="hidden" name="course_name" value="<?= htmlspecialchars($course['course_name'] ?? '') ?>">
                    <input type="hidden" name="price" value="<?= $course['price'] ?? 'N/A' ?>">
                    <button id="payButton" type="submit" class="btn btn-primary w-100 fs-4 mb-4">₹<?= $course['price'] ?? 'N/A' ?> BUY NOW</button>
                </form>
            <?php endif; ?>
            <p><?= $course['description'] ?? 'No description available.' ?></p>
            <!-- Course Details Section -->

            <?php if ($nextCourse): ?>
                <div class="next-course-box mt-4 p-3 border rounded bg-light d-flex gap-3">
                    <img src="<?= $nextCourse['thumbnail'] ?>" alt="" class="img-fluid" style="width:40%">
                    <div>
                        <h5><?= htmlspecialchars($nextCourse['course_name']) ?></h5>
                        <p class="d-none d-md-block d-lg-block"><?= substr($nextCourse['description'], 0, 100) ?>...</p>
                        <a href="?url=course-details&course_id=<?= $nextCourse['id'] ?>" class="btn btn-primary">Go to Next Course</a>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
    <style>
        .course-details {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .course-details img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .course-details h1 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .course-details p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
    </style>


    <?php include __DIR__ . '/partials/FAQ.php'; ?>
    <?php include __DIR__ . '/partials/footer.php'; ?>



    <?php include __DIR__ . '/partials/footer-links.php'; ?>
</body>

</html>