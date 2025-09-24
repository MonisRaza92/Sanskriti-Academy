<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ?url=");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <title>Notes Managment</title>
</head>

<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <div class="container-fluid mt-5 pt-4">
        <div class="container p-0">
            <div class="row">
                <div class="col-md-3">
                    <?php include __DIR__ . '/admin-partials/admin-sidebar.php'; ?>
                </div>
                <div class="col-lg-9">
                    <div class="card p-4">
                        <h3 class="mb-4 text-center">Upload File</h3>

                        <form action="?url=adminNotesUpload" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Thumbnail</label>
                                <input type="file" name="thumbnail" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">File</label>
                                <input type="file" name="file" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter file title" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Class</label>
                                <input type="text" name="class" class="form-control" placeholder="Enter Class" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" placeholder="Enter Subject" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
                            </div>

                            <button type="submit" name="upload" class="btn btn-success w-100">Upload</button>
                        </form>

                    </div>
                </div>
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Thumbnail</th>
                                <th>File</th>
                                <th>Title</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Description</th>
                                <th>Uploaded At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($notes)): ?>
                                <?php foreach ($notes as $note): ?>
                                    <tr>
                                        <td><?= $note['id'] ?></td>
                                        <td>
                                            <?php if ($note['thumbnail']): ?>
                                                <img src="<?= $note['thumbnail'] ?>" width="80" class="img-thumbnail">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($note['file']): ?>
                                                <a href="<?= $note['file'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($note['title']) ?></td>
                                        <td><?= htmlspecialchars($note['class']) ?></td>
                                        <td><?= htmlspecialchars($note['subject']) ?></td>
                                        <td><?= htmlspecialchars($note['description']) ?></td>
                                        <td><?= date("d M Y, h:i A", strtotime($note['uploaded_at'])) ?></td>
                                        <td>
                                            <form action="?url=adminNotesDelete" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this note?')">
                                                <input type="hidden" name="id" value="<?= $note['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No notes uploaded yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>



    <?php include __DIR__ . '/../partials/footer-links.php'; ?>

</body>

</html>