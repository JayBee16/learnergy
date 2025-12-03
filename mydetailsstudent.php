<?php
session_start();

if (empty($_SESSION["sidx"])) {
    header('Location:studentlogin');
    exit();
}

$userid    = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$userlname = $_SESSION["lname"];

include('database.php');

/* ------- get student row using email from ?myds= ------- */
$detailError = '';
$row = null;
$eno = "Not available";

if (!isset($_REQUEST['myds']) || empty($_REQUEST['myds'])) {
    $detailError = "Invalid Request. Student email not specified.";
} else {
    $varid  = mysqli_real_escape_string($connect, $_REQUEST['myds']);
    $sql    = "SELECT * FROM studenttable WHERE Eid = '$varid'";
    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (!empty($row['ENo'])) {
            $eno = $row['ENo'];
        }
    } else {
        $detailError = "No student found with the provided email.";
    }
}
?>

<?php include('studenthead.php'); ?>

<style>
  /* ===== Student Details – clean 2-column UI ===== */
  :root{
    --green:#1fb85c;
    --green-600:#16a34a;
    --text:#1f2937;
    --muted:#6b7280;
    --ring:#a7f3d0;
    --bg:#ffffff;
    --border:#e5e7eb;
  }

  .student-shell{
    max-width: 980px;
    margin: 28px auto 56px;
    padding: 0 16px;
  }

  .student-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:16px;
    margin-bottom: 8px;
  }
  .student-header .welcome{
    font-size:18px;
    color: var(--text);
    font-weight: 500;
  }
  .student-header .welcome .name{
    color: var(--green-600);
    font-weight: 700;
  }

  .student-meta{
    text-align:right;
    line-height:1.2;
  }
  .student-meta .title{
    font-weight:700;
    color: var(--text);
  }
  .student-meta .studno{
    font-size:13px;
    color: var(--muted);
  }
  .studno .val{ color:#10b981; font-weight:700; }

  .details-card{
    background: var(--bg);
    border:1px solid var(--border);
    border-radius: 14px;
    padding: 18px 18px 8px;
  }

  .details-grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap:14px 18px;
    margin-top: 6px;
  }

  .field label{
    display:block;
    font-size:12px;
    color: var(--muted);
    margin: 4px 0 6px;
  }
  .input{
    width:100%;
    border:1px solid var(--border);
    background:#fff;
    padding:10px 12px;
    height:36px;
    border-radius:10px;
    font-size:13px;
    color: var(--text);
  }
  .input[readonly]{
    background:#fafafa;
    cursor:default;
  }
  .input:focus{
    outline:none;
    border-color: var(--ring);
    box-shadow: 0 0 0 3px rgba(16,185,129,.15);
  }

  .actions{
    display:flex;
    justify-content:space-between;
    gap:10px;
    margin: 18px 0 6px;
  }
  .btn{
    height:36px;
    padding:0 16px;
    border-radius:10px;
    border:1px solid var(--border);
    background:#f9fafb;
    color:var(--text);
    font-weight:600;
    font-size:13px;
  }
  .btn:focus{ outline:none; box-shadow:0 0 0 3px rgba(16,185,129,.15); }
  .btn-primary{
    background: var(--green);
    color:#fff;
    border:none;
  }
  .btn-primary:hover{ background:#17a24f; }
  .btn:hover{ background:#eef2f7; }

  @media (max-width: 720px){
    .student-header{flex-direction:column; align-items:flex-start;}
    .student-meta{text-align:left;}
    .details-grid{ grid-template-columns: 1fr; }
    .actions{ flex-direction:column-reverse; }
    .btn, .btn-primary{ width:100%; }
  }
</style>

<div class="student-shell">
  <div class="student-header">
    <div class="welcome">
      Welcome: <span class="name">
        <?php echo htmlspecialchars($userfname . " " . $userlname); ?>
      </span>
    </div>
    <div class="student-meta">
      <div class="title">My Details</div>
      <div class="studno">Student No: <span class="val">
        <?php echo htmlspecialchars($eno); ?>
      </span></div>
    </div>
  </div>

  <div class="details-card">
    <?php if ($detailError): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($detailError); ?></div>
    <?php elseif ($row): ?>
      <form>
        <div class="details-grid">
          <div class="field">
            <label>Enter your New First Name</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['FName']); ?>" readonly>
          </div>
          <div class="field">
            <label>Gender</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['Gender']); ?>" readonly>
          </div>
          <div class="field">
            <label>Enter your New Last Name</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['LName']); ?>" readonly>
          </div>
          <div class="field">
            <label>Grade &amp; Section</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['Course']); ?>" readonly>
          </div>
          <div class="field">
            <label>Guardian Name</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['FaName']); ?>" readonly>
          </div>
          <div class="field">
            <label>Date of Birth</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['DOB']); ?>" readonly>
          </div>
          <div class="field">
            <label>Emergency Contact</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['EmergencyContact']); ?>" readonly>
          </div>
          <div class="field">
            <label>Contact</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['PhNo']); ?>" readonly>
          </div>
          <div class="field">
            <label>Address</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['Addrs']); ?>" readonly>
          </div>
          <div class="field">
            <label>Email</label>
            <input class="input" type="text" value="<?php echo htmlspecialchars($row['Eid']); ?>" readonly>
          </div>
        </div>

        <div class="actions">
          <a class="btn" href="welcomestudent">Back</a>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php include('allfoot.php'); ?>
