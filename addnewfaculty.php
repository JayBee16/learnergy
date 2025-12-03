<?php
// -------------------- Session gate --------------------
session_start();
if (!isset($_SESSION["umail"]) || $_SESSION["umail"] === "") {
    header('Location:AdminLogin.php');
    exit;
}
$userid = $_SESSION["umail"];

// -------------------- Handle submit --------------------
$alert = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addnewfaculty'])) {

    include("database.php");

    // Basic sanitize
    $fname      = trim($_POST['fname'] ?? "");
    $email      = trim($_POST['email'] ?? "");
    $addrs      = trim($_POST['addrs'] ?? "");
    $gender     = trim($_POST['gender'] ?? "");
    $phno_raw   = preg_replace('/\D+/', '', $_POST['phno'] ?? "");
    $jdate      = trim($_POST['jdate'] ?? "");
    $city       = trim($_POST['city'] ?? "");
    $faname     = trim($_POST['faname'] ?? "");
    $emgc_raw   = preg_replace('/\D+/', '', $_POST['emergency'] ?? "");
    $pass       = trim($_POST['pass'] ?? "");

    $errors = [];

    // Required fields
    if ($fname === "" || $email === "" || $addrs === "" || $gender === "" ||
        $phno_raw === "" || $jdate === "" || $city === "" ||
        $faname === "" || $emgc_raw === "" || $pass === "") {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Simple date validation: YYYY-MM-DD
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $jdate)) {
        $errors[] = "Invalid joining date format.";
    }

    // 11-digit contact numbers
    if (!preg_match('/^\d{11}$/', $phno_raw) || !preg_match('/^\d{11}$/', $emgc_raw)) {
        $errors[] = "Contact and Emergency Contact must be exactly 11 digits (09XXXXXXXXX).";
    }

    if (empty($errors)) {

        // Generate unique 6-digit FID
        $fid = 0;
        for ($tries = 0; $tries < 5; $tries++) {
            $candidate = random_int(100000, 999999);

            $check = mysqli_prepare($connect, "SELECT 1 FROM facutlytable WHERE FID = ?");
            mysqli_stmt_bind_param($check, "i", $candidate);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) === 0) {
                $fid = $candidate;
                mysqli_stmt_close($check);
                break;
            }
            mysqli_stmt_close($check);
        }

        if ($fid === 0) {
            $errors[] = "Could not generate a unique Faculty ID. Please try again.";
        } else {
            $sql = "INSERT INTO facutlytable
                    (FID, FName, FaName, Email, Addrs, Gender, JDate, City, Pass, PhNo, EmergencyContact)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $ins = mysqli_prepare($connect, $sql);
            mysqli_stmt_bind_param(
                $ins,
                "issssssssss",
                $fid, $fname, $faname, $email, $addrs, $gender, $jdate, $city, $pass, $phno_raw, $emgc_raw
            );

            if (mysqli_stmt_execute($ins)) {
                $alert = "<div class='alert alert-success mt-3'>
                            <strong>Success!</strong> New Faculty Added. Faculty ID is:
                            <span class='fw-bold text-dark'>{$fid}</span>
                          </div>";
            } else {
                $errors[] = "New Faculty Adding Failure. " . htmlspecialchars(mysqli_error($connect));
            }

            mysqli_stmt_close($ins);
        }
    }

    if (!empty($errors)) {
        $alert = "<div class='alert alert-danger mt-3'><ul class='mb-0 ps-3'><li>"
               . implode("</li><li>", array_map('htmlspecialchars', $errors))
               . "</li></ul></div>";
    }

    mysqli_close($connect);
}

// -------------------- ADMIN HEAD --------------------
include('adminhead.php');
?>

<!-- ======================== STYLE ======================== -->
<style>
  :root{
    --green:#2ECC71;
    --border:#eeeeee;
  }

  body{
    background:#fafafa;
    font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;
  }

  /* PAGE CENTERING */
  .faculty-page-container{
    width:100%;
    display:flex;
    justify-content:center;
    padding:40px 20px;
  }

  .faculty-form-wrapper{
    width:100%;
    max-width:900px;
  }

  .card-like{
    background:#fff;
    border:1px solid var(--border);
    border-radius:14px;
    box-shadow:0 4px 16px rgba(0,0,0,.04);
    padding:35px 30px;
  }

  /* mas maluwag na spacing kada field */
  .field-group{
    margin-bottom:1.3rem;
  }
  @media (min-width:992px){
    .card-like{
      padding:40px 34px;
    }
    .field-group{
      margin-bottom:1.8rem;
    }
  }

  label{
    color:#565b61;
    font-size:.88rem;
    margin-bottom:.35rem;
  }

  .form-control,
  .form-select{
    border-radius:999px;
    padding:.7rem .9rem;
    font-size:.9rem;
  }

  .input-group-text{
    border-radius:999px 0 0 999px;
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
  }

  .welcome-admin{
    font-size:15px;
  }
  .welcome-admin .name{
    color:var(--green);
    font-weight:600;
  }

  .page-title{
    font-weight:700;
    font-size:26px;
  }

  /* RESPONSIVE */
  @media (max-width: 992px){
    .card-like{
      padding:28px 22px;
    }
  }
  @media (max-width: 767px){
    .page-title{ font-size:22px; }
  }
</style>

<!-- ======================== CONTENT ======================== -->
<div class="faculty-page-container">
  <div class="faculty-form-wrapper">

    <div class="text-center mb-4">
      <h1 class="welcome-admin mb-1">Welcome <span class="name">Admin</span></h1>
      <h3 class="page-title">Add New Faculty</h3>
    </div>

    <?php if ($alert) echo $alert; ?>

    <!-- FORM -->
    <form method="POST" class="row g-4 card-like mx-auto">

      <!-- LEFT COLUMN -->
      <div class="col-12 col-lg-6">

        <div class="field-group">
          <label class="form-label fw-semibold">Enter your First Name</label>
          <input type="text" class="form-control" name="fname" placeholder="Dan Isaac" required>
        </div>

        <div class="field-group">
          <label class="form-label fw-semibold">Enter your Address</label>
          <input type="text" class="form-control" name="addrs" placeholder="Caypombo, Santa Maria" required>
        </div>

        <div class="field-group">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">City / Province</label>
              <input type="text" class="form-control" name="city" placeholder="Bulacan" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Gender</label>
              <select class="form-select pill" name="gender" required>
                <option selected disabled>Choose</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
              </select>
            </div>
          </div>
        </div>

        <div class="field-group">
          <label class="form-label fw-semibold">Joining Date</label>
          <input type="date" class="form-control" name="jdate" required>
        </div>

      </div>

      <!-- RIGHT COLUMN -->
      <div class="col-12 col-lg-6">

        <div class="field-group">
          <label class="form-label fw-semibold">Enter your contact number</label>
          <div class="input-group">
            <span class="input-group-text">+63</span>
            <input type="tel" class="form-control"
                   name="phno" maxlength="11" placeholder="9XXXXXXXXX"
                   oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);"
                   required>
          </div>
        </div>

        <div class="field-group">
          <label class="form-label fw-semibold">Enter your email</label>
          <input type="email" class="form-control" name="email" placeholder="abc12@gmail.com" required>
        </div>

        <div class="field-group">
          <label class="form-label fw-semibold">Emergency Contact Name</label>
          <input type="text" class="form-control" name="faname" placeholder="Tatay" required>
        </div>

        <div class="field-group">
          <label class="form-label fw-semibold">Emergency Contact</label>
          <div class="input-group">
            <span class="input-group-text">+63</span>
            <input type="tel" class="form-control"
                   name="emergency" maxlength="11" placeholder="9XXXXXXXXX"
                   oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11);"
                   required>
          </div>
        </div>

        <div class="field-group">
          <label class="form-label fw-semibold">Enter your Password</label>
          <input type="password" class="form-control" name="pass" placeholder="********" required>
        </div>

      </div>

      <div class="col-12 text-center my-3">
        <button type="submit" name="addnewfaculty" class="btn btn-outline-success btn-submit px-4 py-2">
          + Submit Details
        </button>
      </div>

    </form>

  </div>
</div>

<!-- FOOTER -->
<?php include('allfoot.php'); ?>
