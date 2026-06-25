<?php
// ============================================================
//  admin/employees/edit.php — Edit Employee
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$employees = [
    1=>['id'=>1,'employee_number'=>'CLSN-2025-0001','first_name'=>'Amaka','last_name'=>'Okonkwo','email'=>'a.okonkwo@candlelightspecialneeds.org','phone'=>'08012345678','date_of_birth'=>'1990-05-12','gender'=>'female','marital_status'=>'married','nationality'=>'Nigerian','address'=>'15 Awolowo Road, Ikoyi, Lagos','department'=>'Special Education','job_title'=>'Lead Teacher','employment_type'=>'full-time','employment_status'=>'active','hire_date'=>'2023-01-15','work_location'=>'Office','salary_type'=>'monthly','base_salary'=>350000,'bank_name'=>'Zenith Bank','bank_account'=>'2012345678','bank_account_name'=>'Amaka Okonkwo','tax_id'=>'1234567890','pension_id'=>'PFA/2023/001','emergency_contact_name'=>'Chukwuemeka Okonkwo','emergency_contact_relation'=>'Husband','emergency_contact_phone'=>'08098765432','avatar'=>null],
];

$emp = $employees[$id] ?? null;
if (!$emp) { header('Location: index.php'); exit; }

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In production: validate + update DB
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name']  ?? '');
    if (!empty($firstName) && !empty($lastName)) {
        // Merge POST data into emp for display
        foreach($_POST as $k=>$v) { if(isset($emp[$k])) $emp[$k] = $v; }
        $success = 'Employee profile updated successfully. (DB not connected — changes not persisted yet)';
    } else {
        $error = 'First name and last name are required.';
    }
}

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];
$departments = ['Administration','Finance','Human Resources','Special Education','Therapy Services','Community Outreach','ICT'];

// Helper to select option
function sel($cur, $val) { return $cur == $val ? 'selected' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit <?= e($emp['first_name'].' '.$emp['last_name']) ?> — <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.4/gsap.min.js"></script>
<script>tailwind.config={theme:{extend:{colors:{gold:{DEFAULT:'#FFA726',dark:'#FB8C00'},navy:{DEFAULT:'#1A237E',medium:'#283593',light:'#3949AB',xlight:'#E8EAF6'}},fontFamily:{display:['"Playfair Display"','serif'],body:['"DM Sans"','sans-serif']}}}}</script>
<style>
*,*::before,*::after{box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#F0F2F8;color:#1F2937;}
.sidebar{width:260px;min-height:100vh;background:#1A237E;position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:50;box-shadow:4px 0 24px rgba(26,35,126,.15);transition:transform .3s;}
.main-content{margin-left:260px;min-height:100vh;}
.nav-section-label{font-size:9px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:1rem 1.5rem .4rem;}
.nav-item{display:flex;align-items:center;gap:.75rem;padding:.65rem 1.5rem;color:rgba(255,255,255,.55);font-size:.875rem;font-weight:500;text-decoration:none;border-left:3px solid transparent;transition:all .2s;}
.nav-item:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(255,167,38,.5);}
.nav-item.active{color:#FFA726;background:rgba(255,167,38,.1);border-left-color:#FFA726;}
.nav-icon{width:18px;text-align:center;font-size:.9rem;flex-shrink:0;}
.topbar{background:#fff;border-bottom:1px solid #E5E7EB;padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 8px rgba(0,0,0,.06);}
.card{background:#fff;border-radius:20px;border:1px solid rgba(0,0,0,.04);box-shadow:0 2px 12px rgba(0,0,0,.05);}
.form-label{display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.375rem;}
.form-input{width:100%;border:1.5px solid #E5E7EB;border-radius:10px;padding:.625rem .875rem;font-size:.875rem;font-family:'DM Sans',sans-serif;color:#1F2937;background:#fff;outline:none;transition:all .2s;}
.form-input:focus{border-color:#3949AB;box-shadow:0 0 0 3px rgba(57,73,171,.08);}
.form-select{width:100%;border:1.5px solid #E5E7EB;border-radius:10px;padding:.625rem .875rem;font-size:.875rem;font-family:'DM Sans',sans-serif;color:#1F2937;background:#fff;outline:none;transition:all .2s;cursor:pointer;}
.form-select:focus{border-color:#3949AB;box-shadow:0 0 0 3px rgba(57,73,171,.08);}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.btn-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:#F3F4F6;color:#374151;font-size:.875rem;font-weight:500;border-radius:10px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-secondary:hover{background:#E5E7EB;}
.section-title{font-size:1rem;font-weight:700;color:#111827;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid #F3F4F6;display:flex;align-items:center;gap:.5rem;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="{sidebarOpen:false}">

<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- SIDEBAR -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#FFA726,#FB8C00);">
                <i class="fas fa-users-cog text-white text-lg"></i>
            </div>
            <div><div class="font-display text-white font-bold text-base">CLSN HR</div><div style="font-size:10px;color:rgba(255,255,255,.35);">Platform v1.0</div></div>
        </div>
    </div>
    <nav style="flex:1;padding:1rem 0;overflow-y:auto;">
        <div class="nav-section-label">Main</div>
        <a href="../dashboard.php" class="nav-item"><i class="fas fa-th-large nav-icon"></i> Dashboard</a>
        <div class="nav-section-label">People</div>
        <a href="index.php" class="nav-item active"><i class="fas fa-users nav-icon"></i> Employees</a>
        <a href="../departments/index.php" class="nav-item"><i class="fas fa-sitemap nav-icon"></i> Departments</a>
        <div class="nav-section-label">Time & Leave</div>
        <a href="../attendance/index.php" class="nav-item"><i class="fas fa-clock nav-icon"></i> Attendance</a>
        <a href="../leave/index.php" class="nav-item"><i class="fas fa-calendar-minus nav-icon"></i> Leave</a>
        <div class="nav-section-label">Finance</div>
        <a href="../payroll/index.php" class="nav-item"><i class="fas fa-money-bill-wave nav-icon"></i> Payroll</a>
    </nav>
    <div style="padding:1rem 1.25rem;border-top:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <img src="<?= e(avatarUrl($user['avatar'],$user['full_name'])) ?>" class="w-9 h-9 rounded-xl object-cover">
            <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate"><?= e($user['full_name']) ?></div>
                <div style="font-size:10px;color:rgba(255,255,255,.4);"><?= e($user['role_name']) ?></div>
            </div>
        </div>
    </div>
</aside>

<!-- MAIN -->
<div class="main-content">
    <header class="topbar">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen=!sidebarOpen" class="text-gray-500 lg:hidden"><i class="fas fa-bars text-lg"></i></button>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="index.php" class="hover:text-navy">Employees</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="view.php?id=<?= $emp['id'] ?>" class="hover:text-navy"><?= e($emp['first_name'].' '.$emp['last_name']) ?></a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-semibold">Edit</span>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="view.php?id=<?= $emp['id'] ?>" class="btn-secondary"><i class="fas fa-times"></i> Cancel</a>
        </div>
    </header>

    <div class="p-6">

        <?php if($success): ?>
        <div class="mb-5 p-4 rounded-2xl flex items-center gap-3 bg-green-50 border border-green-200 text-green-800">
            <i class="fas fa-check-circle text-green-600 text-lg flex-shrink-0"></i>
            <div>
                <p class="font-semibold text-sm"><?= e($success) ?></p>
                <a href="view.php?id=<?= $emp['id'] ?>" class="text-xs text-green-700 underline mt-0.5 inline-block">View profile</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if($error): ?>
        <div class="mb-5 p-4 rounded-2xl flex items-center gap-3 bg-red-50 border border-red-200 text-red-800">
            <i class="fas fa-exclamation-triangle text-red-600 text-lg flex-shrink-0"></i>
            <p class="font-semibold text-sm"><?= e($error) ?></p>
        </div>
        <?php endif; ?>

        <form method="POST" action="">

            <!-- Header info card -->
            <div class="card p-5 mb-5 flex items-center gap-4" id="editHeader">
                <img src="<?= e(avatarUrl($emp['avatar'],$emp['first_name'].' '.$emp['last_name'])) ?>" class="w-14 h-14 rounded-2xl object-cover flex-shrink-0">
                <div class="flex-1">
                    <div class="font-display font-bold text-gray-900 text-lg"><?= e($emp['first_name'].' '.$emp['last_name']) ?></div>
                    <div class="text-sm text-gray-500"><?= e($emp['employee_number']) ?> · <?= e($emp['job_title']) ?></div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </div>

            <!-- Personal Info -->
            <div class="card p-6 mb-4" id="personalCard">
                <div class="section-title"><i class="fas fa-user text-navy/60"></i> Personal Information</div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">First Name <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" class="form-input" required value="<?= e($emp['first_name']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" class="form-input" required value="<?= e($emp['last_name']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="form-input" required value="<?= e($emp['email']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-input" value="<?= e($emp['phone']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-input" value="<?= e($emp['date_of_birth']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="male"   <?= sel($emp['gender'],'male') ?>>Male</option>
                            <option value="female" <?= sel($emp['gender'],'female') ?>>Female</option>
                            <option value="other"  <?= sel($emp['gender'],'other') ?>>Other</option>
                            <option value="prefer_not_to_say" <?= sel($emp['gender'],'prefer_not_to_say') ?>>Prefer not to say</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Marital Status</label>
                        <select name="marital_status" class="form-select">
                            <option value="single"   <?= sel($emp['marital_status'],'single') ?>>Single</option>
                            <option value="married"  <?= sel($emp['marital_status'],'married') ?>>Married</option>
                            <option value="divorced" <?= sel($emp['marital_status'],'divorced') ?>>Divorced</option>
                            <option value="widowed"  <?= sel($emp['marital_status'],'widowed') ?>>Widowed</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Nationality</label>
                        <input type="text" name="nationality" class="form-input" value="<?= e($emp['nationality']) ?>">
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-input" rows="2"><?= e($emp['address']??'') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Employment -->
            <div class="card p-6 mb-4" id="employmentCard">
                <div class="section-title"><i class="fas fa-briefcase text-navy/60"></i> Employment Details</div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Department</label>
                        <select name="department" class="form-select">
                            <?php foreach($departments as $dept): ?>
                            <option value="<?= e($dept) ?>" <?= sel($emp['department'],$dept) ?>><?= e($dept) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Job Title</label>
                        <input type="text" name="job_title" class="form-input" value="<?= e($emp['job_title']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Employment Type</label>
                        <select name="employment_type" class="form-select">
                            <option value="full-time" <?= sel($emp['employment_type'],'full-time') ?>>Full-time</option>
                            <option value="part-time" <?= sel($emp['employment_type'],'part-time') ?>>Part-time</option>
                            <option value="contract"  <?= sel($emp['employment_type'],'contract') ?>>Contract</option>
                            <option value="intern"    <?= sel($emp['employment_type'],'intern') ?>>Intern</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Employment Status</label>
                        <select name="employment_status" class="form-select">
                            <option value="active"    <?= sel($emp['employment_status'],'active') ?>>Active</option>
                            <option value="on-leave"  <?= sel($emp['employment_status'],'on-leave') ?>>On Leave</option>
                            <option value="inactive"  <?= sel($emp['employment_status'],'inactive') ?>>Inactive</option>
                            <option value="suspended" <?= sel($emp['employment_status'],'suspended') ?>>Suspended</option>
                            <option value="terminated"<?= sel($emp['employment_status'],'terminated') ?>>Terminated</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Hire Date</label>
                        <input type="date" name="hire_date" class="form-input" value="<?= e($emp['hire_date']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Work Location</label>
                        <input type="text" name="work_location" class="form-input" value="<?= e($emp['work_location']??'Office') ?>">
                    </div>
                </div>
            </div>

            <!-- Compensation -->
            <div class="card p-6 mb-4" id="compensationCard">
                <div class="section-title"><i class="fas fa-money-bill-wave text-navy/60"></i> Compensation</div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Salary Type</label>
                        <select name="salary_type" class="form-select">
                            <option value="monthly" <?= sel($emp['salary_type'],'monthly') ?>>Monthly</option>
                            <option value="hourly"  <?= sel($emp['salary_type'],'hourly') ?>>Hourly</option>
                            <option value="daily"   <?= sel($emp['salary_type'],'daily') ?>>Daily</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Base Salary (₦)</label>
                        <input type="number" name="base_salary" class="form-input" min="0" step="1000" value="<?= e($emp['base_salary']) ?>">
                    </div>
                </div>
            </div>

            <!-- Bank details -->
            <div class="card p-6 mb-4" id="bankCard">
                <div class="section-title"><i class="fas fa-university text-navy/60"></i> Bank & Tax Details</div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-input" value="<?= e($emp['bank_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Account Number</label>
                        <input type="text" name="bank_account" class="form-input" maxlength="10" value="<?= e($emp['bank_account']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Account Name</label>
                        <input type="text" name="bank_account_name" class="form-input" value="<?= e($emp['bank_account_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Tax ID (TIN)</label>
                        <input type="text" name="tax_id" class="form-input" value="<?= e($emp['tax_id']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Pension ID</label>
                        <input type="text" name="pension_id" class="form-input" value="<?= e($emp['pension_id']??'') ?>">
                    </div>
                </div>
            </div>

            <!-- Emergency contact -->
            <div class="card p-6 mb-4" id="emergencyCard">
                <div class="section-title"><i class="fas fa-phone text-navy/60"></i> Emergency Contact</div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Contact Name</label>
                        <input type="text" name="emergency_contact_name" class="form-input" value="<?= e($emp['emergency_contact_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Relationship</label>
                        <input type="text" name="emergency_contact_relation" class="form-input" value="<?= e($emp['emergency_contact_relation']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Contact Phone</label>
                        <input type="tel" name="emergency_contact_phone" class="form-input" value="<?= e($emp['emergency_contact_phone']??'') ?>">
                    </div>
                </div>
            </div>

            <!-- Save bar -->
            <div class="card p-4 flex items-center justify-between" id="saveBar">
                <p class="text-sm text-gray-500">All changes are saved to the database when you click Save.</p>
                <div class="flex gap-3">
                    <a href="view.php?id=<?= $emp['id'] ?>" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cards = ['#editHeader','#personalCard','#employmentCard','#compensationCard','#bankCard','#emergencyCard','#saveBar'];
    gsap.from(cards, { opacity:0, y:16, stagger:.06, duration:.4, ease:'power2.out', delay:.1 });
});
</script>
</body>
</html>