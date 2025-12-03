<?php
session_start();

if (empty($_SESSION["umail"])) {
  header('Location:AdminLogin.php');
  exit;
}
$userid = $_SESSION["umail"];
include('adminhead.php');
include('database.php');

/* ---------- fetch student by ENo ---------- */
$eno = isset($_GET['eno']) ? (int)$_GET['eno'] : 0;

$toast = null;

/* ---------- handle POST update FIRST ---------- */
if (isset($_POST['update'])) {
  $FName   = trim($_POST['fname']);
  $LName   = trim($_POST['lname']);
  $Addrs   = trim($_POST['addrs']);
  $Gender  = $_POST['gender'] ?? '';
  $grade   = (int)($_POST['grade'] ?? 0);
  $section = (int)($_POST['section'] ?? 0);

  $DOB_y = (int)($_POST['dob_year'] ?? 0);
  $DOB_m = (int)($_POST['dob_month'] ?? 0);
  $DOB_d = (int)($_POST['dob_day'] ?? 0);

  $PhNo        = trim($_POST['phno']);
  $Eid         = trim($_POST['email']); // readonly in UI
  $FaName      = trim($_POST['guardianname']);
  $Emergency   = trim($_POST['emergency']);
  $Pass        = trim($_POST['pass']);

  // Build Course + DOB kahit ano pa pili (DB ang magtanggap)
  $Course = "Grade $grade - Section $section";
  if ($grade > 0 && $grade < 3) {
    $Course .= " (assisted)";
  }
  $DOB = sprintf("%04d/%02d/%02d", $DOB_y ?: 0, $DOB_m ?: 0, $DOB_d ?: 0);

  // sanitization
  $FName     = mysqli_real_escape_string($connect, $FName);
  $LName     = mysqli_real_escape_string($connect, $LName);
  $Addrs     = mysqli_real_escape_string($connect, $Addrs);
  $Gender    = mysqli_real_escape_string($connect, $Gender);
  $Course    = mysqli_real_escape_string($connect, $Course);
  $DOB       = mysqli_real_escape_string($connect, $DOB);
  $PhNo      = mysqli_real_escape_string($connect, $PhNo);
  $Eid       = mysqli_real_escape_string($connect, $Eid);
  $FaName    = mysqli_real_escape_string($connect, $FaName);
  $Emergency = mysqli_real_escape_string($connect, $Emergency);
  $Pass      = mysqli_real_escape_string($connect, $Pass);

  $sql = "UPDATE studenttable SET
            FName='$FName', LName='$LName', FaName='$FaName',
            EmergencyContact='$Emergency', Addrs='$Addrs', Gender='$Gender',
            Course='$Course', DOB='$DOB', PhNo='$PhNo',
            Pass='$Pass', Eid='$Eid'
          WHERE ENo=$eno";

  if (mysqli_query($connect, $sql)) {
    $toast = ['type'=>'success','msg'=>'Successfully Updated!'];
  } else {
    // para kitang-kita kung may mali sa query / schema
    $toast = ['type'=>'error','msg'=>'Update failed: '.mysqli_error($connect)];
  }
}

/* ---------- ALWAYS fetch latest row after possible update ---------- */
$res = mysqli_query($connect, "SELECT * FROM studenttable WHERE ENo = $eno");
if (!$res || !($row = mysqli_fetch_assoc($res))) {
  echo "<div class='container narrow mt-4'><div class='alert alert-danger'>Student not found.</div></div>";
  include('allfoot.php'); exit;
}

/* ---------- derive grade/section from Course (from latest row) ---------- */
$gradeVal = $sectionVal = "";
if (preg_match('/Grade\s+(\d+)\s*-\s*Section\s+(\d+)/i', (string)$row['Course'], $m)) {
  $gradeVal   = $m[1];
  $sectionVal = $m[2];
}

/* ---------- parse DOB parts (from latest row) ---------- */
$dobYear = $dobMonth = $dobDay = "";
if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', (string)$row['DOB'], $dm)) {
  $dobYear  = (int)$dm[1];
  $dobMonth = (int)$dm[2];
  $dobDay   = (int)$dm[3];
}
$yrNow   = (int)date('Y');
$yrStart = min($dobYear ?: $yrNow-20, $yrNow-20);
$yrEnd   = max($dobYear ?: $yrNow, $yrNow);
?>
<style>
  :root {
    --ink:#0e1412; --sub:#5b6a62; --line:#e7ece9;
    --green:#2aa15b; --green-dark:#157a3f; --bg:#f8fbf9;
  }
  .narrow { max-width: 980px; margin: 0 auto; padding: 0 12px; }
  .page-head { display:flex; align-items:center; gap:10px; margin:16px 0 6px; }
  .page-head .welcome { color:var(--sub); font-size:14px; }
  .page-head .welcome a { color:#1ea34a; font-weight:700; text-decoration:none; }
  h2.title { text-align:center; font-weight:700; font-size:18px; color:var(--ink); margin:6px 0 14px; }
  h2.title span { color:#1ea34a; }

  .card { background:#fff; border:1px solid var(--line); border-radius:14px; padding:18px 18px 8px; }

  .grid { display:grid; grid-template-columns: 1fr 1fr; gap:18px 24px; }
  .full { grid-column: 1 / -1; }
  @media (max-width: 860px){ .grid { grid-template-columns: 1fr; } }

  .fg label { display:block; font-weight:700; font-size:12px; color:var(--sub); margin:0 0 6px; }
  .input, select.form-control, .selectlike, .input-group {
    width:100%; border:1px solid var(--line); border-radius:999px; padding:10px 14px;
    font-size:13px; outline:none; transition:box-shadow .15s ease,border-color .15s ease; background:#fff;
  }
  .input:focus, .input-group:focus-within, select.form-control:focus {
    border-color:#bfe8cf; box-shadow:0 0 0 3px #e7f7ee;
  }
  textarea.input { border-radius:12px; min-height:44px; resize:vertical; }

  .row2 { display:flex; gap:12px; }
  .row2 > * { flex:1; }

  .hint { color:#8a9891; font-size:11px; margin-top:4px; }

  .input-wrap { position:relative; }
  .input-wrap .dot {
    position:absolute; right:10px; top:50%; transform:translateY(-50%);
    width:22px; height:22px; border-radius:999px; background:#0c6640; color:#fff;
    display:grid; place-items:center; font-size:11px;
  }

  .actions { display:flex; justify-content:center; margin:12px 0 6px; }
  .btn-primary {
    border:none; background:linear-gradient(180deg, var(--green), var(--green-dark));
    color:#fff; padding:10px 24px; border-radius:10px; font-weight:700; letter-spacing:.2px;
  }

  .toast {
    position:fixed; top:16px; left:50%; transform:translateX(-50%);
    background:#fff; border:1px solid var(--line); border-radius:999px; padding:10px 16px;
    font-size:13px; color:#0e1412; box-shadow:0 8px 20px rgba(0,0,0,.06); z-index:1000;
    display:flex; align-items:center; gap:8px;
  }
  .toast.success { border-color:#cbeedb; }
  .badge-dot { width:8px; height:8px; border-radius:999px; background:#26b05f; display:inline-block; }
  .toast.error .badge-dot { background:#e24c4c; }

  select.form-control {
    appearance:none;
    background-image:linear-gradient(45deg, transparent 50%, #1b5d44 50%),
                     linear-gradient(135deg, #1b5d44 50%, transparent 50%);
    background-position: calc(100% - 18px) calc(1em + 2px),
                         calc(100% - 13px) calc(1em + 2px);
    background-size:5px 5px,5px 5px;
    background-repeat:no-repeat;
  }
</style>

<div class="narrow">
  <div class="page-head">
    <div class="welcome">Welcome <a href="welcomeadmin.php">Admin</a></div>
  </div>
  <h2 class="title">Update <span>Student</span></h2>

  <?php if ($toast): ?>
    <div class="toast <?= $toast['type'] ?>">
      <span class="badge-dot"></span> <?= htmlspecialchars($toast['msg']) ?>
    </div>
    <script>setTimeout(()=>{document.querySelector('.toast')?.remove()},2200);</script>
  <?php endif; ?>

  <div class="card">
    <div class="fg full" style="margin-bottom:6px;">
      <label>Enrollment no:</label>
      <div style="color:#1ea34a; font-weight:800;"><?= htmlspecialchars($row['ENo']); ?></div>
    </div>

    <form method="POST" id="updateform" class="grid">
      <!-- name -->
      <div class="fg">
        <label>Enter your New Name</label>
        <div class="row2">
          <input class="input" type="text" name="fname" placeholder="First name"
                 value="<?= htmlspecialchars($row['FName']) ?>" required>
          <input class="input" type="text" name="lname" placeholder="Last name"
                 value="<?= htmlspecialchars($row['LName']) ?>" required>
        </div>
      </div>

      <!-- contact -->
      <div class="fg">
        <label>Enter your New contact number</label>
        <div class="input-wrap">
          <input class="input" id="phno" name="phno" type="tel" inputmode="numeric"
                 maxlength="11" minlength="0"
                 value="<?= htmlspecialchars($row['PhNo']) ?>"
                 oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);">
          <span class="dot">●</span>
        </div>
        <div class="hint">Example: 09XXXXXXXXX</div>
      </div>

      <!-- address -->
      <div class="fg">
        <label>Enter your Address</label>
        <input class="input" type="text" name="addrs"
               value="<?= htmlspecialchars($row['Addrs']) ?>" required>
      </div>

      <!-- email -->
      <div class="fg">
        <label>Enter your New email</label>
        <input class="input" type="text" name="email"
               value="<?= htmlspecialchars($row['Eid']) ?>" readonly>
      </div>

      <!-- gender -->
      <div class="fg">
        <label>Gender</label>
        <select name="gender" class="form-control" required>
          <option value="Male"   <?= $row['Gender']==='Male'?'selected':'' ?>>Male</option>
          <option value="Female" <?= $row['Gender']==='Female'?'selected':'' ?>>Female</option>
        </select>
      </div>

      <!-- guardian -->
      <div class="fg">
        <label>Update Guardian Name</label>
        <input class="input" type="text" name="guardianname"
               value="<?= htmlspecialchars($row['FaName']) ?>" required>
      </div>

      <!-- grade & section -->
      <div class="fg">
        <label>Grade and Section</label>
        <div class="row2">
          <select name="grade" class="form-control" required>
            <option value="" disabled <?= $gradeVal===''?'selected':'' ?>>Grade</option>
            <?php for($g=1;$g<=10;$g++): ?>
              <option value="<?= $g ?>" <?= (string)$g===(string)$gradeVal?'selected':'' ?>><?= "Grade $g" ?></option>
            <?php endfor; ?>
          </select>
          <select name="section" class="form-control" required>
            <option value="" disabled <?= $sectionVal===''?'selected':'' ?>>Section</option>
            <?php for($s=1;$s<=10;$s++): ?>
              <option value="<?= $s ?>" <?= (string)$s===(string)$sectionVal?'selected':'' ?>><?= "Section $s" ?></option>
            <?php endfor; ?>
          </select>
        </div>
      </div>

      <!-- emergency -->
      <div class="fg">
        <label>Emergency Contact</label>
        <div class="input-wrap">
          <input class="input" id="emergency" name="emergency" type="tel" inputmode="numeric"
                 maxlength="11" minlength="0"
                 value="<?= htmlspecialchars($row['EmergencyContact']) ?>"
                 oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);">
          <span class="dot">●</span>
        </div>
        <div class="hint">Example: 09XXXXXXXXX</div>
      </div>

      <!-- DOB -->
      <div class="fg">
        <label>Date of Birth</label>
        <div class="row2">
          <select class="form-control" id="dob_year" name="dob_year" required>
            <option value="" disabled <?= empty($dobYear)?'selected':'' ?>>YYYY</option>
            <?php for($y=$yrStart;$y<=$yrEnd;$y++): ?>
              <option value="<?= $y ?>" <?= $y===(int)$dobYear?'selected':'' ?>><?= $y ?></option>
            <?php endfor; ?>
          </select>

          <select class="form-control" id="dob_month" name="dob_month" required>
            <option value="" disabled <?= empty($dobMonth)?'selected':'' ?>>MM</option>
            <?php for($m=1;$m<=12;$m++): ?>
              <option value="<?= $m ?>" <?= $m===(int)$dobMonth?'selected':'' ?>><?= sprintf('%02d',$m) ?></option>
            <?php endfor; ?>
          </select>

          <select class="form-control" id="dob_day" name="dob_day" required>
            <option value="" disabled <?= empty($dobDay)?'selected':'' ?>>DD</option>
            <?php for($d=1;$d<=31;$d++): ?>
              <option value="<?= $d ?>" <?= $d===(int)$dobDay?'selected':'' ?>><?= sprintf('%02d',$d) ?></option>
            <?php endfor; ?>
          </select>
        </div>
      </div>

      <!-- password -->
      <div class="fg">
        <label>Enter your New Password</label>
        <input class="input" type="text" name="pass"
               value="<?= htmlspecialchars($row['Pass']) ?>" required>
      </div>

      <!-- submit -->
      <div class="actions full">
        <button type="submit" name="update" class="btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
