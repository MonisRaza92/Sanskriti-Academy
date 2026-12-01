<?php
$pageTitle = 'Students & Fee Report';
$pageSubtitle = 'Filter students by class, batch, or fee status; view batch-wise fees, overdue balances, and collect payments.';
include __DIR__ . '/../layout/header.php';
?>

<?php if (!empty($_SESSION['whatsapp_redirect'])): $waUrl = $_SESSION['whatsapp_redirect']; unset($_SESSION['whatsapp_redirect']); ?>
<div class="alert alert-info d-flex justify-content-between align-items-center">
    <span>WhatsApp reminder ready! Click to send directly:</span>
    <a href="<?= e($waUrl) ?>" target="_blank" class="btn btn-soft-success btn-sm"><i class="fab fa-whatsapp me-1"></i> Open WhatsApp</a>
</div>
<?php endif; ?>

<!-- Multi-Filter Bar -->
<div class="card p-4">
    <form method="GET" class="row g-2 align-items-center mb-3">
        <input type="hidden" name="url" value="adminUsers">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Search name, username, phone..." value="<?= e($filters['search'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <select name="class" class="form-select">
                <option value="">All Classes</option>
                <?php foreach (($classes ?? []) as $c): ?>
                    <option value="<?= e($c['class_name']) ?>" <?= ($filters['class'] ?? '') === $c['class_name'] ? 'selected' : '' ?>><?= e($c['class_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="batch_id" class="form-select">
                <option value="">All Batches</option>
                <?php foreach (($batches ?? []) as $b): ?>
                    <option value="<?= (int)$b['id'] ?>" <?= (int)($filters['batch_id'] ?? 0) === (int)$b['id'] ? 'selected' : '' ?>><?= e($b['batch_name']) ?> (<?= e($b['subject']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="fee_status" class="form-select">
                <option value="all" <?= ($filters['fee_status'] ?? 'all') === 'all' ? 'selected' : '' ?>>All Fee Status</option>
                <option value="due" <?= ($filters['fee_status'] ?? '') === 'due' ? 'selected' : '' ?>>Fee Due / Pending</option>
                <option value="overdue" <?= ($filters['fee_status'] ?? '') === 'overdue' ? 'selected' : '' ?>>Late / Overdue</option>
                <option value="paid" <?= ($filters['fee_status'] ?? '') === 'paid' ? 'selected' : '' ?>>Cleared / Paid</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            <a href="?url=adminUsers" class="btn btn-soft">Reset</a>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="small text-muted">Showing <?= count($students) ?> student(s)</span>
        <div class="d-flex gap-2">
            <a href="?url=adminEnquiries" class="btn btn-soft btn-sm"><i class="fa-solid fa-user-plus me-1"></i> Admit New Student</a>
            <a href="?url=export-users-csv" class="btn btn-soft btn-sm"><i class="fa-solid fa-file-csv me-1"></i> Export CSV</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Student & Parent</th>
                    <th>Enrolled Batches (Monthly Fee)</th>
                    <th>Fee Ledger (Billed / Paid / Due)</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($students)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No students match your filters.</td></tr>
            <?php endif; ?>
            <?php foreach ($students as $st):
                $due = (float)$st['total_due'];
                $late = (int)$st['max_days_late'];
                $phone = preg_replace('/[^0-9]/', '', $st['parent_phone'] ?: $st['number']);
                $waPhone = strlen($phone) === 10 ? '91' . $phone : $phone;
                $waLink = 'https://wa.me/' . $waPhone . '?text=' . rawurlencode($st['reminder_text']);
            ?>
                <tr>
                    <td>
                        <div><?= e($st['name']) ?> <span class="badge badge-soft-muted"><?= e($st['username'] ?: 'ID #' . $st['id']) ?></span></div>
                        <small class="text-muted"><?= e($st['number']) ?> • <span class="badge badge-soft-info"><?= e($st['class'] ?: '-') ?></span></small>
                        <?php if (!empty($st['parent_name'])): ?>
                            <br><small class="text-muted"><i class="fa-solid fa-user-group me-1"></i>Parent: <?= e($st['parent_name']) ?> (<?= e($st['parent_phone']) ?>)</small>
                        <?php endif; ?>
                    </td>
                    <td class="small">
                        <?php if (empty($st['batches'])): ?>
                            <span class="text-muted">No active batch</span>
                        <?php else: ?>
                            <?php foreach ($st['batches'] as $bt): ?>
                                <div class="mb-1">
                                    <span class="badge badge-soft-muted"><?= e($bt['batch_name']) ?></span>
                                    <span class="text-muted">₹<?= number_format((float)$bt['monthly_fee'], 0) ?></span>
                                </div>
                            <?php endforeach; ?>
                            <div style="color:var(--brand-primary);">Monthly Rate: ₹<?= number_format((float)$st['monthly_batch_fee'], 0) ?>/mo</div>
                        <?php endif; ?>
                    </td>
                    <td class="small">
                        Billed: ₹<?= number_format((float)$st['total_billed'], 0) ?><br>
                        Paid: <span style="color:var(--status-success-text);">₹<?= number_format((float)$st['total_paid'], 0) ?></span><br>
                        Due: <span style="color:<?= $due > 0 ? 'var(--status-danger-text)' : 'var(--status-success-text)' ?>;">₹<?= number_format($due, 0) ?></span>
                    </td>
                    <td>
                        <?php if ($due <= 0): ?>
                            <span class="badge badge-soft-success">Cleared</span>
                        <?php elseif ($st['overdue_count'] > 0): ?>
                            <span class="badge badge-soft-danger">Late (<?= $late ?>d) • <?= (int)$st['overdue_count'] ?> inv</span>
                        <?php else: ?>
                            <span class="badge badge-soft-warning">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <?php if ($due > 0): ?>
                            <button class="btn btn-sm btn-primary me-1" onclick='openStudentPayModal(<?= json_encode(["id" => $st["id"], "name" => $st["name"], "due" => $due], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="Collect Full/Partial Fee">
                                <i class="fa-solid fa-indian-rupee-sign me-1"></i>Collect
                            </button>
                            <a href="<?= e($waLink) ?>" target="_blank" class="btn btn-sm btn-soft-success me-1" title="Send WhatsApp Reminder">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <button class="btn btn-sm btn-soft-warning me-1" onclick='openSmartReminderModal(<?= json_encode(["id" => $st["id"], "name" => $st["name"], "email" => $st["parent_email"] ?: $st["email"], "phone" => $phone, "text" => $st["reminder_text"]], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="Email / Custom Reminder">
                                <i class="fa-solid fa-envelope"></i>
                            </button>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-soft me-1" onclick='openEditStudentModal(<?= json_encode(["id" => $st["id"], "name" => $st["name"], "username" => $st["username"] ?? "", "email" => $st["email"], "number" => $st["number"], "city" => $st["city"] ?? "", "class" => $st["class"] ?? "", "dob" => $st["dob"] ?? "", "parent_id" => $st["parent_id"] ?? "", "batch_ids" => array_column($st["batches"], "batch_id")], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="Edit Student Details"><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=deleteUser" method="POST" class="d-inline" onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="id" value="<?= (int)$st['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Collect Student Full/Partial Fee Modal -->
<div class="modal fade" id="studentPayModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminRecordStudentPayment" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="user_id" id="sp_user_id">
            <input type="hidden" name="redirect_to" value="adminUsers">
            <div class="modal-header"><h5 class="modal-title">Collect Fee: <span id="sp_name"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12 small text-muted">Total Pending Due: ₹<span id="sp_due_lbl">0</span> (You can enter a partial or full amount)</div>
                <div class="col-md-6"><label class="form-label small">Amount Paying Now (₹) *</label><input type="number" step="0.01" name="amount" id="sp_amount" class="form-control" required></div>
                <div class="col-md-6">
                    <label class="form-label small">Payment Mode</label>
                    <select name="payment_mode" class="form-select">
                        <option value="cash">Cash</option>
                        <option value="upi">UPI / QR</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="card">Card</option>
                        <option value="online">Online</option>
                    </select>
                </div>
                <div class="col-12"><label class="form-label small">Reference / UTR No</label><input type="text" name="reference_no" class="form-control"></div>
                <div class="col-12"><label class="form-label small">Remarks</label><input type="text" name="remarks" class="form-control" placeholder="e.g. Partial payment for Oct"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Mark Collected & Generate Receipt</button></div>
        </form>
    </div>
</div>

<!-- Smart Reminder Modal -->
<div class="modal fade" id="smartRemModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSendFeeReminder" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="invoice_id" value="0">
            <input type="hidden" name="user_id" id="sr_user_id">
            <input type="hidden" name="student_email" id="sr_email">
            <input type="hidden" name="student_phone" id="sr_phone">
            <input type="hidden" name="redirect_to" value="adminUsers">
            <div class="modal-header"><h5 class="modal-title">Send Fee Reminder: <span id="sr_name"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12">
                    <label class="form-label small">Channel</label>
                    <select name="channel" class="form-select">
                        <option value="email">Email (Auto-send + Log)</option>
                        <option value="whatsapp">WhatsApp (Open Chat + Log)</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small">Auto-Generated Message (Editable)</label>
                    <textarea name="message" id="sr_text" class="form-control" rows="7" required></textarea>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Send Reminder</button></div>
        </form>
    </div>
</div>

<!-- Edit Student Details Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="?url=adminUpdateUserFull" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="user_id" id="es_id">
            <input type="hidden" name="redirect_to" value="adminUsers">
            <input type="hidden" name="sync_batches" value="1">
            <div class="modal-header"><h5 class="modal-title">Edit Student Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6"><label class="form-label small">Student Name *</label><input type="text" name="name" id="es_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Username</label><input type="text" name="username" id="es_username" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small">Phone *</label><input type="text" name="number" id="es_number" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Email *</label><input type="email" name="email" id="es_email" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label small">Date of Birth</label><input type="date" name="dob" id="es_dob" class="form-control"></div>
                <div class="col-md-4"><label class="form-label small">City</label><input type="text" name="city" id="es_city" class="form-control"></div>
                <div class="col-md-4">
                    <label class="form-label small">Class</label>
                    <select name="class" id="es_class" class="form-select">
                        <option value="">Select Class</option>
                        <?php foreach (($classes ?? []) as $c): ?><option value="<?= e($c['class_name']) ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Linked Parent (Optional)</label>
                    <select name="parent_id" id="es_parent_id" class="form-select">
                        <option value="">No Parent Linked</option>
                        <?php foreach (($parents ?? []) as $pr): ?><option value="<?= (int)$pr['id'] ?>"><?= e($pr['name']) ?> (<?= e($pr['number']) ?>)</option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label small">New Password (Optional)</label><input type="password" name="password" class="form-control" placeholder="Leave blank to keep"></div>
                <div class="col-12">
                    <label class="form-label small d-block mb-1">Enrolled Subject-Batches:</label>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach (($batches ?? []) as $bt): ?>
                            <label class="small d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill" style="background:var(--surface-muted);cursor:pointer;">
                                <input type="checkbox" name="batch_ids[]" value="<?= (int)$bt['id'] ?>" class="es-batch-cb">
                                <span><?= e($bt['batch_name']) ?> (₹<?= number_format((float)$bt['monthly_fee'], 0) ?>)</span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Student Details</button></div>
        </form>
    </div>
</div>

<script>
function openEditStudentModal(st) {
    document.getElementById('es_id').value = st.id;
    document.getElementById('es_name').value = st.name || '';
    document.getElementById('es_username').value = st.username || '';
    document.getElementById('es_number').value = st.number || '';
    document.getElementById('es_email').value = st.email || '';
    document.getElementById('es_dob').value = st.dob || '';
    document.getElementById('es_city').value = st.city || '';
    document.getElementById('es_class').value = st.class || '';
    document.getElementById('es_parent_id').value = st.parent_id || '';
    const assigned = (st.batch_ids || []).map(Number);
    document.querySelectorAll('.es-batch-cb').forEach(cb => {
        cb.checked = assigned.includes(parseInt(cb.value));
    });
    new bootstrap.Modal(document.getElementById('editStudentModal')).show();
}
function openStudentPayModal(st) {
    document.getElementById('sp_user_id').value = st.id;
    document.getElementById('sp_name').innerText = st.name;
    document.getElementById('sp_due_lbl').innerText = st.due;
    document.getElementById('sp_amount').value = st.due;
    new bootstrap.Modal(document.getElementById('studentPayModal')).show();
}
function openSmartReminderModal(st) {
    document.getElementById('sr_user_id').value = st.id;
    document.getElementById('sr_name').innerText = st.name;
    document.getElementById('sr_email').value = st.email || '';
    document.getElementById('sr_phone').value = st.phone || '';
    document.getElementById('sr_text').value = st.text || '';
    new bootstrap.Modal(document.getElementById('smartRemModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
