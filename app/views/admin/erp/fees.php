<?php
$pageTitle = 'Batch-Based Fee Management & Reminders';
$pageSubtitle = 'Fees are auto-calculated from enrolled batches. Unpaid previous months carry forward automatically.';
include __DIR__ . '/../layout/header.php';
?>

<?php if (!empty($_SESSION['whatsapp_redirect'])): $waUrl = $_SESSION['whatsapp_redirect']; unset($_SESSION['whatsapp_redirect']); ?>
<div class="alert alert-info d-flex justify-content-between align-items-center">
    <span>WhatsApp reminder ready! Click to send directly on WhatsApp:</span>
    <a href="<?= e($waUrl) ?>" target="_blank" class="btn btn-soft-success btn-sm"><i class="fab fa-whatsapp me-1"></i> Open WhatsApp</a>
</div>
<?php endif; ?>

<!-- KPI Cards -->
<div class="row g-3">
    <div class="col-md-4">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Total Fee Collected</div>
                <div class="kpi-value" style="color: var(--status-success-text);">₹<?= number_format($stats['total_collected'], 2) ?></div>
            </div>
            <div class="kpi-icon" style="background: var(--status-success-bg); color: var(--status-success-text);"><i class="fa-solid fa-circle-check"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Total Pending / Due</div>
                <div class="kpi-value" style="color: var(--status-warning-text);">₹<?= number_format($stats['total_due'], 2) ?></div>
            </div>
            <div class="kpi-icon" style="background: var(--status-warning-bg); color: var(--status-warning-text);"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Overdue Invoices</div>
                <div class="kpi-value" style="color: var(--status-danger-text);"><?= (int)$stats['overdue_invoices'] ?></div>
            </div>
            <div class="kpi-icon" style="background: var(--status-danger-bg); color: var(--status-danger-text);"><i class="fa-solid fa-bell"></i></div>
        </div>
    </div>
</div>

<!-- Action Bar + Tabs -->
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <ul class="nav nav-tabs">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#fee-due-students" type="button">Due Students & Reminders (<?= count($studentsWithDue ?? []) ?>)</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#fee-invoices" type="button">All Monthly Invoices</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#fee-tx" type="button">Payment Receipts</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#fee-rem" type="button">Reminder Logs</button></li>
        </ul>
        <div class="d-flex flex-wrap gap-2">
            <form action="?url=adminSyncMonthlyFees" method="POST" class="d-inline">
                <?= Security::csrfField() ?>
                <input type="hidden" name="billing_month" value="<?= date('Y-m') ?>">
                <button type="submit" class="btn btn-soft btn-sm"><i class="fa-solid fa-arrows-rotate me-1"></i> Sync <?= date('M Y') ?> Batch Fees</button>
            </form>
            <form action="?url=adminBulkEmailReminders" method="POST" class="d-inline" onsubmit="return confirm('Send email fee reminders to all students/parents with pending dues?')">
                <?= Security::csrfField() ?>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-envelope me-1"></i> Email All Due</button>
            </form>
        </div>
    </div>

    <div class="tab-content">
        <!-- Due Students & Smart Reminders Tab -->
        <div class="tab-pane fade show active" id="fee-due-students">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr><th>Student & Parent</th><th>Enrolled Batches</th><th>Total Due</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($studentsWithDue)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">All enrolled students are cleared!</td></tr>
                    <?php endif; ?>
                    <?php foreach ($studentsWithDue as $st):
                        $phone = preg_replace('/[^0-9]/', '', $st['parent_phone'] ?: $st['number']);
                        $waPhone = strlen($phone) === 10 ? '91' . $phone : $phone;
                        $waLink = 'https://wa.me/' . $waPhone . '?text=' . rawurlencode($st['reminder_text']);
                    ?>
                        <tr>
                            <td>
                                <div><?= e($st['name']) ?></div>
                                <small class="text-muted"><?= e($st['parent_name'] ? 'Parent: ' . $st['parent_name'] . ' • ' : '') ?><?= e($st['parent_phone'] ?: $st['number']) ?></small>
                            </td>
                            <td class="small text-muted"><?= e($st['batch_names_text'] ?: '-') ?></td>
                            <td style="color:var(--status-danger-text);">₹<?= number_format((float)$st['total_due'], 0) ?></td>
                            <td>
                                <?php if ($st['overdue_count'] > 0): ?>
                                    <span class="badge badge-soft-danger">Late <?= (int)$st['max_days_late'] ?>d (<?= (int)$st['overdue_count'] ?> mo)</span>
                                <?php else: ?>
                                    <span class="badge badge-soft-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-nowrap">
                                <button class="btn btn-sm btn-primary me-1" onclick='openStudentPayModal(<?= json_encode(["id" => $st["id"], "name" => $st["name"], "due" => $st["total_due"]], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Collect / Partial</button>
                                <a href="<?= e($waLink) ?>" target="_blank" class="btn btn-sm btn-soft-success me-1" title="Manual WhatsApp Reminder"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
                                <button class="btn btn-sm btn-soft-warning" onclick='openSmartReminderModal(<?= json_encode(["id" => $st["id"], "name" => $st["name"], "email" => $st["parent_email"] ?: $st["email"], "phone" => $phone, "text" => $st["reminder_text"]], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-envelope"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Invoices Tab -->
        <div class="tab-pane fade" id="fee-invoices">
            <div class="mb-3 d-flex flex-wrap gap-2">
                <?php foreach (['all' => 'All', 'pending' => 'Pending', 'partial' => 'Partial', 'overdue' => 'Overdue', 'paid' => 'Paid'] as $k => $lbl): ?>
                    <a href="?url=adminFees&status=<?= $k ?>" class="btn btn-sm <?= ($statusFilter ?? 'all') === $k ? 'btn-primary' : 'btn-soft' ?>"><?= $lbl ?></a>
                <?php endforeach; ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Invoice</th><th>Student</th><th>Net / Paid / Due</th><th>Due Date</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($invoices as $inv):
                        $stBadge = ['paid' => 'badge-soft-success', 'partial' => 'badge-soft-info', 'pending' => 'badge-soft-warning', 'overdue' => 'badge-soft-danger'][$inv['status']] ?? 'badge-soft-muted';
                    ?>
                        <tr>
                            <td><div class="small"><?= e($inv['invoice_no']) ?></div><small class="text-muted"><?= e($inv['title']) ?></small></td>
                            <td class="small"><div><?= e($inv['student_name']) ?></div><span class="text-muted"><?= e($inv['student_phone']) ?></span></td>
                            <td class="small">₹<?= number_format((float)$inv['total_amount'] - (float)$inv['discount'], 0) ?> / <span style="color:var(--status-success-text);">₹<?= number_format((float)$inv['paid_amount'], 0) ?></span> / <span style="color:var(--status-danger-text);">₹<?= number_format((float)$inv['due_amount'], 0) ?></span></td>
                            <td class="small text-muted"><?= e($inv['due_date']) ?></td>
                            <td><span class="badge <?= $stBadge ?>"><?= strtoupper($inv['status']) ?></span></td>
                            <td class="text-nowrap">
                                <?php if ((float)$inv['due_amount'] > 0): ?>
                                    <button class="btn btn-sm btn-soft-success" onclick='openPayModal(<?= json_encode($inv, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Pay / Partial</button>
                                <?php else: ?>
                                    <span class="badge badge-soft-success">Settled</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Transactions Tab -->
        <div class="tab-pane fade" id="fee-tx">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Receipt No</th><th>Invoice</th><th>Student</th><th>Amount</th><th>Mode</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td><?= e($tx['receipt_no']) ?></td>
                            <td class="small"><?= e($tx['invoice_no']) ?></td>
                            <td><?= e($tx['student_name']) ?></td>
                            <td style="color:var(--status-success-text);">₹<?= number_format((float)$tx['amount'], 2) ?></td>
                            <td><span class="badge badge-soft-muted"><?= strtoupper($tx['payment_mode']) ?></span></td>
                            <td class="small text-muted"><?= e($tx['paid_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reminders Tab -->
        <div class="tab-pane fade" id="fee-rem">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Sent At</th><th>Student</th><th>Channel</th><th>Message</th></tr></thead>
                    <tbody>
                    <?php foreach ($reminders as $rem): ?>
                        <tr>
                            <td class="small text-nowrap text-muted"><?= e($rem['sent_at']) ?></td>
                            <td><?= e($rem['student_name']) ?></td>
                            <td><span class="badge badge-soft-info"><?= strtoupper($rem['channel']) ?></span></td>
                            <td class="small text-muted"><?= nl2br(e($rem['message'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Collect Student Payment Modal (Full/Partial across months) -->
<div class="modal fade" id="studentPayModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminRecordStudentPayment" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="user_id" id="sp_user_id">
            <input type="hidden" name="redirect_to" value="adminFees">
            <div class="modal-header"><h5 class="modal-title">Collect Fee: <span id="sp_name"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12 small text-muted">Total Pending Due: ₹<span id="sp_due_lbl">0</span> (Full or Partial allowed)</div>
                <div class="col-md-6"><label class="form-label small">Amount Paying Now (₹) *</label><input type="number" step="0.01" name="amount" id="sp_amount" class="form-control" required></div>
                <div class="col-md-6">
                    <label class="form-label small">Payment Mode</label>
                    <select name="payment_mode" class="form-select"><option value="cash">Cash</option><option value="upi">UPI / QR</option><option value="bank_transfer">Bank Transfer</option><option value="card">Card</option></select>
                </div>
                <div class="col-12"><label class="form-label small">Reference / UTR No</label><input type="text" name="reference_no" class="form-control"></div>
                <div class="col-12"><label class="form-label small">Remarks</label><input type="text" name="remarks" class="form-control"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Record Payment</button></div>
        </form>
    </div>
</div>

<!-- Single Invoice Pay Modal -->
<div class="modal fade" id="payModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminRecordPayment" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="invoice_id" id="pay_inv_id">
            <div class="modal-header"><h5 class="modal-title">Collect Invoice: <span id="pay_inv_no"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6"><label class="form-label small">Amount (₹) *</label><input type="number" step="0.01" name="amount" id="pay_amount" class="form-control" required></div>
                <div class="col-md-6">
                    <label class="form-label small">Mode</label>
                    <select name="payment_mode" class="form-select"><option value="cash">Cash</option><option value="upi">UPI / QR</option><option value="bank_transfer">Bank Transfer</option></select>
                </div>
                <div class="col-12"><label class="form-label small">Reference No</label><input type="text" name="reference_no" class="form-control"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Record Payment</button></div>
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
            <input type="hidden" name="redirect_to" value="adminFees">
            <div class="modal-header"><h5 class="modal-title">Send Fee Reminder: <span id="sr_name"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12">
                    <label class="form-label small">Channel</label>
                    <select name="channel" class="form-select"><option value="email">Email (Auto-send + Log)</option><option value="whatsapp">WhatsApp (Open Chat + Log)</option></select>
                </div>
                <div class="col-12"><label class="form-label small">Auto-Generated Message</label><textarea name="message" id="sr_text" class="form-control" rows="7" required></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Send Reminder</button></div>
        </form>
    </div>
</div>

<script>
function openStudentPayModal(st) {
    document.getElementById('sp_user_id').value = st.id;
    document.getElementById('sp_name').innerText = st.name;
    document.getElementById('sp_due_lbl').innerText = st.due;
    document.getElementById('sp_amount').value = st.due;
    new bootstrap.Modal(document.getElementById('studentPayModal')).show();
}
function openPayModal(inv) {
    document.getElementById('pay_inv_id').value = inv.id;
    document.getElementById('pay_inv_no').innerText = inv.invoice_no;
    document.getElementById('pay_amount').value = inv.due_amount;
    new bootstrap.Modal(document.getElementById('payModal')).show();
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
