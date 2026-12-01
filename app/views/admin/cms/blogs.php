<?php
$pageTitle = 'Manage Blogs';
$pageSubtitle = 'Publish SEO-friendly articles, exam tips, and institute updates.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">All Blog Posts</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBlogModal">
            <i class="fa-solid fa-plus me-1"></i> Write Blog
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title & Slug</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($blogs)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No blog posts yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($blogs as $b): ?>
                <tr>
                    <td>
                        <strong><?= e($b['title']) ?></strong><br>
                        <small class="text-muted">/blog?slug=<?= e($b['slug']) ?></small>
                    </td>
                    <td><span class="badge badge-soft-muted"><?= e($b['category']) ?></span></td>
                    <td>
                        <span class="badge <?= $b['status'] === 'published' ? 'badge-soft-success' : 'badge-soft-warning' ?>">
                            <?= strtoupper(e($b['status'])) ?>
                        </span>
                    </td>
                    <td class="small text-muted"><?= date('d M Y', strtotime($b['created_at'])) ?></td>
                    <td class="text-nowrap">
                        <a href="?url=blog&slug=<?= e($b['slug']) ?>" target="_blank" class="btn btn-sm btn-soft me-1"><i class="fa-solid fa-eye"></i></a>
                        <form action="?url=deleteBlog" method="POST" class="d-inline" onsubmit="return confirm('Delete this blog?')">
                            <input type="hidden" name="blog_id" value="<?= (int)$b['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addBlogModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="?url=handleBlogUpload" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Publish New Blog</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6"><label class="form-label small fw-semibold">Title *</label><input type="text" name="title" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Slug *</label><input type="text" name="slug" class="form-control" placeholder="my-blog-post" required></div>
                <div class="col-md-4"><label class="form-label small fw-semibold">Category *</label><input type="text" name="category" class="form-control" value="Education" required></div>
                <div class="col-md-4"><label class="form-label small fw-semibold">Tags</label><input type="text" name="tags" class="form-control" placeholder="cbse, tips"></div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Featured Image</label><input type="file" name="featured_image" class="form-control" accept="image/*"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Meta Title</label><input type="text" name="meta_title" class="form-control"></div>
                <div class="col-12"><label class="form-label small fw-semibold">Content *</label><textarea name="content" class="form-control" rows="5" required></textarea></div>
                <div class="col-12"><label class="form-label small fw-semibold">Meta Description</label><textarea name="meta_desc" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Publish Blog</button></div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
