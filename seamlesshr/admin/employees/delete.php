<?php
// ============================================================
//  admin/employees/delete.php — Delete Employee
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

// Demo employees — replace with DB query: SELECT * FROM employees WHERE id = ?
$employees = [
    1 => ['id'=>1,'employee_number'=>'CLSN-2025-0001','first_name'=>'Amaka','last_name'=>'Okonkwo','email'=>'a.okonkwo@candlelightspecialneeds.org','department'=>'Special Education','job_title'=>'Lead Teacher','employment_status'=>'active','hire_date'=>'2023-01-15','avatar'=>null],
    2 => ['id'=>2,'employee_number'=>'CLSN-2025-0002','first_name'=>'Bayo','last_name'=>'Nwosu','email'=>'b.nwosu@candlelightspecialneeds.org','department'=>'Therapy Services','job_title'=>'Speech Therapist','employment_status'=>'active','hire_date'=>'2023-03-20','avatar'=>null],
    3 => ['id'=>3,'employee_number'=>'CLSN-2025-0003','first_name'=>'Chioma','last_name'=>'Ibe','email'=>'c.ibe@candlelightspecialneeds.org','department'=>'Administration','job_title'=>'Office Manager','employment_status'=>'active','hire_date'=>'2022-07-01','avatar'=>null],
];

$emp = $employees[$id] ?? null;
if (!$emp) {
    $_SESSION['flash_error'] = 'Employee not found.';
    header('Location: index.php');
    exit;
}

$fullName = $emp['first_name'] . ' ' . $emp['last_name'];

// ── Handle confirmed deletion ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {

    // CSRF check
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Invalid request. Please try again.';
        header('Location: index.php');
        exit;
    }

    // In production replace with:
    // db()->transaction(function($db) use ($id) {
    //     $db->execute('DELETE FROM employee_salary_components WHERE employee_id = ?', [$id]);
    //     $db->execute('DELETE FROM attendance_records WHERE employee_id = ?',         [$id]);
    //     $db->execute('DELETE FROM leave_requests WHERE employee_id = ?',             [$id]);
    //     $db->execute('DELETE FROM documents WHERE employee_id = ?',                  [$id]);
    //     $db->execute('UPDATE users SET status = "inactive" WHERE id = (SELECT user_id FROM employees WHERE id = ?)', [$id]);
    //     $db->delete('employees', ['id' => $id]);
    //     auditLog('DELETE_EMPLOYEE', 'employees', $id);
    // });

    // For now, simulate success
    $_SESSION['flash_success'] = "{$fullName} has been removed from the system.";
    header('Location: index.php');
    exit;
}

// Generate CSRF token if missing
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user = [
    'full_name' => $_SESSION['full_name']  ?? 'Admin',
    'role_name' => $_SESSION['role_name']  ?? 'Super Admin',
    'avatar'    => $_SESSION['avatar']     ?? null,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Employee — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script>
tailwind.config = {
    theme: { extend: {
        colors: { gold:{ DEFAULT:'#FFA726',dark:'#FB8C00' }, navy:{ DEFAULT:'#1A237E',medium:'#283593',light:'#3949AB',xlight:'#E8EAF6' } },
        fontFamily: { display:['"Playfair Display"','serif'], body:['"DM Sans"','sans-serif'] }
    }}
}
</script>
<style>
*, *::before, *::after { box-sizing: border-box; }
body { font-family:'DM Sans',sans-serif; background:#F0F2F8; color:#1F2937; }
.sidebar { width:260px; min-height:100vh; background:#1A237E; position:fixed; top:0; left:0; display:flex; flex-direction:column; z-index:50; box-shadow:4px 0 24px rgba(26,35,126,.15); transition:transform .3s; }
.main-content { margin-left:260px; min-height:100vh; }
.nav-section-label { font-size:9px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.3); padding:1rem 1.5rem .4rem; }
.nav-item { display:flex; align-items:center; gap:.75rem; padding:.65rem 1.5rem; color:rgba(255,255,255,.55); font-size:.875rem; font-weight:500; text-decoration:none; border-left:3px solid transparent; transition:all .2s; }
.nav-item:hover { color:#fff; background:rgba(255,255,255,.06); border-left-color:rgba(255,167,38,.5); }
.nav-item.active { color:#FFA726; background:rgba(255,167,38,.1); border-left-color:#FFA726; }
.nav-icon { width:18px; text-align:center; font-size:.9rem; flex-shrink:0; }
.topbar { background:#fff; border-bottom:1px solid #E5E7EB; padding:0 1.5rem; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:40; box-shadow:0 1px 8px rgba(0,0,0,.06); }
.card { background:#fff; border-radius:20px; border:1px solid rgba(0,0,0,.04); box-shadow:0 2px 12px rgba(0,0,0,.05); }
.btn-danger { display:inline-flex; align-items:center; gap:.5rem; padding:.625rem 1.25rem; background:linear-gradient(135deg,#EF4444,#DC2626); color:#fff; font-size:.875rem; font-weight:600; border-radius:12px; border:none; cursor:pointer; transition:all .2s; }
.btn-danger:hover { transform:translateY(-1px); box-shadow:0 8px 24px rgba(239,68,68,.35); }
.btn-secondary { display:inline-flex; align-items:center; gap:.5rem; padding:.625rem 1.25rem; background:#F3F4F6; color:#374151; font-size:.875rem; font-weight:500; border-radius:12px; border:1px solid #E5E7EB; cursor:pointer; transition:all .2s; text-decoration:none; }
.btn-secondary:hover { background:#E5E7EB; }
.checkbox-custom { width:18px; height:18px; border-radius:5px; border:1.5px solid #D1D5DB; appearance:none; cursor:pointer; transition:all .2s; flex-shrink:0; position:relative; }
.checkbox-custom:checked { background:#EF4444; border-color:#EF4444; }
.checkbox-custom:checked::after { content:''; position:absolute; top:2px; left:5px; width:5px; height:8px; border:2px solid white; border-top:none; border-left:none; transform:rotate(45deg); }
@media(max-width:1024px) { .sidebar{transform:translateX(-260px)} .sidebar.open{transform:translateX(0)} .main-content{margin-left:0} }
</style>
</head>
<body x-data="{ sidebarOpen:false, confirmed:false, typing:'', countdown:5, canDelete:false }" x-init="startCountdown()">

<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- SIDEBAR -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#FFA726,#FB8C00);">
                <i class="fas fa-users-cog text-white text-lg"></i>
            </div>
            <div>
                <div class="font-display text-white font-bold text-base leading-tight">CLSN HR</div>
                <div style="font-size:10px;color:rgba(255,255,255,.35);">Platform v1.0</div>
            </div>
        </div>
    </div>
    <nav style="flex:1;padding:1rem 0;overflow-y:auto;">
        <div class="nav-section-label">Main</div>
        <a href="../dashboard.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Dashboard</a>
        <div class="nav-section-label">People</div>
        <a href="index.php" class="nav-item active"><i class="fas fa-users nav-icon"></i> Employees</a>
        <a href="../departments/index.php" class="nav-item"><i class="fas fa-sitemap nav-icon"></i> Departments</a>
        <a href="../recruitment/index.php" class="nav-item"><i class="fas fa-user-plus nav-icon"></i> Recruitment</a>
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <div class="nav-section-label">Finance</div>
        <a href="../payroll/index.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
        <div class="nav-section-label">Performance</div>
        <a href="../performance/index.php" class="nav-item"><i class="fas fa-chart-line nav-icon"></i> Performance</a>
    </nav>
    <div style="padding:1rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'], $user['full_name'])) ?>" class="w-9 h-9 rounded-xl object-cover">
            <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['role_name']) ?></div>
            </div>
            <a href="../../auth/logout.php" class="text-white/30 hover:text-white/70 text-sm"><i class="fas fa-right-from-bracket"></i></a>
        </div>
    </div>
</aside>

<!-- MAIN -->
<div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen=!sidebarOpen" class="text-gray-500 lg:hidden"><i class="fas fa-bars text-lg"></i></button>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="index.php" class="hover:text-navy transition-colors">Employees</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="view.php?id=<?= $emp['id'] ?>" class="hover:text-navy transition-colors"><?= e($fullName) ?></a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-red-600 font-semibold">Delete</span>
            </div>
        </div>
        <a href="index.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
    </header>

    <!-- Page content -->
    <div class="p-6 max-w-2xl mx-auto" id="deleteContent">

        <!-- Warning card -->
        <div class="card overflow-hidden mb-5" id="warningCard">

            <!-- Red top bar -->
            <div class="h-2" style="background:linear-gradient(90deg,#EF4444,#DC2626);"></div>

            <div class="p-6">
                <!-- Icon + title -->
                <div class="flex items-start gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-triangle-exclamation text-red-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="font-display font-bold text-gray-900 text-xl">Delete Employee Record</h2>
                        <p class="text-gray-500 text-sm mt-1">This action is permanent and cannot be undone.</p>
                    </div>
                </div>

                <!-- Employee preview -->
                <div class="flex items-center gap-4 p-4 rounded-2xl mb-6" style="background:#FEF2F2;border:1px solid #FECACA;">
                    <img src="<?= e(avatarUrl($emp['avatar'], $fullName)) ?>"
                         class="w-12 h-12 rounded-xl object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-gray-900"><?= e($fullName) ?></div>
                        <div class="text-sm text-gray-500"><?= e($emp['employee_number']) ?> · <?= e($emp['job_title']) ?> · <?= e($emp['department']) ?></div>
                        <div class="text-xs text-gray-400 mt-0.5"><?= e($emp['email']) ?></div>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-red-100 text-red-700">
                        <?= ucfirst($emp['employment_status']) ?>
                    </span>
                </div>

                <!-- What gets deleted -->
                <div class="mb-6">
                    <p class="text-sm font-semibold text-gray-700 mb-3">The following data will be permanently deleted:</p>
                    <div class="grid grid-cols-2 gap-2">
                        <?php
                        $items = [
                            ['fas fa-user','Personal & employment record'],
                            ['fas fa-money-bill-wave','All payroll & payslip history'],
                            ['fas fa-clock','Attendance records'],
                            ['fas fa-calendar','Leave requests & balances'],
                            ['fas fa-file','Uploaded documents'],
                            ['fas fa-chart-line','Performance reviews'],
                        ];
                        foreach($items as [$icon, $label]): ?>
                        <div class="flex items-center gap-2.5 text-sm text-gray-600">
                            <div class="w-7 h-7 rounded-lg bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="<?= $icon ?> text-red-400 text-xs"></i>
                            </div>
                            <?= e($label) ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Countdown notice -->
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 mb-6 flex items-center gap-2.5" x-show="!canDelete">
                    <i class="fas fa-hourglass-half text-amber-600 text-sm flex-shrink-0"></i>
                    <p class="text-sm text-amber-700">
                        Please read the above carefully.
                        Delete button unlocks in <strong x-text="countdown"></strong> second<span x-show="countdown !== 1">s</span>.
                    </p>
                </div>

                <!-- Confirmation form -->
                <form method="POST" action="?id=<?= $emp['id'] ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                    <!-- Type to confirm -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Type <span class="font-mono bg-gray-100 px-1.5 py-0.5 rounded text-red-600"><?= e($fullName) ?></span> to confirm:
                        </label>
                        <input type="text"
                               x-model="typing"
                               placeholder="Type full name to confirm..."
                               class="w-full border-1.5 rounded-xl px-4 py-3 text-sm outline-none transition-all font-mono"
                               :class="typing === '<?= e($fullName) ?>'
                                   ? 'border-red-400 bg-red-50 text-red-800 shadow-red-100 shadow-sm'
                                   : 'border-gray-200 bg-gray-50 text-gray-700'"
                               style="border-width:1.5px;">
                        <p class="text-xs mt-1.5"
                           :class="typing === '<?= e($fullName) ?>' ? 'text-red-600' : 'text-gray-400'">
                            <span x-show="typing === '<?= e($fullName) ?>'">
                                <i class="fas fa-check-circle mr-1"></i>Name confirmed
                            </span>
                            <span x-show="typing !== '<?= e($fullName) ?>'">
                                Must match exactly — case sensitive
                            </span>
                        </p>
                    </div>

                    <!-- Checkbox -->
                    <div class="flex items-start gap-3 mb-6 p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <input type="checkbox" id="confirmCheck" class="checkbox-custom mt-0.5" x-model="confirmed">
                        <label for="confirmCheck" class="text-sm text-gray-600 cursor-pointer leading-relaxed">
                            I understand this will permanently delete <strong><?= e($fullName) ?></strong>'s record and all associated data. This cannot be recovered.
                        </label>
                    </div>

                    <!-- Action buttons -->
                    <div class="flex items-center justify-between gap-3">
                        <a href="view.php?id=<?= $emp['id'] ?>" class="btn-secondary flex-1 justify-center">
                            <i class="fas fa-arrow-left"></i> Cancel, Keep Employee
                        </a>
                        <button type="submit"
                                class="btn-danger flex-1 justify-center"
                                :disabled="!confirmed || typing !== '<?= e($fullName) ?>' || !canDelete"
                                :class="(!confirmed || typing !== '<?= e($fullName) ?>' || !canDelete) ? 'opacity-40 cursor-not-allowed' : ''"
                                :style="(!confirmed || typing !== '<?= e($fullName) ?>' || !canDelete) ? 'transform:none;box-shadow:none;' : ''">
                            <i class="fas fa-trash"></i>
                            <span x-show="!canDelete">Wait (<span x-text="countdown"></span>s)</span>
                            <span x-show="canDelete">Permanently Delete</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Alternative: deactivate instead -->
        <div class="card p-5" id="alternativeCard">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user-slash text-blue-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-gray-800 text-sm">Consider deactivating instead</h4>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                        Deactivating preserves all records, payroll history, and documents while preventing the employee from accessing the system. This is recommended for HR compliance and audit trails.
                    </p>
                </div>
                <a href="edit.php?id=<?= $emp['id'] ?>" class="btn-secondary text-xs whitespace-nowrap">
                    <i class="fas fa-user-slash"></i> Deactivate
                </a>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    gsap.from('#warningCard',    { opacity:0, y:24, duration:.5, ease:'back.out(1.2)', delay:.1 });
    gsap.from('#alternativeCard',{ opacity:0, y:16, duration:.4, ease:'power2.out',   delay:.35 });
});

function startCountdown() {
    return {
        confirmed: false,
        typing: '',
        countdown: 5,
        canDelete: false,
        init() {
            const timer = setInterval(() => {
                if (this.countdown > 1) {
                    this.countdown--;
                } else {
                    this.canDelete = true;
                    clearInterval(timer);
                }
            }, 1000);
        }
    }
}
</script>

</body>
</html>