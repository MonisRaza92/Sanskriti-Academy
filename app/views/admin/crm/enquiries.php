<?php
$pageTitle = 'Enquiries & Admissions';
$pageSubtitle = 'Manage all website enquiries, Self/Parent registrations, and create Parent + Student login accounts.';
include __DIR__ . '/../layout/header.php';
?>

<?php if (!empty($_SESSION['generated_credentials'])):
    $creds = $_SESSION['generated_credentials'];
    unset($_SESSION['generated_credentials']);
    $shareText = "Welcome to " . setting('institute_name', 'Sanskriti Academy') . "!\nYour portal login credentials:\n";
    foreach ($creds as $cr) {
        $shareText .= "\n[{$cr['type']}] {$cr['name']}\nUsername: {$cr['username']}\nPassword: {$cr['password']}\n";
    }
    $shareText .= "\nLogin here: " . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] . '/?url=login' : '?url=login');
?>
<div class="card p-4" style="background: var(--status-success-bg);">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0" style="color: var(--status-success-text);"><i class="fa-solid fa-key me-2"></i>Accounts Created! Share Credentials</h6>
        <button class="btn btn-sm btn-primary" onclick="navigator.clipboard.writeText(document.getElementById('credCopyBox').value); alert('Credentials copied!');">
            <i class="fa-solid fa-copy me-1"></i> Copy All
        </button>
    </div>
    <textarea id="credCopyBox" class="form-control mb-2" rows="4" readonly><?= e($shareText) ?></textarea>
</div>
<?php endif; ?>

<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2">
            <?php foreach (['all' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'follow_up' => 'Follow Up', 'enrolled' => 'Approved / Enrolled', 'closed' => 'Closed'] as $k => $lbl): ?>
                <a href="?url=adminEnquiries&status=<?= $k ?>" class="btn btn-sm <?= ($statusFilter ?? 'all') === $k ? 'btn-primary' : 'btn-soft' ?>"><?= $lbl ?></a>
            <?php endforeach; ?>
        </div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#directAdmissionModal">
            <i class="fa-solid fa-user-plus me-1"></i> Direct Admission (Create Account)
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>Class / Subjects / Est. Fee</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($enquiries)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No enquiries or registration requests yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($enquiries as $eq):
                $badgeMap = ['new' => 'badge-soft-danger', 'contacted' => 'badge-soft-info', 'follow_up' => 'badge-soft-warning', 'enrolled' => 'badge-soft-success', 'closed' => 'badge-soft-muted'];
                $badge = $badgeMap[$eq['status']] ?? 'badge-soft-muted';
                $cleanPhone = preg_replace('/[^0-9]/', '', $eq['phone']);
                $waPhone = strlen($cleanPhone) === 10 ? '91' . $cleanPhone : $cleanPhone;
                $children = !empty($eq['children_json']) ? json_decode($eq['children_json'], true) : [];
            ?>
                <tr>
                    <td>
                        <span class="badge <?= ($eq['applicant_type'] ?? 'self') === 'parent' ? 'badge-soft-warning' : 'badge-soft-info' ?> mb-1">
                            <?= ($eq['applicant_type'] ?? 'self') === 'parent' ? 'PARENT + CHILD' : 'SELF STUDENT' ?>
                        </span><br>
                        <strong><?= e($eq['name']) ?></strong><br>
                        <a href="tel:<?= e($eq['phone']) ?>" class="small text-decoration-none text-muted"><i class="fa-solid fa-phone me-1"></i><?= e($eq['phone']) ?></a>
                        <?php if ($eq['email']): ?><br><small class="text-muted"><?= e($eq['email']) ?></small><?php endif; ?>
                    </td>
                    <td class="small">
                        <?php if (!empty($children)): ?>
                            <?php foreach ($children as $ch): ?>
                                <div class="mb-1">
                                    <strong><?= e($ch['name']) ?></strong>
                                    <span class="badge badge-soft-muted"><?= e($ch['class_name'] ?? '-') ?></span>
                                    <span class="text-muted"><?= e($ch['subjects'] ?? '') ?></span>
                                </div>
                            <?php endforeach; ?>
                            <?php if ((float)($eq['estimated_fee'] ?? 0) > 0): ?>
                                <span class="badge badge-soft-success">Est. Fee: ₹<?= number_format((float)$eq['estimated_fee'], 0) ?>/mo</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="badge badge-soft-muted"><?= e($eq['class_interested'] ?: 'General') ?></span>
                            <p class="mb-0 mt-1 text-muted"><?= e($eq['message']) ?></p>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?= $badge ?>"><?= strtoupper(str_replace('_', ' ', $eq['status'])) ?></span></td>
                    <td class="text-nowrap">
                        <a href="https://wa.me/<?= e($waPhone) ?>" target="_blank" class="btn btn-sm btn-soft-success me-1" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <?php if ($eq['status'] !== 'enrolled'): ?>
                            <button class="btn btn-sm btn-primary me-1" onclick='openApproveModal(<?= json_encode($eq, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <i class="fa-solid fa-user-plus me-1"></i>Approve & Create Account
                            </button>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-soft me-1" onclick='openLeadModal(<?= json_encode($eq, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=adminDeleteEnquiry" method="POST" class="d-inline" onsubmit="return confirm('Delete this enquiry?')">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$eq['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Lead Status Modal -->
<div class="modal fade" id="leadModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminUpdateEnquiry" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="eq_id">
            <div class="modal-header"><h5 class="modal-title fw-bold">Update Lead: <span id="eq_name"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" id="eq_status" class="form-select">
                        <option value="new">New</option>
                        <option value="contacted">Contacted</option>
                        <option value="follow_up">Follow Up</option>
                        <option value="enrolled">Enrolled</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Follow-Up Date</label><input type="date" name="follow_up_date" id="eq_followup" class="form-control"></div>
                <div class="col-12"><label class="form-label small fw-semibold">Notes</label><textarea name="admin_notes" id="eq_notes" class="form-control" rows="3"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
        </form>
    </div>
</div>

<!-- Approve & Create Parent + Student Accounts Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="?url=adminApproveEnquiry" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="enquiry_id" id="ap_eq_id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Approve Admission & Create Accounts</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="parentSection" class="card-muted p-3 mb-3" style="display:none;">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="create_parent" value="1" id="ap_create_parent" checked>
                        <label class="form-check-label fw-bold small" for="ap_create_parent">Create Parent Portal Account</label>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4"><label class="small fw-semibold">Parent Name</label><input type="text" name="parent_name" id="ap_p_name" class="form-control form-control-sm"></div>
                        <div class="col-md-4"><label class="small fw-semibold">Parent Phone</label><input type="text" name="parent_phone" id="ap_p_phone" class="form-control form-control-sm"></div>
                        <div class="col-md-4"><label class="small fw-semibold">Parent Email</label><input type="email" name="parent_email" id="ap_p_email" class="form-control form-control-sm"></div>
                        <div class="col-md-6"><label class="small fw-semibold">Parent Username (auto if blank)</label><input type="text" name="parent_username" class="form-control form-control-sm" placeholder="Auto-generate"></div>
                        <div class="col-md-6"><label class="small fw-semibold">Parent Password (auto if blank)</label><input type="text" name="parent_password" class="form-control form-control-sm" placeholder="Auto-generate"></div>
                    </div>
                </div>

                <h6 class="fw-bold mb-2">Student Account(s) & Subject-Batch Fee</h6>
                <div id="childrenApproveList"></div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check me-1"></i> Approve, Create Accounts & Generate Fee Invoice</button>
            </div>
        </form>
    </div>
</div>

<!-- Direct Admission Modal (Admin Manually Creates Student / Parent + Child Accounts) -->
<div class="modal fade" id="directAdmissionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="?url=adminDirectAdmission" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title">Direct Admission — Create Student / Parent Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small">Admission Type</label>
                    <select name="admission_type" id="da_type" class="form-select" onchange="toggleDirectParent()">
                        <option value="student">Student Account Only</option>
                        <option value="parent_new">New Parent Account + Student Account</option>
                        <option value="parent_existing">Link Student to Existing Parent</option>
                    </select>
                </div>

                <div id="da_existing_parent" class="card-muted p-3 mb-3" style="display:none;">
                    <label class="form-label small">Select Existing Parent *</label>
                    <select name="existing_parent_id" class="form-select">
                        <option value="">Choose Parent...</option>
                        <?php foreach (($parents ?? []) as $pr): ?>
                            <option value="<?= (int)$pr['id'] ?>"><?= e($pr['name']) ?> (<?= e($pr['number']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="da_new_parent" class="card-muted p-3 mb-3" style="display:none;">
                    <div class="small mb-2 text-muted">Parent Details</div>
                    <div class="row g-2">
                        <div class="col-md-4"><input type="text" name="parent_name" class="form-control" placeholder="Parent Name *"></div>
                        <div class="col-md-4"><input type="text" name="parent_phone" class="form-control" placeholder="Parent Phone *"></div>
                        <div class="col-md-4"><input type="email" name="parent_email" class="form-control" placeholder="Parent Email"></div>
                        <div class="col-md-6"><input type="text" name="parent_username" class="form-control" placeholder="Parent Username (auto if blank)"></div>
                        <div class="col-md-6"><input type="text" name="parent_password" class="form-control" placeholder="Parent Password (auto if blank)"></div>
                    </div>
                </div>

                <div class="card-muted p-3">
                    <div class="small mb-2 text-muted">Student Details & Batches</div>
                    <div class="row g-2">
                        <div class="col-md-6"><input type="text" name="children[0][name]" class="form-control" placeholder="Student Full Name *" required></div>
                        <div class="col-md-6"><input type="text" name="children[0][phone]" class="form-control" placeholder="Student Phone"></div>
                        <div class="col-md-4"><input type="email" name="children[0][email]" class="form-control" placeholder="Student Email"></div>
                        <div class="col-md-4"><input type="date" name="children[0][dob]" class="form-control"></div>
                        <div class="col-md-4">
                            <select name="children[0][class_name]" class="form-select">
                                <option value="">Select Class</option>
                                <?php foreach (($classes ?? []) as $c): ?><option value="<?= e($c['class_name']) ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><input type="text" name="children[0][username]" class="form-control" placeholder="Username (auto if blank)"></div>
                        <div class="col-md-4"><input type="text" name="children[0][password]" class="form-control" placeholder="Password (auto if blank)"></div>
                        <div class="col-md-4"><input type="number" step="0.01" name="children[0][discount]" class="form-control" placeholder="Fee Discount (₹)" value="0"></div>
                        <div class="col-12 mt-2">
                            <label class="small d-block mb-1">Assign Subject-Batches (Auto-calculates Fee Invoice):</label>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach (($batches ?? []) as $b): ?>
                                    <label class="small d-inline-flex align-items-center gap-1 px-3 py-1 bg-white rounded-pill" style="cursor:pointer;">
                                        <input type="checkbox" name="children[0][batch_ids][]" value="<?= (int)$b['id'] ?>">
                                        <span><?= e($b['batch_name']) ?> (₹<?= number_format((float)$b['monthly_fee'], 0) ?>)</span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Create Account & Generate Fee Invoice</button></div>
        </form>
    </div>
</div>

<script>
function toggleDirectParent() {
    const t = document.getElementById('da_type').value;
    document.getElementById('da_new_parent').style.display = t === 'parent_new' ? 'block' : 'none';
    document.getElementById('da_existing_parent').style.display = t === 'parent_existing' ? 'block' : 'none';
}
const allActiveBatches = <?= json_encode($batches ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

function openLeadModal(eq) {
    document.getElementById('eq_id').value = eq.id;
    document.getElementById('eq_name').innerText = eq.name;
    document.getElementById('eq_status').value = eq.status;
    document.getElementById('eq_followup').value = eq.follow_up_date || '';
    document.getElementById('eq_notes').value = eq.admin_notes || '';
    new bootstrap.Modal(document.getElementById('leadModal')).show();
}

function openApproveModal(eq) {
    document.getElementById('ap_eq_id').value = eq.id;
    const isParent = eq.applicant_type === 'parent';
    document.getElementById('parentSection').style.display = isParent ? 'block' : 'none';
    document.getElementById('ap_create_parent').checked = isParent;
    document.getElementById('ap_p_name').value = eq.parent_name || '';
    document.getElementById('ap_p_phone').value = eq.parent_phone || eq.phone || '';
    document.getElementById('ap_p_email').value = eq.parent_email || '';

    let children = [];
    try { children = eq.children_json ? JSON.parse(eq.children_json) : []; } catch(e) {}
    if (!children.length) {
        children = [{ name: eq.name, phone: eq.phone, email: eq.email, class_name: eq.class_interested || '', subjects: '', batch_ids: [] }];
    }

    const container = document.getElementById('childrenApproveList');
    container.innerHTML = '';
    children.forEach((ch, i) => {
        const selectedBatches = (ch.batch_ids || []).map(Number);
        let batchOptions = allActiveBatches.map(b => {
            const checked = selectedBatches.includes(parseInt(b.id)) ? 'checked' : '';
            return `<label class="small d-inline-flex align-items-center gap-1 px-3 py-1 bg-white rounded-pill me-1 mb-1">
                <input type="checkbox" name="children[${i}][batch_ids][]" value="${b.id}" ${checked}>
                <span>${b.batch_name} (${b.subject} - ₹${b.monthly_fee})</span>
            </label>`;
        }).join('');

        container.innerHTML += `
        <div class="card-muted p-3 mb-3">
            <div class="row g-2">
                <div class="col-md-4"><label class="small fw-semibold">Student Name *</label><input type="text" name="children[${i}][name]" class="form-control form-control-sm" value="${ch.name || ''}" required></div>
                <div class="col-md-4"><label class="small fw-semibold">Class</label><input type="text" name="children[${i}][class_name]" class="form-control form-control-sm" value="${ch.class_name || ''}"></div>
                <div class="col-md-4"><label class="small fw-semibold">Discount (₹)</label><input type="number" step="0.01" name="children[${i}][discount]" class="form-control form-control-sm" value="0"></div>
                <div class="col-md-6"><label class="small fw-semibold">Student Username (auto if blank)</label><input type="text" name="children[${i}][username]" class="form-control form-control-sm" placeholder="Auto-generate e.g. STU-..."></div>
                <div class="col-md-6"><label class="small fw-semibold">Student Password (auto if blank)</label><input type="text" name="children[${i}][password]" class="form-control form-control-sm" placeholder="Auto-generate"></div>
                <input type="hidden" name="children[${i}][subjects]" value="${ch.subjects || ''}">
                <input type="hidden" name="children[${i}][phone]" value="${ch.phone || eq.phone || ''}">
                <input type="hidden" name="children[${i}][email]" value="${ch.email || ''}">
                <div class="col-12 mt-2">
                    <label class="small fw-semibold d-block mb-1">Enroll in Subject-Batches (Auto-calculates Fee Invoice):</label>
                    <div>${batchOptions || '<span class="text-muted small">No active batches created yet.</span>'}</div>
                </div>
            </div>
        </div>`;
    });

    new bootstrap.Modal(document.getElementById('approveModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
