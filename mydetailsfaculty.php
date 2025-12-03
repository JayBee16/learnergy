<?php
session_start();

if (empty($_SESSION["fidx"])) {
  header('Location:facultylogin');
  exit();
}

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

/* ---------- Get faculty id from query ---------- */
if (!isset($_REQUEST['myfid']) || $_REQUEST['myfid'] === '') {
  echo "<div class='container' style='max-width:960px;margin:24px auto'><div class='alert alert-danger'>Invalid request: faculty id missing.</div></div>";
  include('allfoot.php'); exit;
}
$fid = mysqli_real_escape_string($connect, $_REQUEST['myfid']);

/* ---------- Fetch row ---------- */
$sql = "SELECT * FROM facutlytable WHERE FID='$fid' LIMIT 1";
$res = mysqli_query($connect, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
  echo "<div class='container' style='max-width:960px;margin:24px auto'><div class='alert alert-warning'>No faculty found for ID ".htmlspecialchars($fid).".</div></div>";
  include('allfoot.php'); exit;
}
$row = mysqli_fetch_assoc($res);

/* ---------- Utility: table columns so we only update what's present ---------- */
$cols = [];
$colRes = mysqli_query($connect, "SHOW COLUMNS FROM facutlytable");
while ($c = mysqli_fetch_assoc($colRes)) { $cols[strtolower($c['Field'])] = true; }

/* ---------- Handle update ---------- */
$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_faculty'])) {
  // collect inputs
  $FName   = mysqli_real_escape_string($connect, $_POST['FName'] ?? '');
  $LName   = mysqli_real_escape_string($connect, $_POST['LName'] ?? ''); // optional if table has LName
  $Addrs   = mysqli_real_escape_string($connect, $_POST['Addrs'] ?? '');
  $City    = mysqli_real_escape_string($connect, $_POST['City'] ?? '');
  $Gender  = mysqli_real_escape_string($connect, $_POST['Gender'] ?? '');
  $JDate   = mysqli_real_escape_string($connect, $_POST['JDate'] ?? '');
  $PhNo    = mysqli_real_escape_string($connect, $_POST['PhNo'] ?? '');
  $Email   = mysqli_real_escape_string($connect, $_POST['Email'] ?? '');
  $FaName  = mysqli_real_escape_string($connect, $_POST['FaName'] ?? '');
  $Emerg   = mysqli_real_escape_string($connect, $_POST['EmergencyContact'] ?? '');
  $Password= $_POST['Password'] ?? ''; // optional; handled only if column exists

  $sets = [];
  if (isset($cols['fname']))  $sets[] = "FName='$FName'";
  if ($LName !== '' && isset($cols['lname'])) $sets[] = "LName='$LName'";
  if (isset($cols['addrs']))  $sets[] = "Addrs='$Addrs'";
  if (isset($cols['city']))   $sets[] = "City='$City'";
  if (isset($cols['gender'])) $sets[] = "Gender='$Gender'";
  if (isset($cols['jdate']))  $sets[] = "JDate='$JDate'";
  if (isset($cols['phno']))   $sets[] = "PhNo='$PhNo'";
  if (isset($cols['email']))  $sets[] = "Email='$Email'";
  if (isset($cols['faname'])) $sets[] = "FaName='$FaName'";
  if (isset($cols['emergencycontact'])) $sets[] = "EmergencyContact='$Emerg'";

  // update password only if column exists & provided (PLAIN TEXT, no hash)
  if (trim($Password) !== '' && (isset($cols['password']) || isset($cols['pass']))) {
    $plain = mysqli_real_escape_string($connect, $Password);
    if (isset($cols['password'])) $sets[] = "Password='$plain'";
    if (isset($cols['pass']))     $sets[] = "Pass='$plain'";
  }

  if (!empty($sets)) {
    $upd = "UPDATE facutlytable SET ".implode(', ', $sets)." WHERE FID='$fid' LIMIT 1";
    if (mysqli_query($connect, $upd)) {
      $flash = "Details updated successfully.";
      // refresh row
      $res = mysqli_query($connect, $sql);
      $row = mysqli_fetch_assoc($res);
    } else {
      $flash = "Update failed: ".mysqli_error($connect);
    }
  } else {
    $flash = "Nothing to update.";
  }
}

/* ---------- Helpers for fields ---------- */
$val = function($k, $fallback='') use (&$row) {
  return htmlspecialchars($row[$k] ?? $fallback);
};
?>
<style>
  :root{
    --green:#1fb85c;
    --green-600:#16a34a;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --bg:#ffffff;
  }
  .shell{ max-width:980px; margin:28px auto 56px; padding:0 16px; }
  .bar{ display:flex; justify-content:space-between; align-items:flex-start; gap:16px; margin-bottom:10px; }
  .welcome{ font-size:18px; color:var(--text); font-weight:500; }
  .welcome .name{ color:var(--green-600); font-weight:700; display:block; }
  .title{ text-align:center; flex:1; }
  .title .t{ font-weight:800; color:var(--text); }
  .fid{ font-size:12px; color:var(--muted); }
  .fid .val{ color:#10b981; font-weight:800; }
  .card{ background:var(--bg); border:1px solid var(--border); border-radius:14px; padding:18px; }
  .grid{ display:grid; grid-template-columns: 1fr 1fr; gap:14px 18px; margin-top:6px; }
  .field label{ display:block; font-size:12px; color:var(--muted); margin:4px 0 6px; }
  .input, .select{
    width:100%; border:1px solid var(--border); background:#fff; padding:10px 12px; height:36px;
    border-radius:10px; font-size:13px; color:var(--text);
  }
  .input:focus, .select:focus{ outline:none; border-color:#a7f3d0; box-shadow:0 0 0 3px rgba(16,185,129,.15); }
  .actions{ display:flex; justify-content:space-between; gap:10px; margin-top:16px; }
  .btn{
    height:36px; padding:0 18px; border-radius:10px; border:1px solid var(--border);
    background:#f9fafb; color:var(--text); font-weight:700; font-size:13px; text-decoration:none; display:inline-flex; align-items:center;
  }
  .btn:hover{ background:#eef2f7; }
  .btn-primary{ background:var(--bg); border:1px solid #34d399; color:#059669; }
  .btn-primary:hover{ background:#ecfdf5; }
  .alert{ margin:10px 0 0; padding:10px 12px; border-radius:10px; font-size:14px; }
  .alert-success{ background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; }
  .alert-danger{ background:#fef2f2; border:1px solid #fecaca; color:#7f1d1d; }
  @media (max-width:720px){ .bar{flex-direction:column; align-items:flex-start;} .grid{grid-template-columns:1fr;} .actions{flex-direction:column-reverse;} .btn, .btn-primary{width:100%;} }
</style>

<div class="shell">
  <div class="bar">
    <div class="welcome">
      Welcome Faculty:
      <span class="name"><?php echo htmlspecialchars($fname); ?></span>
    </div>
    <div class="title">
      <div class="t">My Details</div>
      <div class="fid">Faculty ID: <span class="val"><?php echo htmlspecialchars($row['FID']); ?></span></div>
    </div>
    <div style="width:132px;"></div>
  </div>

  <?php if ($flash): ?>
    <div class="alert <?php echo (strpos($flash,'failed')!==false ? 'alert-danger' : 'alert-success'); ?>">
      <?php echo htmlspecialchars($flash); ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <form method="POST">
      <div class="grid">
        <!-- Left column -->
        <div class="field">
          <label>Enter your New Full Name</label>
          <!-- readonly para hindi na mae-edit pero visible pa -->
          <input class="input" type="text" name="FName" value="<?php echo $val('FName'); ?>" required readonly>
        </div>

        <div class="field">
          <label>Enter your New contact number</label>
          <input class="input" type="text" name="PhNo" value="<?php echo $val('PhNo'); ?>">
        </div>

        <div class="field">
          <label>Enter your New email</label>
          <input class="input" type="email" name="Email" value="<?php echo $val('Email'); ?>">
        </div>

        <div class="field">
          <label>Enter your New Address</label>
          <input class="input" type="text" name="Addrs" value="<?php echo $val('Addrs'); ?>">
        </div>

        <div class="field">
          <label>Emergency Contact Name</label>
          <input class="input" type="text" name="FaName" value="<?php echo $val('FaName'); ?>">
        </div>

        <div class="field">
          <label>City / Province</label>
          <input class="input" type="text" name="City" value="<?php echo $val('City'); ?>">
        </div>

        <div class="field">
          <label>Emergency Contact</label>
          <input class="input" type="text" name="EmergencyContact" value="<?php echo $val('EmergencyContact'); ?>">
        </div>

        <div class="field">
          <label>Gender</label>
          <select class="select" name="Gender">
            <?php
              $gcur = strtolower($row['Gender'] ?? '');
              $opts = ['Male','Female','Other'];
              foreach ($opts as $g) {
                $sel = ($gcur === strtolower($g)) ? 'selected' : '';
                echo "<option value='".htmlspecialchars($g)."' $sel>$g</option>";
              }
            ?>
          </select>
        </div>

        <div class="field">
          <label>Enter your New Password</label>
          <input class="input" type="password" name="Password" placeholder="********">
        </div>

        <div class="field">
          <label>Joining Date</label>
          <input class="input" type="date" name="JDate" value="<?php
              // normalize date to YYYY-MM-DD if stored otherwise
              $d = trim($row['JDate'] ?? '');
              if ($d && preg_match('/^\d{4}-\d{2}-\d{2}$/',$d)) { echo htmlspecialchars($d); }
              else { echo htmlspecialchars(preg_replace('/[^\d]/','-',$d)); }
          ?>">
        </div>
      </div>

      <div class="actions">
        <a class="btn" href="welcomefaculty.php">Back</a>
        <button class="btn btn-primary" type="submit" name="update_faculty">Update</button>
      </div>
    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
