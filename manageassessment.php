<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location:facultylogin'); exit(); }

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

/* ——— Delete assessment ——— */
if (isset($_GET['deleteid'])) {
  $deleteid = (int)$_GET['deleteid'];
  $sqlDel = "DELETE FROM `examdetails` WHERE `ExamID` = $deleteid";
  if (mysqli_query($connect, $sqlDel)) {
    echo "<div class='alert alert-success' style='max-width:1100px;margin:10px auto'>
            <strong>Success!</strong> Assessment deleted.
          </div>";
  } else {
    echo "<div class='alert alert-danger' style='max-width:1100px;margin:10px auto'>
            <strong>Delete failed.</strong> ".htmlspecialchars(mysqli_error($connect))."
          </div>";
  }
}

/* ——— Detect ForGrade column (works on both schemas) ——— */
$hasForGrade = false;
if ($chk = mysqli_query($connect, "SHOW COLUMNS FROM `examdetails` LIKE 'ForGrade'")) {
  $hasForGrade = mysqli_num_rows($chk) > 0;
  mysqli_free_result($chk);
}

/* ——— Fetch assessments ——— */
$cols = "`ExamID`,`ExamName`,`Subject`,`ExamDesc`,`FilePath`".($hasForGrade ? ",`ForGrade`" : "");
$sql  = "SELECT $cols FROM `examdetails` ORDER BY `ExamID` DESC";
$res  = mysqli_query($connect, $sql);
?>
<style>
  :root{ --green:#16a34a; --border:#e5e7eb; --muted:#6b7280; }
  .wrap{ max-width:1100px; margin:18px auto 48px; padding:0 12px; }
  .title{ text-align:center; font-weight:800; margin-bottom:12px; }
  .title span{ color:var(--green); }
  .card{ background:#fff; border:1px solid var(--border); border-radius:10px; padding:10px; }

  table{ width:100%; border-collapse:separate; border-spacing:0; }
  th,td{ border-bottom:1px solid var(--border); padding:10px 12px; font-size:13px; vertical-align:top; }
  th{ background:#f8fafc; text-align:center; font-weight:800; }
  tr:last-child td{ border-bottom:none; }

  /* column sizing to mimic screenshot */
  td:nth-child(1){ width:40px; text-align:center; }
  td:nth-child(2){ width:80px; text-align:center; font-weight:700; }
  td:nth-child(3){ width:200px; font-weight:800; }
  td:nth-child(4){ width:260px; color:#111; }
  td:nth-child(5){ width:110px; text-align:center; }
  td:nth-child(6){ width:130px; text-align:center; word-break:break-all; }
  td:nth-child(7){ width:100px; text-align:center; }

  .act-edit{ color:#f59e0b; font-weight:800; text-decoration:none; margin-right:10px; }
  .act-del{ color:#ef4444; font-weight:800; text-decoration:none; }
  .act-edit:hover, .act-del:hover{ text-decoration:underline; }

  @media (max-width:900px){
    td,th{ font-size:12px; padding:8px; }
    td:nth-child(3){ width:auto; }
    td:nth-child(4){ width:auto; }
  }
</style>

<div class="wrap">
  <div class="title">Manage <span>Assessment</span></div>

  <div class="card">
    <table>
      <tr>
        <th>#</th>
        <th>For Grade</th>
        <th>Title</th>
        <th>Description</th>
        <th>Subject</th>
        <th>File</th>
        <th>Action</th>
      </tr>
      <?php
      $i = 1;
      if ($res && mysqli_num_rows($res) > 0):
        while ($row = mysqli_fetch_assoc($res)):
          $examID  = (int)$row['ExamID'];
          $title   = htmlspecialchars($row['ExamName']);
          $subj    = htmlspecialchars($row['Subject']);
          $desc    = htmlspecialchars($row['ExamDesc']);
          $file    = trim((string)$row['FilePath']);
          $forG    = $hasForGrade ? (string)$row['ForGrade'] : ""; // may be empty if column absent
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $forG !== "" ? htmlspecialchars($forG) : "&mdash;"; ?></td>
            <td><?php echo $title; ?></td>
            <td><?php echo nl2br($desc); ?></td>
            <td><?php echo $subj; ?></td>
            <td>
              <?php
              if ($file !== "") {
                $base = htmlspecialchars(basename($file));
                $href = htmlspecialchars($file);
                echo "<a href=\"$href\" target=\"_blank\">$base</a>";
              } else {
                echo "No file";
              }
              ?>
            </td>
            <td>
              <a class="act-edit" href="manageassessment2.php?editassid=<?php echo $examID; ?>">EDIT</a>
              <a class="act-del"  href="manageassessment.php?deleteid=<?php echo $examID; ?>"
                 onclick="return confirm('Delete this assessment?');">DELETE</a>
            </td>
          </tr>
          <?php
          $i++;
        endwhile;
      else:
        echo "<tr><td colspan='7' style='text-align:center;color:var(--muted)'>No assessments found.</td></tr>";
      endif;
      if ($res) mysqli_free_result($res);
      mysqli_close($connect);
      ?>
    </table>
  </div>
</div>

<?php include('allfoot.php'); ?>
