<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location:facultylogin'); exit(); }

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

/* ---------- helpers ---------- */
function derive_grade_from_course($course) {
  // e.g., "Grade 9 - Section 5" -> 9
  if (preg_match('/grade\s*(\d{1,2})/i', (string)$course, $m)) return (int)$m[1];
  return null;
}

/* ---------- load record ---------- */
$examid = isset($_GET['examid']) ? (int)$_GET['examid'] : 0;
$senrl  = isset($_GET['senrl'])  ? $_GET['senrl']       : '';

$row = null;
$already = false;
$publishedMarks = "";

if ($examid && $senrl) {
  $sql = "SELECT ea.ExamID, ea.Senrl, ea.Sname, ea.FilePath, ea.SubmittedAt,
                 st.FName, st.LName, st.Course,
                 ed.ExamName, ed.Subject
          FROM examans ea
          LEFT JOIN studenttable st ON ea.Senrl = st.ENo
          LEFT JOIN examdetails  ed ON ea.ExamID = ed.ExamID
          WHERE ea.ExamID = ? AND ea.Senrl = ?";
  $stmt = mysqli_prepare($connect, $sql);
  mysqli_stmt_bind_param($stmt, "is", $examid, $senrl);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_assoc($res);
  mysqli_stmt_close($stmt);

  if ($row) {
    $chk = mysqli_prepare($connect, "SELECT Marks FROM result WHERE Eno = ? AND Ex_ID = ? LIMIT 1");
    mysqli_stmt_bind_param($chk, "si", $senrl, $examid);
    mysqli_stmt_execute($chk);
    $r2 = mysqli_stmt_get_result($chk);
    if ($r2 && ($t = mysqli_fetch_assoc($r2))) {
      $already = true;
      $publishedMarks = $t['Marks'];
    }
    if ($r2) mysqli_free_result($r2);
    mysqli_stmt_close($chk);
  }
}

/* ---------- publish / update on POST ---------- */
$msg = "";
if (isset($_POST['make'])) {
  $examid = isset($_POST['examid']) ? (int)$_POST['examid'] : $examid;
  $senrl  = isset($_POST['senrl'])  ? $_POST['senrl']       : $senrl;
  $mark   = $_POST['marks'] ?? "";

  if (!$examid || !$senrl || $mark === "") {
    $msg = "<div class='alert alert-danger'>Missing data to publish result.</div>";
  } else {
    // check kung may existing
    $chk = mysqli_prepare($connect, "SELECT 1 FROM result WHERE Eno=? AND Ex_ID=? LIMIT 1");
    mysqli_stmt_bind_param($chk, "si", $senrl, $examid);
    mysqli_stmt_execute($chk);
    $rs = mysqli_stmt_get_result($chk);
    $exists = $rs && mysqli_num_rows($rs) > 0;
    if ($rs) mysqli_free_result($rs);
    mysqli_stmt_close($chk);

    if ($exists) {
      // UPDATE existing result
      $upd = mysqli_prepare($connect, "UPDATE result SET Marks=? WHERE Eno=? AND Ex_ID=?");
      mysqli_stmt_bind_param($upd, "ssi", $mark, $senrl, $examid);
      if (mysqli_stmt_execute($upd)) {
        $msg = "<div class='alert alert-success'>Result updated successfully.</div>";
        $already = true;
        $publishedMarks = $mark;
      } else {
        $msg = "<div class='alert alert-danger'>Error: ".htmlspecialchars(mysqli_error($connect))."</div>";
      }
      mysqli_stmt_close($upd);
    } else {
      // INSERT new result
      $ins = mysqli_prepare($connect, "INSERT INTO result (Eno, Ex_ID, Marks) VALUES (?, ?, ?)");
      mysqli_stmt_bind_param($ins, "sis", $senrl, $examid, $mark);
      if (mysqli_stmt_execute($ins)) {
        $msg = "<div class='alert alert-success'>Success! Result published.</div>";
        $already = true;
        $publishedMarks = $mark;
      } else {
        $msg = "<div class='alert alert-danger'>Error: ".htmlspecialchars(mysqli_error($connect))."</div>";
      }
      mysqli_stmt_close($ins);
    }
  }
}
?>
<style>
  :root{ --green:#16a34a; --border:#d1d5db; --muted:#6b7280; }
  .wrap{ max-width:920px; margin:22px auto 56px; padding:0 12px; }
  .title{ text-align:center; font-weight:800; margin-bottom:14px; font-size:20px; }
  .title span{ color:var(--green); }
  .card{ margin:0 auto; background:#fff; border:1px solid var(--border); border-radius:8px; overflow:hidden; }
  table.review{ width:100%; border-collapse:collapse; }
  table.review td{ border-top:1px solid var(--border); }
  table.review tr:first-child td{ border-top:none; }
  .left{ width:38%; background:#fafafa; font-weight:700; padding:10px 14px; }
  .right{ padding:10px 14px; }
  .select{ width:220px; border:1px solid var(--border); border-radius:8px; padding:8px 10px; }
  .btn-publish{ display:block; margin:18px auto 0; background:var(--green); color:#fff; border:none; border-radius:8px; padding:10px 22px; font-weight:800; }
  .btn-publish:disabled{ opacity:.6; cursor:not-allowed; }
  .alert{ max-width:920px; margin:10px auto; padding:10px 14px; border-radius:8px; }
  .alert-success{ background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; }
  .alert-warning{ background:#fffbeb; color:#92400e; border:1px solid #fde68a; }
  .alert-danger{ background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
  .muted{ color:var(--muted); }
</style>

<div class="wrap">
  <div class="title">Review <span>&amp; Publish Result</span></div>

  <?php echo $msg; ?>

  <?php if ($row): ?>
  <form method="post" class="card">
    <input type="hidden" name="examid" value="<?php echo htmlspecialchars($examid); ?>">
    <input type="hidden" name="senrl"  value="<?php echo htmlspecialchars($senrl); ?>">

    <table class="review">
      <tr>
        <td class="left">Student Name</td>
        <td class="right"><?php echo htmlspecialchars($row['FName'].' '.$row['LName']); ?></td>
      </tr>
      <tr>
        <td class="left">Grade and Section</td>
        <td class="right"><?php echo htmlspecialchars($row['Course']); ?></td>
      </tr>
      <tr>
        <td class="left">Enrollment Number</td>
        <td class="right"><?php echo htmlspecialchars($row['Senrl']); ?></td>
      </tr>
      <tr>
        <td class="left">Assessment Name</td>
        <td class="right"><?php echo htmlspecialchars($row['ExamName']); ?></td>
      </tr>
      <tr>
        <td class="left">For Grade</td>
        <td class="right">
          <?php
            $g = derive_grade_from_course($row['Course']);
            echo $g !== null ? $g : "<span class='muted'>—</span>";
          ?>
        </td>
      </tr>
      <tr>
        <td class="left">Subject</td>
        <td class="right"><?php echo htmlspecialchars($row['Subject']); ?></td>
      </tr>
      <tr>
        <td class="left">Attached File</td>
        <td class="right">
          <?php
            if (!empty($row['FilePath'])) {
              // 🔹 Align with MC logic: if MC_SUBMISSION, show MC Result page
              if ($row['FilePath'] === 'MC_SUBMISSION') {
                $examIdLink = (int)$row['ExamID'];
                $senrlLink  = urlencode($row['Senrl']);
                echo '<a href="view_mc_result.php?examid='.$examIdLink.'&senrl='.$senrlLink.'" target="_blank">View MC Result</a>';
                echo ' <span class="muted">(Multiple-choice assessment)</span>';
              } else {
                $name = htmlspecialchars(basename($row['FilePath']));
                $href = htmlspecialchars($row['FilePath']);
                echo "<a href=\"$href\" target=\"_blank\">$name</a>";
              }
            } else {
              echo "<span class='muted'>No File</span>";
            }
          ?>
        </td>
      </tr>
      <tr>
        <td class="left">Passed At</td>
        <td class="right">
          <?php
            if (!empty($row['SubmittedAt']) && $row['SubmittedAt']!=='0000-00-00 00:00:00') {
              echo date("m/d/Y, g:i A", strtotime($row['SubmittedAt']));
            } else {
              echo "<span class='muted'>N/A</span>";
            }
          ?>
        </td>
      </tr>
      <tr>
        <td class="left">Result</td>
        <td class="right">
          <?php
            $current = $already ? $publishedMarks : '';
          ?>
          <select name="marks" class="select" required>
            <option value="">SELECT ▾</option>
            <option value="Pass"           <?php echo ($current === 'Pass') ? 'selected' : ''; ?>>Pass</option>
            <option value="Fail"           <?php echo ($current === 'Fail') ? 'selected' : ''; ?>>Fail</option>
            <option value="Under Progress" <?php echo ($current === 'Under Progress') ? 'selected' : ''; ?>>Under Progress</option>
          </select>
          <?php if ($already): ?>
            <span class="muted">Currently published: <?php echo htmlspecialchars($publishedMarks); ?></span>
          <?php endif; ?>
        </td>
      </tr>
    </table>

    <button type="submit" name="make" class="btn-publish">
      <?php echo $already ? 'Update Result' : 'Publish'; ?>
    </button>
  </form>
  <?php else: ?>
    <div class="alert alert-danger">No record found for this student and exam.</div>
  <?php endif; ?>
</div>

<?php include('allfoot.php'); ?>
