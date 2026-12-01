<?php
$pageTitle = 'Study Notes';
$pageSubtitle = 'Upload and manage downloadable study materials and PDFs.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Uploaded Notes</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addNoteModal">
            <i class="fa-solid fa-plus me-1"></i> Upload Note
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Class & Subject</th>
                    <th>Uploaded</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($notes)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No study notes uploaded yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($notes as $note): ?>
                <tr>
                    <td>
                        <strong><?= e($note['title']) ?></strong><br>
                        <small class="text-muted"><?= e($note['description'] ?? '') ?></small>
                    </td>
                    <td>
                        <span class="badge badge-soft-info"><?= e($note['class'] ?: '-') ?></span>
                        <span class="badge badge-soft-muted"><?= e($note['subject'] ?: '-') ?></span>
                    </td>
                    <td class="small text-muted"><?= date('d M Y', strtotime($note['uploaded_at'])) ?></td>
                    <td class="text-nowrap">
                        <a href="<?= e($note['file']) ?>" target="_blank" class="btn btn-sm btn-soft me-1"><i class="fa-solid fa-download"></i></a>
                        <a href="?url=adminNotesDelete&id=<?= (int)$note['id'] ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this note?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addNoteModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminNotesUpload" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Upload Study Note</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small fw-semibold">Title *</label><input type="text" name="title" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Class</label><input type="text" name="class" class="form-control" placeholder="e.g. Class 12"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Subject</label><input type="text" name="subject" class="form-control" placeholder="e.g. Economics"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">PDF / File *</label><input type="file" name="file" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Thumbnail</label><input type="file" name="thumbnail" class="form-control" accept="image/*"></div>
                <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Upload Note</button></div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
