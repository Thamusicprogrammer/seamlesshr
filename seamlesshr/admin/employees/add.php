<?php
// ============================================================
//  admin/employees/add.php — Add New Employee
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_HR_SESSION'); session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: ../../login.php'); exit; }
if (!in_array($_SESSION['role'] ?? '', ['super_admin','hr_manager'], true)) { header('Location: ../../login.php'); exit; }
if (!defined('APP_NAME')) define('APP_NAME', 'Candlelight HR Platform');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_HTML5, 'UTF-8'); } }
if (!function_exists('avatarUrl')) { function avatarUrl($p,$n='') { return 'https://ui-avatars.com/api/?name='.urlencode($n?:'User').'&background=1A237E&color=FFA726&bold=true&size=128'; } }

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In production: validate + insert into DB
    // For now, simulate success
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name']  ?? '');
    if (!empty($firstName) && !empty($lastName)) {
        $success = "Employee {$firstName} {$lastName} has been added successfully. (DB not connected — data not saved yet)";
    } else {
        $error = 'First name and last name are required.';
    }
}

$user = ['full_name'=>$_SESSION['full_name']??'Admin','role_name'=>$_SESSION['role_name']??'Super Admin','avatar'=>$_SESSION['avatar']??null];
$departments = ['Administration','Finance','Human Resources','Special Education','Therapy Services','Community Outreach','ICT'];
$jobTitles   = ['Lead Teacher','Teaching Assistant','Special Needs Educator','Speech Therapist','Occupational Therapist','Office Manager','Accountant','HR Assistant','Outreach Coordinator','IT Support Officer'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Employee — <?= e(APP_NAME) ?></title>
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
.step-dot{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;transition:all .3s;flex-shrink:0;}
.step-line{flex:1;height:2px;transition:background .3s;}
.btn-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:linear-gradient(135deg,#FFA726,#FB8C00);color:#fff;font-size:.875rem;font-weight:600;border-radius:12px;border:none;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(255,167,38,.35);}
.btn-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:#F3F4F6;color:#374151;font-size:.875rem;font-weight:500;border-radius:12px;border:1px solid #E5E7EB;cursor:pointer;transition:all .2s;text-decoration:none;}
.btn-secondary:hover{background:#E5E7EB;}
@media(max-width:1024px){.sidebar{transform:translateX(-260px)}.sidebar.open{transform:translateX(0)}.main-content{margin-left:0}}
</style>
</head>
<body x-data="addEmployee()" x-init="init()">

<div class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

<!-- SIDEBAR -->
<aside class="sidebar" :class="{'open':sidebarOpen}">
    <div style="padding:1.5rem 1.5rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#FFA726,#FB8C00);">
                <i class="fas fa-users-cog text-white text-lg"></i>
            </div>
            <div><div class="font-display text-white font-bold text-base leading-tight">CLSN HR</div><div style="font-size:10px;color:rgba(255,255,255,.35);">Platform v1.0</div></div>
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
                <a href="index.php" class="hover:text-navy transition-colors">Employees</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-semibold">Add New</span>
            </div>
        </div>
        <a href="index.php" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
    </header>

    <div class="p-6">

        <?php if($success): ?>
        <div class="mb-5 p-4 rounded-2xl flex items-center gap-3 bg-green-50 border border-green-200 text-green-800">
            <i class="fas fa-check-circle text-green-600 text-lg flex-shrink-0"></i>
            <div>
                <p class="font-semibold text-sm"><?= e($success) ?></p>
                <a href="index.php" class="text-xs text-green-700 underline mt-0.5 inline-block">Back to employee list</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if($error): ?>
        <div class="mb-5 p-4 rounded-2xl flex items-center gap-3 bg-red-50 border border-red-200 text-red-800">
            <i class="fas fa-exclamation-triangle text-red-600 text-lg flex-shrink-0"></i>
            <p class="font-semibold text-sm"><?= e($error) ?></p>
        </div>
        <?php endif; ?>

        <!-- Step indicator -->
        <div class="card p-5 mb-5" id="stepIndicator">
            <div class="flex items-center gap-0">
                <?php
                $steps = ['Personal Info','Employment','Compensation','Bank & Tax'];
                foreach($steps as $i => $label):
                    $n = $i + 1;
                ?>
                <div class="flex flex-col items-center">
                    <div class="step-dot" :class="currentStep >= <?= $n ?> ? 'bg-navy text-white' : 'bg-gray-100 text-gray-400'" id="step-dot-<?= $n ?>"><?= $n ?></div>
                    <span class="text-xs mt-1 font-medium" :class="currentStep >= <?= $n ?> ? 'text-navy' : 'text-gray-400'" style="white-space:nowrap"><?= $label ?></span>
                </div>
                <?php if($n < count($steps)): ?>
                <div class="step-line mb-5" :class="currentStep > <?= $n ?> ? 'bg-navy' : 'bg-gray-200'"></div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Form -->
        <form method="POST" action="" enctype="multipart/form-data" id="employeeForm">

            <!-- STEP 1: Personal Info -->
            <div class="card p-6 mb-4" x-show="currentStep === 1" id="step-content">
                <h3 class="font-display font-bold text-gray-900 text-lg mb-5">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">First Name <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" class="form-input" placeholder="e.g. Amaka" required value="<?= e($_POST['first_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-input" placeholder="Optional" value="<?= e($_POST['middle_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" class="form-input" placeholder="e.g. Okonkwo" required value="<?= e($_POST['last_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="form-input" placeholder="name@candlelightspecialneeds.org" required value="<?= e($_POST['email']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-input" placeholder="080XXXXXXXX" value="<?= e($_POST['phone']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-input" value="<?= e($_POST['date_of_birth']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Select gender</option>
                            <option value="male"   <?= ($_POST['gender']??'')==='male'  ?'selected':'' ?>>Male</option>
                            <option value="female" <?= ($_POST['gender']??'')==='female'?'selected':'' ?>>Female</option>
                            <option value="other"  <?= ($_POST['gender']??'')==='other' ?'selected':'' ?>>Other</option>
                            <option value="prefer_not_to_say">Prefer not to say</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Marital Status</label>
                        <select name="marital_status" class="form-select">
                            <option value="">Select status</option>
                            <option value="single">Single</option>
                            <option value="married">Married</option>
                            <option value="divorced">Divorced</option>
                            <option value="widowed">Widowed</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Nationality</label>
                        <input type="text" name="nationality" class="form-input" placeholder="Nigerian" value="<?= e($_POST['nationality']??'Nigerian') ?>">
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="form-label">Home Address</label>
                        <textarea name="address" class="form-input" rows="2" placeholder="Street address, city, state"><?= e($_POST['address']??'') ?></textarea>
                    </div>
                    <!-- Emergency contact -->
                    <div class="md:col-span-2 lg:col-span-3">
                        <div class="border-t border-gray-100 pt-4 mt-1">
                            <h4 class="font-semibold text-gray-700 text-sm mb-4">Emergency Contact</h4>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Contact Name</label>
                        <input type="text" name="emergency_contact_name" class="form-input" placeholder="Full name" value="<?= e($_POST['emergency_contact_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Relationship</label>
                        <input type="text" name="emergency_contact_relation" class="form-input" placeholder="e.g. Spouse, Parent" value="<?= e($_POST['emergency_contact_relation']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Contact Phone</label>
                        <input type="tel" name="emergency_contact_phone" class="form-input" placeholder="080XXXXXXXX" value="<?= e($_POST['emergency_contact_phone']??'') ?>">
                    </div>
                </div>
                <div class="flex justify-end mt-6">
                    <button type="button" @click="nextStep()" class="btn-primary">Next: Employment <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- STEP 2: Employment -->
            <div class="card p-6 mb-4" x-show="currentStep === 2" x-cloak>
                <h3 class="font-display font-bold text-gray-900 text-lg mb-5">Employment Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Department <span class="text-red-500">*</span></label>
                        <select name="department_id" class="form-select" required>
                            <option value="">Select department</option>
                            <?php foreach($departments as $dept): ?>
                            <option value="<?= e($dept) ?>"><?= e($dept) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Job Title <span class="text-red-500">*</span></label>
                        <select name="job_id" class="form-select" required>
                            <option value="">Select job title</option>
                            <?php foreach($jobTitles as $jt): ?>
                            <option value="<?= e($jt) ?>"><?= e($jt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Employment Type <span class="text-red-500">*</span></label>
                        <select name="employment_type" class="form-select" required>
                            <option value="full-time">Full-time</option>
                            <option value="part-time">Part-time</option>
                            <option value="contract">Contract</option>
                            <option value="intern">Intern</option>
                            <option value="volunteer">Volunteer</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Hire Date <span class="text-red-500">*</span></label>
                        <input type="date" name="hire_date" class="form-input" required value="<?= e($_POST['hire_date']??date('Y-m-d')) ?>">
                    </div>
                    <div>
                        <label class="form-label">Probation End Date</label>
                        <input type="date" name="probation_end_date" class="form-input" value="<?= e($_POST['probation_end_date']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Work Location</label>
                        <input type="text" name="work_location" class="form-input" placeholder="e.g. Office, Remote" value="<?= e($_POST['work_location']??'Office') ?>">
                    </div>
                    <div>
                        <label class="form-label">Employment Status</label>
                        <select name="employment_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on-leave">On Leave</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-between mt-6">
                    <button type="button" @click="prevStep()" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" @click="nextStep()" class="btn-primary">Next: Compensation <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- STEP 3: Compensation -->
            <div class="card p-6 mb-4" x-show="currentStep === 3" x-cloak>
                <h3 class="font-display font-bold text-gray-900 text-lg mb-5">Compensation</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Salary Type</label>
                        <select name="salary_type" class="form-select">
                            <option value="monthly">Monthly</option>
                            <option value="hourly">Hourly</option>
                            <option value="daily">Daily</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Base Salary (₦) <span class="text-red-500">*</span></label>
                        <input type="number" name="base_salary" class="form-input" placeholder="e.g. 350000" min="0" step="1000" value="<?= e($_POST['base_salary']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Currency</label>
                        <select name="currency" class="form-select">
                            <option value="NGN">NGN — Nigerian Naira</option>
                            <option value="USD">USD — US Dollar</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <div class="p-4 rounded-xl bg-blue-50 border border-blue-100">
                            <p class="text-sm text-blue-700 font-medium"><i class="fas fa-info-circle mr-2"></i>Salary components (housing, transport, pension etc.) can be assigned after the employee record is saved.</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-6">
                    <button type="button" @click="prevStep()" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" @click="nextStep()" class="btn-primary">Next: Bank & Tax <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- STEP 4: Bank & Tax -->
            <div class="card p-6 mb-4" x-show="currentStep === 4" x-cloak>
                <h3 class="font-display font-bold text-gray-900 text-lg mb-5">Bank & Tax Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div>
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-input" placeholder="e.g. Zenith Bank" value="<?= e($_POST['bank_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Account Number</label>
                        <input type="text" name="bank_account" class="form-input" placeholder="10-digit account number" maxlength="10" value="<?= e($_POST['bank_account']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Account Name</label>
                        <input type="text" name="bank_account_name" class="form-input" placeholder="Name on account" value="<?= e($_POST['bank_account_name']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Tax ID (TIN)</label>
                        <input type="text" name="tax_id" class="form-input" placeholder="Tax Identification Number" value="<?= e($_POST['tax_id']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">Pension ID (PFA)</label>
                        <input type="text" name="pension_id" class="form-input" placeholder="Pension Fund Account" value="<?= e($_POST['pension_id']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">BVN</label>
                        <input type="text" name="bvn" class="form-input" placeholder="Bank Verification Number" maxlength="11" value="<?= e($_POST['bvn']??'') ?>">
                    </div>
                    <div>
                        <label class="form-label">National ID (NIN)</label>
                        <input type="text" name="national_id" class="form-input" placeholder="National Identification Number" value="<?= e($_POST['national_id']??'') ?>">
                    </div>
                </div>

                <!-- Summary review -->
                <div class="mt-6 p-4 rounded-xl bg-gray-50 border border-gray-200">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Ready to save?</p>
                    <p class="text-xs text-gray-500">All required fields must be filled in steps 1–3. Bank & tax details can be added later from the employee profile.</p>
                </div>

                <div class="flex justify-between mt-6">
                    <button type="button" @click="prevStep()" class="btn-secondary"><i class="fas fa-arrow-left"></i> Back</button>
                    <div class="flex gap-3">
                        <a href="index.php" class="btn-secondary">Cancel</a>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-user-plus"></i> Save Employee
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
function addEmployee() {
    return {
        currentStep: 1,
        sidebarOpen: false,
        init() {
            gsap.from('#stepIndicator', { opacity:0, y:16, duration:.4, ease:'power2.out', delay:.1 });
        },
        nextStep() {
            if (this.currentStep < 4) {
                this.currentStep++;
                this.animateStep();
            }
        },
        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
                this.animateStep();
            }
        },
        animateStep() {
            this.$nextTick(() => {
                gsap.from('[x-show]', { opacity:0, y:12, duration:.35, ease:'power2.out' });
            });
        }
    }
}
</script>
</body>
</html>