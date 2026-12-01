<?php
$pageTitle = 'Manage Events & Banners';
$pageSubtitle = 'Add promotional events, workshops, and homepage slider banners.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Events List</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEventModal">
            <i class="fa-solid fa-plus me-1"></i> Add Event
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Banner</th>
                    <th>Event Name</th>
                    <th>Link</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($events)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No events added yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($events as $ev): ?>
                <tr>
                    <td>
                        <?php if (!empty($ev['event_image'])): ?>
                            <img src="<?= e($ev['event_image']) ?>" class="rounded object-fit-cover" style="width:72px;height:42px;border-radius:10px;">
                        <?php else: ?>
                            <span class="badge badge-soft-muted">No Image</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= e($ev['event_name']) ?></strong></td>
                    <td class="small"><a href="<?= e($ev['event_link'] ?: '#') ?>" target="_blank" class="text-decoration-none"><?= e($ev['event_link'] ?: '-') ?></a></td>
                    <td class="text-nowrap">
                        <a href="?url=adminDeleteEvent&id=<?= (int)$ev['id'] ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this event?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminAddEvent" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Add New Event</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small fw-semibold">Event Name *</label><input type="text" name="event_name" class="form-control" required></div>
                <div class="col-12"><label class="form-label small fw-semibold">Event Link</label><input type="text" name="event_link" class="form-control" placeholder="https://..."></div>
                <div class="col-12"><label class="form-label small fw-semibold">Event Banner Image</label><input type="file" name="event_image" class="form-control" accept="image/*"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Event</button></div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
