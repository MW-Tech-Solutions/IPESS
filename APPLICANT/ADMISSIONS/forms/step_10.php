<?php
require_once 'db.php'; 

$application_id = $_SESSION['application_id'] ?? 0;
$app_current_status = '';
$app_status = '';
$db_app_number = '';
$is_admitted = false;

// ─── Define the 6 canonical stages ───────────────────────────────────────────
$all_stages = [
    'Application Submitted',
    'Documents Verification',
    'Referee Report',
    'Departmental Review',
    'PG Review',
    'Final Decisions',
];

// ─── Helper: Normalise old stage labels to new ones ──────────────────────────
function normalise_stage_label(string $label): string {
    $map = [
        'Documents Verified'  => 'Documents Verification',
        'Referee Reports'     => 'Referee Report',
        'Academic Review'     => 'Departmental Review',
        'Final Decision'      => 'Final Decisions',
    ];
    return $map[$label] ?? $label;
}

// ─── Fetch application base data ─────────────────────────────────────────────
try {
    $stmt = $pdo->prepare("SELECT application_number, status, current_status FROM applications WHERE application_id = ?");
    $stmt->execute([$application_id]);
    $app_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($app_data) {
        $db_app_number     = $app_data['application_number'] ?? '';
        $app_status        = $app_data['status'] ?? '';
        $app_current_status = $app_data['current_status'] ?? '';
    }
} catch (PDOException $e) {}

// ─── Fetch admission_processing letter statuses ───────────────────────────────
$admission_letter_active   = false;
$acceptance_letter_active  = false;
$matric_number             = '';
try {
    $stmt_ap = $pdo->prepare("SELECT admission_letter_status, acceptance_letter_status, matric_number FROM admission_processing WHERE application_id = ? LIMIT 1");
    $stmt_ap->execute([$application_id]);
    $ap_row = $stmt_ap->fetch(PDO::FETCH_ASSOC);
    if ($ap_row) {
        $admission_letter_active  = ($ap_row['admission_letter_status']  === 'Active');
        $acceptance_letter_active = ($ap_row['acceptance_letter_status'] === 'Active');
        $matric_number = $ap_row['matric_number'] ?? '';
    }
} catch (PDOException $e) {}

// ─── Fetch progress rows from DB ─────────────────────────────────────────────
$progress_map = [];
try {
    $stmt_prog = $pdo->prepare("SELECT stage, stage_status, stage_updated_at FROM application_progress WHERE application_id = ?");
    $stmt_prog->execute([$application_id]);
    foreach ($stmt_prog->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $normalised_stage = normalise_stage_label($row['stage']);
        $progress_map[$normalised_stage] = [
            'status' => $row['stage_status'],
            'date'   => $row['stage_updated_at'],
        ];
    }
} catch (PDOException $e) {}

// ─── Fallback: calculate statuses from application fields ────────────────────

// "Application Submitted"
$submission_ok = ($app_status !== '' && strtolower($app_status) !== 'draft' && strtolower($app_status) !== 'pending' && $db_app_number !== '');

// "Documents Verification"
$doc_total    = 0;
$doc_verified = 0;
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE application_id = ?");
    $stmt->execute([$application_id]);
    $doc_total = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM documents d JOIN document_verification dv ON dv.upload_id = d.doc_id WHERE d.application_id = ? AND dv.verification_status = 'Verified'");
    $stmt->execute([$application_id]);
    $doc_verified = (int) $stmt->fetchColumn();
} catch (PDOException $e) {}
$docs_ok = ($doc_total > 0 && $doc_verified >= $doc_total);

// "Referee Report"
$ref_raw = null;
try {
    $stmt = $pdo->prepare("SELECT verified_status FROM referee_uploads WHERE application_id = ? ORDER BY submitted_at DESC LIMIT 1");
    $stmt->execute([$application_id]);
    $ref_raw = $stmt->fetchColumn();
} catch (PDOException $e) {}
$referee_ok = ($ref_raw === 'Verified');

// Departmental Review fallback code
$fallback_dept = 'PENDING';
if (in_array($app_current_status, ['ASSIGNED_TO_DEPARTMENT', 'UNDER_DEPT_REVIEW', 'HOD_VERIFIED', 'COLLEGE_PENDING', 'APPROVED_BY_POSTGRADUATE_SCHOOL', 'REJECTED_BY_POSTGRADUATE_SCHOOL', 'DEPT_APPROVED', 'REVIEWER_ASSIGNED', 'UNDER_REVIEWER_REVIEW', 'REVIEWER_APPROVED', 'REVIEWER_REJECTED', 'ADMIN_FINAL_REVIEW', 'ADMISSION_APPROVED', 'ADMISSION_REJECTED', 'SUBMITTED'], true)) {
    $fallback_dept = 'IN PROGRESS';
}
if (in_array($app_current_status, ['COLLEGE_PENDING', 'APPROVED_BY_POSTGRADUATE_SCHOOL', 'REJECTED_BY_POSTGRADUATE_SCHOOL', 'DEPT_APPROVED', 'REVIEWER_APPROVED', 'ADMIN_FINAL_REVIEW', 'ADMISSION_APPROVED', 'ADMISSION_REJECTED'], true)) {
    $fallback_dept = 'COMPLETED';
}

// PG Review fallback code
$fallback_pg = 'PENDING';
if (in_array($app_current_status, ['COLLEGE_PENDING', 'APPROVED_BY_POSTGRADUATE_SCHOOL', 'REJECTED_BY_POSTGRADUATE_SCHOOL', 'DEPT_APPROVED', 'REVIEWER_ASSIGNED', 'UNDER_REVIEWER_REVIEW', 'REVIEWER_APPROVED', 'REVIEWER_REJECTED', 'ADMIN_FINAL_REVIEW', 'ADMISSION_APPROVED', 'ADMISSION_REJECTED'], true)) {
    $fallback_pg = 'IN PROGRESS';
}
if (in_array($app_current_status, ['APPROVED_BY_POSTGRADUATE_SCHOOL', 'REJECTED_BY_POSTGRADUATE_SCHOOL', 'REVIEWER_APPROVED', 'ADMIN_FINAL_REVIEW', 'ADMISSION_APPROVED', 'ADMISSION_REJECTED'], true)) {
    $fallback_pg = 'COMPLETED';
}

// ─── Build final stage progress array ────────────────────────────────────────
// Priority: DB row > calculated fallback
function resolve_stage_status(string $stage, array $progress_map, string $fallback_code): array {
    if (isset($progress_map[$stage])) {
        $db_status = $progress_map[$stage]['status'];
        // Map DB enum values to display codes
        if ($db_status === 'Completed' || $db_status === 'COMPLETED' || $db_status === 'APPROVED') return ['code' => 'COMPLETED', 'date' => $progress_map[$stage]['date']];
        if ($db_status === 'In Progress' || $db_status === 'IN_PROGRESS') return ['code' => 'IN PROGRESS', 'date' => $progress_map[$stage]['date']];
        return ['code' => 'PENDING', 'date' => null];
    }
    return ['code' => $fallback_code, 'date' => null];
}

$is_admitted_status = (stripos($app_status, 'admit') !== false || $app_current_status === 'ADMISSION_APPROVED');
$is_rejected_status = (stripos($app_status, 'reject') !== false || $app_current_status === 'ADMISSION_REJECTED');
$is_admitted = $is_admitted_status;

// Check if final decision has been overridden in progress_map with Approved/Rejected values
$final_override = 'PENDING';
if (isset($progress_map['Final Decisions'])) {
    $fd = strtoupper($progress_map['Final Decisions']['status']);
    $final_override = in_array($fd, ['APPROVED', 'REJECTED', 'COMPLETED', 'IN PROGRESS']) ? $fd : 'PENDING';
}

$history_stages = [
    'Application Submitted' => resolve_stage_status('Application Submitted', $progress_map, $submission_ok ? 'COMPLETED' : 'PENDING'),
    'Documents Verification' => resolve_stage_status('Documents Verification', $progress_map, $docs_ok ? 'COMPLETED' : 'PENDING'),
    'Referee Report'         => resolve_stage_status('Referee Report', $progress_map, $referee_ok ? 'COMPLETED' : 'PENDING'),
    'Departmental Review'    => resolve_stage_status('Departmental Review', $progress_map, $fallback_dept),
    'PG Review'              => resolve_stage_status('PG Review', $progress_map, $fallback_pg),
    'Final Decisions'        => ['code' => $final_override !== 'PENDING' ? $final_override : ($is_admitted_status ? 'APPROVED' : ($is_rejected_status ? 'REJECTED' : 'PENDING')), 'date' => $progress_map['Final Decisions']['date'] ?? null],
];

// ─── UI config based on overall app status ───────────────────────────────────
$uam_admissions_url = 'https://myportal.uam.edu.ng/applicantLogin';
$ui = [
    'color'       => 'success',
    'border'      => '#198754',
    'bg'          => 'success',
    'icon'        => 'bi-mortarboard-fill',
    'eyebrow'     => 'Admissions List',
    'title'       => 'Check Admissions List',
    'msg'         => 'Click the button below to check the admissions list on the JOSTUM (UAM) Portal and type your Application Number to view your admission status.',
];
if ($is_admitted_status) {
    $ui = [
        'color'   => 'success',
        'border'  => '#198754',
        'bg'      => 'success',
        'icon'    => 'bi-award-fill',
        'eyebrow' => 'Admission Status',
        'title'   => 'Admitted – Check Admissions List',
        'msg'     => 'Congratulations! Click below to visit the JOSTUM (UAM) Portal and type your Application Number to view your admission details.',
    ];
} elseif ($is_rejected_status) {
    $ui = [
        'color'   => 'danger',
        'border'  => '#dc3545',
        'bg'      => 'danger',
        'icon'    => 'bi-x-circle',
        'eyebrow' => 'Current Status',
        'title'   => 'Not Successful',
        'msg'     => 'We regret to inform you that this application was not successful. You may still verify on the JOSTUM (UAM) Portal using your Application Number.',
    ];
}
?>

<style>
    .status-header {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 24px 28px;
        border-left: 6px solid <?php echo $ui['border']; ?>;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .status-header-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 24px;
    }
    .status-header-main {
        display: flex;
        align-items: flex-start;
        gap: 18px;
        min-width: 0;
    }
    .status-icon-circle {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.9rem;
    }
    .status-header-copy {
        min-width: 0;
        flex: 1;
    }
    .admission-steps-box {
        background: #f4fbf6;
        border: 1px solid #cdebd7;
        border-left: 3px solid #198754;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        line-height: 1.5;
        color: #2d3748;
        margin-top: 10px;
    }
    .admission-steps-box code {
        background: #e6f6ec;
        color: #0f5132;
        padding: 2px 6px;
        border-radius: 4px;
        font-weight: 700;
        font-size: 12.5px;
    }
    .status-header-cta {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        min-width: 260px;
    }
    .btn-check-admission {
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        border: none;
        color: #fff !important;
        padding: 13px 26px;
        font-size: 14.5px;
        font-weight: 700;
        border-radius: 999px;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        box-shadow: 0 8px 20px rgba(25, 135, 84, 0.24);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .btn-check-admission:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(25, 135, 84, 0.34) !important;
        color: #fff !important;
    }
    .admission-portal-link {
        font-size: 12px;
        color: #64748b;
        text-decoration: underline;
        word-break: break-all;
        text-align: center;
    }
    .admission-portal-link:hover {
        color: #198754;
    }
    @media (max-width: 991.98px) {
        .status-header { padding: 20px 18px; }
        .status-header-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }
        .status-header-main {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
        }
        .admission-steps-box { text-align: left; }
        .status-header-cta {
            min-width: 0;
            width: 100%;
        }
    }
    
    /* ── Tracking timeline ── */
    .tracking-pipeline { display: flex; align-items: flex-start; justify-content: space-between; position: relative; padding: 0; }
    .tracking-pipeline::before { content: ''; position: absolute; top: 20px; left: 20px; right: 20px; height: 2px; background: #e9ecef; z-index: 0; }
    .pipeline-step { display: flex; flex-direction: column; align-items: center; text-align: center; flex: 1; position: relative; z-index: 1; min-width: 90px; }
    .pipeline-dot { width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; transition: all .25s ease; flex-shrink: 0; margin-bottom: 10px; }
    .pipeline-dot.pending     { background: #f8f9fa; color: #ced4da; border: 2px solid #e9ecef; }
    .pipeline-dot.processing  { background: #fff; color: #6EB533; border: 2px solid #6EB533; box-shadow: 0 0 0 4px rgba(110,181,51,.12); }
    .pipeline-dot.completed   { background: #198754; color: #fff; border: 2px solid #198754; }
    .pipeline-dot.approved    { background: #198754; color: #fff; border: 2px solid #198754; }
    .pipeline-dot.rejected    { background: #dc3545; color: #fff; border: 2px solid #dc3545; }
    .pipeline-label { font-size: 11px; font-weight: 700; color: #6c757d; line-height: 1.3; max-width: 90px; }
    .pipeline-label.active  { color: #6EB533; }
    .pipeline-label.done    { color: #198754; }
    .pipeline-label.failed  { color: #dc3545; }
    .pipeline-badge { font-size: 9px; margin-top: 4px; }
    .pipeline-date  { font-size: 9px; color: #adb5bd; margin-top: 2px; }

    @media (max-width: 767px) {
        .tracking-pipeline { flex-direction: column; align-items: flex-start; }
        .tracking-pipeline::before { top: 21px; left: 20px; width: 2px; height: calc(100% - 42px); right: auto; }
        .pipeline-step { flex-direction: row; align-items: flex-start; text-align: left; margin-bottom: 22px; min-width: 0; flex: none; width: 100%; }
        .pipeline-dot  { margin-bottom: 0; margin-right: 14px; flex-shrink: 0; }
        .pipeline-label { max-width: none; }
    }
</style>

<div class="animate__animated animate__fadeIn pb-5">

    <!-- Status Header / Check Admissions List -->
    <div class="status-header mb-4">
        <div class="status-header-grid">
            <div class="status-header-main">
                <div class="status-icon-circle bg-<?php echo $ui['bg']; ?> bg-opacity-10 text-<?php echo $ui['color']; ?>">
                    <i class="bi <?php echo $ui['icon']; ?>"></i>
                </div>
                <div class="status-header-copy">
                    <h6 class="text-uppercase text-muted mb-1 fw-bold" style="font-size: 11px; letter-spacing: 1px;"><?php echo htmlspecialchars($ui['eyebrow']); ?></h6>
                    <h3 class="fw-bold mb-1 text-<?php echo $ui['color']; ?>"><?php echo htmlspecialchars($ui['title']); ?></h3>
                    <p class="mb-0 text-muted small"><?php echo htmlspecialchars($ui['msg']); ?></p>
                    <div class="admission-steps-box">
                        <i class="bi bi-info-circle-fill text-success me-1"></i>
                        <strong>How to check:</strong> Click <strong>&ldquo;Click to Check Admissions List&rdquo;</strong>, then type your Application Number
                        <?php if (!empty($db_app_number)): ?>
                            (<code><?php echo htmlspecialchars($db_app_number); ?></code>)
                        <?php endif; ?>
                        in the <strong>JAMB Reg. No./Reg No</strong> box and click <strong>Sign in</strong>.
                    </div>
                </div>
            </div>

            <div class="status-header-cta">
                <a class="btn btn-check-admission"
                   href="<?php echo htmlspecialchars($uam_admissions_url); ?>"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Click to Check Admissions List</span>
                </a>
                <a href="<?php echo htmlspecialchars($uam_admissions_url); ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="admission-portal-link">
                    <?php echo htmlspecialchars($uam_admissions_url); ?>
                </a>

                <?php if ($is_admitted): ?>
                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-1 w-100">
                        <?php if ($admission_letter_active): ?>
                        <a class="btn btn-outline-success btn-sm fw-bold px-3 py-2 rounded-pill"
                           href="#"
                           onclick="printSlipBackground('../../helpers/admission-letter.php?app_no=<?php echo urlencode($db_app_number); ?>'); return false;">
                            <i class="bi bi-download me-1"></i> Admission Letter
                        </a>
                        <?php endif; ?>
                        <?php if ($acceptance_letter_active): ?>
                        <a class="btn btn-outline-primary btn-sm fw-bold px-3 py-2 rounded-pill"
                           href="#"
                           onclick="printSlipBackground('../../helpers/acceptance-letter.php?app_no=<?php echo urlencode($db_app_number); ?>'); return false;">
                            <i class="bi bi-file-earmark-check me-1"></i> Acceptance Letter
                        </a>
                        <?php endif; ?>
                    </div>
                    <iframe id="printFrame" style="display:none;"></iframe>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Application Number & Slip -->
    <div class="row g-3 mb-5">
        <div class="col-12 col-md-6">
            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm d-flex flex-column justify-content-between">
                <div>
                    <small class="text-uppercase text-muted fw-bold" style="font-size: 11px;">Application Number</small>
                    <div id="applicantAppNumber" class="fw-bold fs-3 font-monospace mt-1 text-dark text-break"><?php echo htmlspecialchars($db_app_number ?: 'Generating…'); ?></div>
                    <small class="text-muted d-block mt-1" style="font-size: 11.5px;">Type this Application Number on the UAM portal to check your admission.</small>
                </div>
                <?php if (!empty($db_app_number)): ?>
                <div class="mt-3">
                    <button type="button" id="copyAppNoBtn" class="btn btn-outline-success btn-sm fw-semibold px-3 py-2" onclick="copyAppNumber()">
                        <i class="bi bi-clipboard me-1"></i> Copy Application Number
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="p-4 border rounded-3 bg-white h-100 shadow-sm d-flex flex-column justify-content-between">
                <div>
                    <small class="text-uppercase text-muted fw-bold" style="font-size: 11px;">Application Document Actions</small>
                    <div class="fw-bold fs-5 mt-1 text-dark">Manage Slip & Form</div>
                    <small class="text-muted" style="font-size: 11px;">View your completed application form or download/print the acknowledgment slip.</small>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <a href="success.php?app_no=<?php echo urlencode(encrypt_app_number($db_app_number)); ?>&view=1" target="_blank" class="btn btn-outline-primary flex-fill py-2 fw-semibold">
                        <i class="bi bi-eye me-1"></i> View Form
                    </a>
                    <a href="success.php?app_no=<?php echo urlencode(encrypt_app_number($db_app_number)); ?>" target="_blank" class="btn btn-primary flex-fill py-2 fw-semibold shadow-sm">
                        <i class="bi bi-download me-1"></i> Download Slip
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 6-Step Tracking History -->
    <h6 class="fw-bold text-muted border-bottom pb-2 mb-4">APPLICATION TRACKING HISTORY</h6>

    <div class="tracking-pipeline mb-5">
    <?php
    $step_num = 0;
    foreach ($history_stages as $stage_name => $stage_info):
        $step_num++;
        $code = strtoupper($stage_info['code']);
        $date = $stage_info['date'] ?? null;

        $dot_class    = 'pending';
        $icon_class   = 'bi-circle';
        $label_class  = '';
        $badge_html   = '<span class="badge bg-light text-secondary border pipeline-badge">PENDING</span>';

        if ($code === 'COMPLETED') {
            $dot_class   = 'completed';
            $icon_class  = 'bi-check-lg';
            $label_class = 'done';
            $badge_html  = '<span class="badge bg-success bg-opacity-10 text-success border border-success pipeline-badge">COMPLETED</span>';
        } elseif ($code === 'APPROVED') {
            $dot_class   = 'approved';
            $icon_class  = 'bi-check-circle-fill';
            $label_class = 'done';
            $badge_html  = '<span class="badge bg-success bg-opacity-10 text-success border border-success pipeline-badge">APPROVED</span>';
        } elseif ($code === 'REJECTED') {
            $dot_class   = 'rejected';
            $icon_class  = 'bi-x-circle-fill';
            $label_class = 'failed';
            $badge_html  = '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger pipeline-badge">REJECTED</span>';
        } elseif ($code === 'IN PROGRESS') {
            $dot_class   = 'processing';
            $icon_class  = 'bi-arrow-repeat';
            $label_class = 'active';
            $badge_html  = '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary pipeline-badge">IN PROGRESS</span>';
        }
    ?>
        <div class="pipeline-step">
            <div class="pipeline-dot <?php echo $dot_class; ?>">
                <i class="bi <?php echo $icon_class; ?>"></i>
            </div>
            <div class="pipeline-label <?php echo $label_class; ?>">
                <?php echo htmlspecialchars($stage_name); ?>
                <div><?php echo $badge_html; ?></div>
                <?php if ($date): ?>
                    <div class="pipeline-date"><?php echo date('d M y', strtotime($date)); ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

</div>

<!-- PDF Toast -->
<div class="position-fixed bottom-0 start-50 translate-middle-x p-3" style="z-index: 9999; width: 90%; max-width: 400px;">
    <div id="pdfToast" class="toast align-items-center text-white bg-dark border-0 w-100" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <div class="spinner-border spinner-border-sm me-2 text-primary" role="status"></div>
                Generating document…
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
function copyAppNumber() {
    const appNoEl = document.getElementById('applicantAppNumber');
    const btn = document.getElementById('copyAppNoBtn');
    if (!appNoEl) return;
    const text = appNoEl.textContent.trim();
    const markCopied = () => {
        if (!btn) return;
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i> Copied!';
        btn.classList.remove('btn-outline-success');
        btn.classList.add('btn-success', 'text-white');
        setTimeout(() => {
            btn.innerHTML = orig;
            btn.classList.remove('btn-success', 'text-white');
            btn.classList.add('btn-outline-success');
        }, 2000);
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(markCopied).catch(() => {
            fallbackCopy(text);
            markCopied();
        });
    } else {
        fallbackCopy(text);
        markCopied();
    }
}

function fallbackCopy(text) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
}

function printSlipBackground(url) {
    const toastElement = document.getElementById('pdfToast');
    if (typeof bootstrap !== 'undefined') {
        const toast = new bootstrap.Toast(toastElement, { delay: 5000 });
        toast.show();
        const frame = document.getElementById('printFrame') || document.getElementById('printFrameSlip');
        frame.src = url;
        frame.onload = function () {
            try {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                setTimeout(() => toast.hide(), 1000);
            } catch (e) {
                console.error(e);
                window.open(url, '_blank');
                toast.hide();
            }
        };
    } else {
        window.open(url, '_blank');
    }
}
</script>
