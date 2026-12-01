<?php
if (isset($_SESSION['user_id'])) {
  $r = $_SESSION['role'] ?? 'user';
  header("Location: ?url=" . ($r === 'admin' ? 'admin' : ($r === 'parent' ? 'parent' : 'student')));
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include __DIR__ . '/../partials/header-links.php'; ?>
  <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
  <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
  <title>Login / Admission Enquiry — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern" style="background: var(--surface-bg);">
  <?php include __DIR__ . '/../landing/sections/navbar.php'; ?>

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-7 col-md-9">
        <div class="card p-4 p-md-5">
          <div class="d-flex gap-2 mb-4 justify-content-center">
            <button type="button" id="tabLoginBtn" onclick="showForm('login')" class="btn btn-primary">Login</button>
            <button type="button" id="tabSignupBtn" onclick="showForm('signup')" class="btn btn-soft">Admission / Register Enquiry</button>
          </div>

          <!-- LOGIN FORM -->
          <form id="loginForm" method="POST" action="?url=loginSubmit">
            <div class="text-center mb-4">
              <h4 class="fw-bold mb-1">Portal Login</h4>
              <p class="text-muted small mb-0">Login with your Username, Email, or Phone Number</p>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Username / Email / Phone</label>
              <input type="text" name="email" class="form-control" placeholder="e.g. STU-XXXX or email or phone" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <a href="?url=reset-password" class="small text-decoration-none" style="color: var(--brand-primary);">Forgot Password?</a>
            </div>
            <div id="errorMsg" class="text-danger small fw-semibold mb-3"></div>
            <button type="submit" class="btn btn-primary w-100">Login to Portal</button>
          </form>

          <!-- UNIFIED SELF / PARENT ADMISSION ENQUIRY FORM -->
          <form id="signupForm" method="POST" action="?url=signupSubmit" style="display:none;">
            <div class="text-center mb-4">
              <h4 class="fw-bold mb-1">Admission & Registration Enquiry</h4>
              <p class="text-muted small mb-0">Select who you are registering for. Our team will verify and issue your portal login credentials.</p>
            </div>

            <!-- Applicant Type Switcher -->
            <div class="card-muted p-3 mb-4">
              <label class="small fw-bold d-block mb-2">Who are you registering for?</label>
              <div class="d-flex flex-wrap gap-2">
                <label class="btn btn-sm btn-primary mb-0" id="lblSelf" style="cursor:pointer;">
                  <input type="radio" name="applicant_type" value="self" checked class="d-none" onchange="toggleApplicantType('self')">
                  <i class="fa-solid fa-user-graduate me-1"></i> Myself (Student)
                </label>
                <label class="btn btn-sm btn-soft mb-0" id="lblParent" style="cursor:pointer;">
                  <input type="radio" name="applicant_type" value="parent" class="d-none" onchange="toggleApplicantType('parent')">
                  <i class="fa-solid fa-user-group me-1"></i> My Child (Parent / Guardian)
                </label>
              </div>
            </div>

            <!-- SELF STUDENT SECTION -->
            <div id="selfSection">
              <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label small fw-semibold">First Name *</label><input type="text" name="fname" id="self_fname" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Last Name *</label><input type="text" name="lname" id="self_lname" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Phone Number *</label><input type="tel" name="number" id="self_phone" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Date of Birth</label><input type="date" name="dob" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">City</label><input type="text" name="city" class="form-control"></div>
              </div>

              <input type="hidden" name="class" id="selfClassName">
              <input type="hidden" name="estimated_fee" id="selfEstFee" value="0">

              <div class="mb-3">
                <label class="form-label small fw-semibold">Select Class *</label>
                <select name="class_id" id="selfClassSelect" class="form-select" onchange="renderSelfSubjectsAndBatches()">
                  <option value="">Choose Class...</option>
                  <?php foreach (($classes ?? []) as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" data-name="<?= e($c['class_name']) ?>"><?= e($c['class_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div id="selfSubjectsWrap" class="card-muted p-3 mb-3" style="display:none;">
                <label class="small fw-bold d-block mb-2">Select Subjects:</label>
                <div id="selfSubjectsBox" class="d-flex flex-wrap gap-2 mb-3"></div>
                <label class="small fw-bold d-block mb-2">Select Subject Batches & Timings (Fee attached per batch):</label>
                <div id="selfBatchesBox" class="d-flex flex-column gap-2"></div>
                <div class="mt-3 fw-bold small" style="color: var(--brand-primary);">
                  Estimated Monthly Fee: ₹<span id="selfFeeDisplay">0</span>/month
                </div>
              </div>
            </div>

            <!-- PARENT + MULTI-CHILD SECTION -->
            <div id="parentSection" style="display:none;">
              <div class="card-muted p-3 mb-3">
                <h6 class="fw-bold small mb-2">Parent / Guardian Details</h6>
                <div class="row g-2">
                  <div class="col-md-6"><input type="text" name="parent_name" id="p_name" class="form-control" placeholder="Parent Full Name *"></div>
                  <div class="col-md-6"><input type="tel" name="parent_phone" id="p_phone" class="form-control" placeholder="Parent Phone / WhatsApp *"></div>
                  <div class="col-md-6"><input type="email" name="parent_email" class="form-control" placeholder="Parent Email"></div>
                  <div class="col-md-6">
                    <select name="relation" class="form-select">
                      <option value="Father">Father</option>
                      <option value="Mother">Mother</option>
                      <option value="Guardian">Guardian</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold small mb-0">Child / Student Details</h6>
                <button type="button" class="btn btn-sm btn-soft-primary" onclick="addChildCard()"><i class="fa-solid fa-plus me-1"></i> Add Another Child</button>
              </div>
              <div id="childrenContainer"></div>
            </div>

            <div class="mb-3 mt-2">
              <label class="form-label small fw-semibold">Any Message / Preferred Timing Note</label>
              <textarea name="message" class="form-control" rows="2" placeholder="Optional note for our counsellor..."></textarea>
            </div>

            <div id="signupError" class="text-danger small fw-semibold mb-2"></div>
            <div id="signupSuccess" class="alert alert-success small fw-semibold" style="display:none;"></div>
            <button type="submit" class="btn btn-primary w-100">Submit Admission Enquiry</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/../partials/footer-links.php'; ?>
  <script>
    const allClasses  = <?= json_encode($classes ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const allSubjects = <?= json_encode($subjects ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const allBatches  = <?= json_encode($batches ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let childCounter = 0;

    function showForm(type) {
      const isLogin = type === 'login';
      document.getElementById('loginForm').style.display = isLogin ? 'block' : 'none';
      document.getElementById('signupForm').style.display = isLogin ? 'none' : 'block';
      document.getElementById('tabLoginBtn').className = isLogin ? 'btn btn-primary' : 'btn btn-soft';
      document.getElementById('tabSignupBtn').className = isLogin ? 'btn btn-soft' : 'btn btn-primary';
    }

    if (window.location.search.includes('url=signup')) { showForm('signup'); }

    function toggleApplicantType(type) {
      const isParent = type === 'parent';
      document.getElementById('selfSection').style.display = isParent ? 'none' : 'block';
      document.getElementById('parentSection').style.display = isParent ? 'block' : 'none';
      document.getElementById('lblSelf').className = isParent ? 'btn btn-sm btn-soft mb-0' : 'btn btn-sm btn-primary mb-0';
      document.getElementById('lblParent').className = isParent ? 'btn btn-sm btn-primary mb-0' : 'btn btn-sm btn-soft mb-0';

      document.getElementById('self_fname').required = !isParent;
      document.getElementById('self_lname').required = !isParent;
      document.getElementById('self_phone').required = !isParent;
      document.getElementById('p_name').required = isParent;
      document.getElementById('p_phone').required = isParent;

      if (isParent && document.getElementById('childrenContainer').children.length === 0) {
        addChildCard();
      }
    }

    function renderSelfSubjectsAndBatches() {
      const sel = document.getElementById('selfClassSelect');
      const classId = parseInt(sel.value || 0);
      const opt = sel.options[sel.selectedIndex];
      document.getElementById('selfClassName').value = opt ? (opt.getAttribute('data-name') || '') : '';

      const wrap = document.getElementById('selfSubjectsWrap');
      const subBox = document.getElementById('selfSubjectsBox');
      const batBox = document.getElementById('selfBatchesBox');
      subBox.innerHTML = '';
      batBox.innerHTML = '';

      if (!classId) { wrap.style.display = 'none'; return; }
      wrap.style.display = 'block';

      allSubjects.filter(s => parseInt(s.class_id) === classId).forEach(s => {
        subBox.innerHTML += `<label class="small d-inline-flex align-items-center gap-1 px-3 py-1 bg-white rounded-pill" style="cursor:pointer;">
          <input type="checkbox" name="subjects[]" value="${s.subject_name}"> <span>${s.subject_name}</span>
        </label>`;
      });

      const classBatches = allBatches.filter(b => parseInt(b.class_id || 0) === classId);
      if (!classBatches.length) {
        batBox.innerHTML = '<span class="text-muted small">No batches scheduled yet for this class.</span>';
      } else {
        classBatches.forEach(b => {
          batBox.innerHTML += `<label class="small d-flex justify-content-between align-items-center px-3 py-2 bg-white rounded-pill" style="cursor:pointer;">
            <span><input type="checkbox" name="batch_ids[]" value="${b.id}" data-fee="${b.monthly_fee}" onchange="calcSelfFee()"> <strong>${b.batch_name}</strong> (${b.subject || ''} • ${b.timing || ''})</span>
            <span class="badge badge-soft-success">₹${b.monthly_fee}/mo</span>
          </label>`;
        });
      }
      calcSelfFee();
    }

    function calcSelfFee() {
      let total = 0;
      document.querySelectorAll('#selfBatchesBox input[type="checkbox"]:checked').forEach(cb => {
        total += parseFloat(cb.getAttribute('data-fee') || 0);
      });
      document.getElementById('selfFeeDisplay').innerText = total;
      document.getElementById('selfEstFee').value = total;
    }

    function addChildCard() {
      const idx = childCounter++;
      const classOpts = allClasses.map(c => `<option value="${c.id}" data-name="${c.class_name}">${c.class_name}</option>`).join('');
      const html = `
        <div class="card-muted p-3 mb-3" id="childCard_${idx}">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <strong class="small">Child #${idx + 1}</strong>
            ${idx > 0 ? `<button type="button" class="btn btn-sm btn-soft-danger" onclick="document.getElementById('childCard_${idx}').remove()">Remove</button>` : ''}
          </div>
          <div class="row g-2">
            <div class="col-md-6"><input type="text" name="children[${idx}][name]" class="form-control" placeholder="Child Full Name *" required></div>
            <div class="col-md-6"><input type="date" name="children[${idx}][dob]" class="form-control"></div>
            <div class="col-12">
              <input type="hidden" name="children[${idx}][class_name]" id="childClassName_${idx}">
              <input type="hidden" name="children[${idx}][estimated_fee]" id="childEstFee_${idx}" value="0">
              <select name="children[${idx}][class_id]" id="childClassSel_${idx}" class="form-select" onchange="renderChildBatches(${idx})">
                <option value="">Select Child's Class *</option>${classOpts}
              </select>
            </div>
            <div class="col-12" id="childBatchesWrap_${idx}" style="display:none;">
              <div id="childSubjectsBox_${idx}" class="d-flex flex-wrap gap-2 mb-2"></div>
              <div id="childBatchesBox_${idx}" class="d-flex flex-column gap-2"></div>
              <div class="mt-2 small fw-bold" style="color:var(--brand-primary);">Estimated Fee: ₹<span id="childFeeDisp_${idx}">0</span>/mo</div>
            </div>
          </div>
        </div>`;
      document.getElementById('childrenContainer').insertAdjacentHTML('beforeend', html);
    }

    function renderChildBatches(idx) {
      const sel = document.getElementById(`childClassSel_${idx}`);
      const classId = parseInt(sel.value || 0);
      const opt = sel.options[sel.selectedIndex];
      document.getElementById(`childClassName_${idx}`).value = opt ? (opt.getAttribute('data-name') || '') : '';

      const wrap = document.getElementById(`childBatchesWrap_${idx}`);
      const subBox = document.getElementById(`childSubjectsBox_${idx}`);
      const batBox = document.getElementById(`childBatchesBox_${idx}`);
      subBox.innerHTML = '';
      batBox.innerHTML = '';
      if (!classId) { wrap.style.display = 'none'; return; }
      wrap.style.display = 'block';

      allSubjects.filter(s => parseInt(s.class_id) === classId).forEach(s => {
        subBox.innerHTML += `<label class="small d-inline-flex align-items-center gap-1 px-3 py-1 bg-white rounded-pill">
          <input type="checkbox" name="children[${idx}][subjects][]" value="${s.subject_name}"> <span>${s.subject_name}</span>
        </label>`;
      });
      allBatches.filter(b => parseInt(b.class_id || 0) === classId).forEach(b => {
        batBox.innerHTML += `<label class="small d-flex justify-content-between align-items-center px-3 py-2 bg-white rounded-pill">
          <span><input type="checkbox" name="children[${idx}][batch_ids][]" value="${b.id}" data-fee="${b.monthly_fee}" onchange="calcChildFee(${idx})"> <strong>${b.batch_name}</strong> (${b.subject || ''} • ${b.timing || ''})</span>
          <span class="badge badge-soft-success">₹${b.monthly_fee}/mo</span>
        </label>`;
      });
      calcChildFee(idx);
    }

    function calcChildFee(idx) {
      let total = 0;
      document.querySelectorAll(`#childBatchesBox_${idx} input[type="checkbox"]:checked`).forEach(cb => {
        total += parseFloat(cb.getAttribute('data-fee') || 0);
      });
      document.getElementById(`childFeeDisp_${idx}`).innerText = total;
      document.getElementById(`childEstFee_${idx}`).value = total;
    }

    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();
      fetch('?url=loginSubmit', { method: 'POST', body: new FormData(e.target) })
        .then(r => r.text())
        .then(data => {
          const res = data.trim();
          if (res === 'admin') window.location.href = '?url=admin';
          else if (res === 'parent') window.location.href = '?url=parent';
          else if (res === 'student' || res === 'success') window.location.href = '?url=student';
          else document.getElementById('errorMsg').innerText = res;
        });
    });

    document.getElementById('signupForm').addEventListener('submit', function(e) {
      e.preventDefault();
      document.getElementById('signupError').innerText = '';
      document.getElementById('signupSuccess').style.display = 'none';
      fetch('?url=signupSubmit', { method: 'POST', body: new FormData(e.target) })
        .then(r => r.text())
        .then(data => {
          const res = data.trim();
          if (res === 'pending_approval') {
            const box = document.getElementById('signupSuccess');
            box.innerText = 'Admission enquiry submitted! Our team will contact you shortly and create your Student/Parent login credentials.';
            box.style.display = 'block';
            e.target.reset();
            document.getElementById('selfSubjectsWrap').style.display = 'none';
          } else {
            document.getElementById('signupError').innerText = res;
          }
        });
    });
  </script>
</body>
</html>
