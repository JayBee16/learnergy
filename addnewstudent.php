<?php
// -------------------------------------------
// Session gate
// -------------------------------------------
session_start();
if (!isset($_SESSION["umail"]) || $_SESSION["umail"] === "") {
    header('Location: AdminLogin.php');
    exit;
}
$userid = $_SESSION["umail"];

// -------------------------------------------
// Handle submit
// -------------------------------------------
$alert = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addnews'])) {
    include("database.php");

    // Sanitize inputs (basic)
    $fname   = trim($_POST['fname'] ?? "");
    $lname   = trim($_POST['lname'] ?? "");
    $faname  = trim($_POST['faname'] ?? "");
    $addrs   = trim($_POST['addrs'] ?? "");
    $gender  = trim($_POST['gender'] ?? "");
    $grade   = trim($_POST['grade'] ?? "");
    $section = trim($_POST['section'] ?? "");
    $email   = trim($_POST['email'] ?? "");
    $pass    = trim($_POST['pass'] ?? "");

    // Contacts (digits only; store as 11-digit string)
    $phno_raw  = preg_replace('/\D+/', '', $_POST['phno'] ?? "");
    $emgc_raw  = preg_replace('/\D+/', '', $_POST['emergencycontact'] ?? "");

    // DOB pieces
    $dob_year  = (int)($_POST['dob_year'] ?? 0);
    $dob_month = (int)($_POST['dob_month'] ?? 0);
    $dob_day   = (int)($_POST['dob_day'] ?? 0);

    // Build Course label as in your schema
    $course = "Grade $grade - Section $section";
    if (is_numeric($grade) && (int)$grade < 3) {
        $course .= " (assisted)";
    }

    // Validate server-side
    $errors = [];

    if ($fname === "" || $lname === "" || $addrs === "" || $gender === "" || $grade === "" || $section === "" || $email === "" || $pass === "" || $faname === "") {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (!checkdate($dob_month, $dob_day, $dob_year)) {
        $errors[] = "Invalid Date of Birth.";
    }
    $dob = sprintf("%04d/%02d/%02d", $dob_year, $dob_month, $dob_day);

    if (!preg_match('/^\d{11}$/', $phno_raw) || !preg_match('/^\d{11}$/', $emgc_raw)) {
        $errors[] = "Contact numbers must be exactly 11 digits (e.g., 09XXXXXXXXX).";
    }

    if (empty($errors)) {
        // Uniqueness: email
        $stmt = mysqli_prepare($connect, "SELECT 1 FROM studenttable WHERE Eid = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($exists) {
            $errors[] = "Email already exists. Please use a different email address.";
        } else {
            // Generate unique 6-digit ENo
            $enrolmentNumber = 0;
            for ($tries = 0; $tries < 5; $tries++) {
                $candidate = random_int(100000, 999999);
                $chk = mysqli_prepare($connect, "SELECT 1 FROM studenttable WHERE ENo = ?");
                mysqli_stmt_bind_param($chk, "s", $candidate);
                mysqli_stmt_execute($chk);
                mysqli_stmt_store_result($chk);
                if (mysqli_stmt_num_rows($chk) === 0) {
                    $enrolmentNumber = $candidate;
                    mysqli_stmt_close($chk);
                    break;
                }
                mysqli_stmt_close($chk);
            }
            if ($enrolmentNumber === 0) {
                $errors[] = "Could not generate a unique enrolment number. Please try again.";
            } else {
                // Insert (prepared)
                $sql = "INSERT INTO studenttable 
                        (ENo, FName, LName, Addrs, Gender, Course, DOB, PhNo, Eid, FaName, EmergencyContact, Pass)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $ins = mysqli_prepare($connect, $sql);
                mysqli_stmt_bind_param(
                    $ins, "isssssssssss",
                    $enrolmentNumber, $fname, $lname, $addrs, $gender, $course, $dob, $phno_raw, $email, $faname, $emgc_raw, $pass
                );
                if (mysqli_stmt_execute($ins)) {
                    $alert = "<div class='alert alert-success mt-3'><strong>Admission Confirmed!</strong> Enrolment Number is: <span class='text-dark fw-bold'>{$enrolmentNumber}</span></div>";
                } else {
                    $errors[] = "Admission Failure. " . htmlspecialchars(mysqli_error($connect));
                }
                mysqli_stmt_close($ins);
            }
        }
    }

    if (!empty($errors)) {
        $alert = "<div class='alert alert-danger mt-3'><ul style='margin:0;padding-left:1rem;'>" .
                 "<li>" . implode("</li><li>", array_map('htmlspecialchars', $errors)) . "</li></ul></div>";
    }

    if (isset($connect)) {
        mysqli_close($connect);
    }
}

// ✅ HEADER
include 'adminhead.php';
?>

<style>
  :root{
    --green:#2ECC71;
    --border:#eeeeee;
  }
  body{
    background:#fafafa;
    font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial;
  }
  .card-like{
    background:#fff;
    border:1px solid var(--border);
    border-radius:14px;
    box-shadow:0 4px 16px rgba(0,0,0,.04);
  }
  .form-wrap{
    padding:1.8rem 1.5rem;
  }
  @media (min-width:992px){
    .form-wrap{
      padding:2.4rem 2.6rem;
    }
  }

  /* mas maluwag na spacing per field */
  .field-group{
    margin-bottom:1.3rem;
  }
  @media (min-width:992px){
    .field-group{
      margin-bottom:1.8rem;
    }
  }

  label{
    color:#565b61;
    font-size:.88rem;
    margin-bottom:.35rem;
  }
  .form-control,.form-select{
    border-radius:12px;
    padding:.7rem .9rem;
  }
  .pill{
    border-radius:999px !important;
  }
  .btn-submit{
    border-radius:10px;
    font-weight:600;
  }
  .btn-outline-success{
    --bs-btn-color:var(--green);
    --bs-btn-border-color:var(--green);
  }
  .btn-outline-success:hover{
    background:var(--green);
    color:#fff;
    border-color:var(--green);
  }
  .page-title{
    font-weight:700;
  }
  .welcome-admin{
    color:#000;
  }
  .welcome-admin .name{
    color:var(--green);
    font-weight:600;
  }
</style>

<div class="container py-4">

  <!-- Top headers -->
  <div class="d-flex justify-content-between align-items-center">
    <h1 class="welcome-admin mb-0">Welcome <span class="name">Admin</span></h1>
  </div>
  <h3 class="text-center my-3 page-title">Add New Student</h3>

  <!-- Alerts -->
  <?php if ($alert) echo $alert; ?>

  <!-- Form -->
  <form method="POST" class="row g-4 card-like form-wrap mx-auto">
    <!-- LEFT COLUMN -->
    <div class="col-12 col-lg-6">

      <div class="field-group">
        <label class="form-label fw-semibold">Enter your First Name</label>
        <input type="text" class="form-control" name="fname" placeholder="Dan Isaac" required>
      </div>

      <div class="field-group">
        <label class="form-label fw-semibold">Enter your Last Name</label>
        <input type="text" class="form-control" name="lname" placeholder="Salanatin" required>
      </div>

      <div class="field-group">
        <label class="form-label fw-semibold">Enter your Address</label>
        <input type="text" class="form-control" name="addrs" placeholder="Santa Maria, Bulacan." required>
      </div>

      <div class="field-group">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Gender</label>
            <select class="form-select pill" name="gender" required>
              <option selected disabled>Choose</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Grade and Section</label>
            <div class="d-flex gap-2">
              <select class="form-select pill" name="grade" required>
                <option value="" disabled selected>Grade</option>
                <?php for ($g=1; $g<=10; $g++): ?>
                  <option value="<?php echo $g;?>"><?php echo $g;?></option>
                <?php endfor; ?>
              </select>
              <select class="form-select pill" name="section" required>
                <option value="" disabled selected>Sec</option>
                <?php for ($s=1; $s<=10; $s++): ?>
                  <option value="<?php echo $s;?>"><?php echo $s;?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>
        </div>
      </div>

      <div class="field-group">
        <label class="form-label fw-semibold">Date of Birth</label>
        <div class="d-flex gap-2 flex-wrap">
          <select class="form-select" name="dob_year" id="dob_year" required>
            <option value="" disabled selected>YYYY</option>
            <?php
              $currentYear = (int)date('Y');
              for ($y=$currentYear-20; $y<=$currentYear; $y++) {
                echo "<option value=\"$y\">$y</option>";
              }
            ?>
          </select>
          <select class="form-select" name="dob_month" id="dob_month" required>
            <option value="" disabled selected>MM</option>
            <?php for ($m=1;$m<=12;$m++): ?>
              <option value="<?php echo $m;?>"><?php echo sprintf("%02d",$m);?></option>
            <?php endfor; ?>
          </select>
          <select class="form-select" name="dob_day" id="dob_day" required>
            <option value="" disabled selected>DD</option>
            <!-- days filled by JS -->
          </select>
        </div>
        <small class="text-muted">Saved as YYYY/MM/DD (e.g., 2009/12/15)</small>
      </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="col-12 col-lg-6">

      <div class="field-group">
        <label class="form-label fw-semibold">Enter your contact number</label>
        <div class="input-group">
          <span class="input-group-text">+63</span>
          <input type="tel" class="form-control" name="phno" placeholder="9XXXXXXXXX" maxlength="11"
                 oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);" required>
          <span class="input-group-text">
            <!-- shield svg -->
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7a7a7a" class="bi bi-shield-check" viewBox="0 0 16 16">
              <path d="M5.338 1.59a61 61 0 0 0 5.324 0l3.498.253a.5.5 0 0 1 .459.5c0 2.223-.353 4.062-1.059 5.52-.693 1.43-1.69 2.552-2.988 3.36a9.6 9.6 0 0 1-2.838 1.12.5.5 0 0 1-.234 0 9.6 9.6 0 0 1-2.838-1.12C2.665 9.915 1.668 8.793.975 7.363.269 5.905-.084 4.066-.084 1.842a.5.5 0 0 1 .459-.5l3.498-.253z"/>
              <path d="M10.854 5.146a.5.5 0 0 1 0 .708L7.707 9l-1.5-1.5a.5.5 0 1 1 .707-.707L7.707 7.793l2.44-2.647a.5.5 0 0 1 .707 0z"/>
            </svg>
          </span>
        </div>
        <small class="text-muted">Enter 11 digits (09XXXXXXXXX)</small>
      </div>

      <div class="field-group">
        <label class="form-label fw-semibold">Enter your email</label>
        <input type="email" class="form-control" name="email" placeholder="abc12@gmail.com" required>
      </div>

      <div class="field-group">
        <label class="form-label fw-semibold">Enter Guardian Name</label>
        <input type="text" class="form-control" name="faname" placeholder="Tatay" required>
      </div>

      <div class="field-group">
        <label class="form-label fw-semibold">Emergency Contact</label>
        <div class="input-group">
          <span class="input-group-text">+63</span>
          <input type="tel" class="form-control" name="emergencycontact" placeholder="9XXXXXXXXX" maxlength="11"
                 oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);" required>
          <span class="input-group-text">
            <!-- shield svg -->
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7a7a7a" class="bi bi-shield-check" viewBox="0 0 16 16">
              <path d="M5.338 1.59a61 61 0 0 0 5.324 0l3.498.253a.5.5 0 0 1 .459.5c0 2.223-.353 4.062-1.059 5.52-.693 1.43-1.69 2.552-2.988 3.36a9.6 9.6 0 0 1-2.838 1.12.5.5 0 0 1-.234 0 9.6 9.6 0 0 1-2.838-1.12C2.665 9.915 1.668 8.793.975 7.363.269 5.905-.084 4.066-.084 1.842a.5.5 0 0 1 .459-.5l3.498-.253z"/>
              <path d="M10.854 5.146a.5.5 0 0 1 0 .708L7.707 9l-1.5-1.5a.5.5 0 1 1 .707-.707L7.707 7.793l2.44-2.647a.5.5 0 0 1 .707 0z"/>
            </svg>
          </span>
        </div>
      </div>

      <div class="field-group">
        <label class="form-label fw-semibold">Enter your Password</label>
        <input type="password" class="form-control" name="pass" placeholder="********" required>
      </div>

    </div>

    <div class="col-12 text-center my-3">
      <button type="submit" name="addnews" class="btn btn-outline-success btn-submit px-4 py-2">
        + Submit Details
      </button>
    </div>
  </form>
</div>

<script>
  // Populate days for selected year+month (leap years handled)
  function updateDays(){
    const y = parseInt(document.getElementById('dob_year').value);
    const m = parseInt(document.getElementById('dob_month').value);
    const daySel = document.getElementById('dob_day');
    daySel.innerHTML = '<option value="" disabled selected>DD</option>';
    if(!y || !m) return;
    const max = new Date(y, m, 0).getDate();
    for(let d=1; d<=max; d++){
      const opt = document.createElement('option');
      opt.value = d;
      opt.textContent = String(d).padStart(2,'0');
      daySel.appendChild(opt);
    }
  }
  document.getElementById('dob_year').addEventListener('change', updateDays);
  document.getElementById('dob_month').addEventListener('change', updateDays);
</script>

<?php
include 'allfoot.php';
?>
