<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location: facultylogin'); exit(); }

$fname = $_SESSION["fname"];

include 'fhead.php';
include 'database.php';

/* -------- Resolve query id -------- */
$qid = isset($_GET['gid']) ? (int)$_GET['gid'] : 0;
if ($qid <= 0) {
  echo "<div class='alert alert-danger' style='max-width:900px;margin:16px auto'>Invalid query ID.</div>";
  include 'allfoot.php'; exit();
}

/* -------- Optional: detect Published column (no crash if missing) -------- */
$hasPublished = false;
if ($chk = mysqli_query($connect, "SHOW COLUMNS FROM `query` LIKE 'Published'")) {
  $hasPublished = mysqli_num_rows($chk) > 0;
  mysqli_free_result($chk);
}

/* -------- Handle update (POST) -------- */
if (!empty($_POST['action']) && $_POST['action'] === 'upd' && isset($_POST['ansx'])) {
  $ansx = trim($_POST['ansx']);
  $stmt = mysqli_prepare($connect, "UPDATE `query` SET `Ans`=? WHERE `Qid`=?");
  mysqli_stmt_bind_param($stmt, "si", $ansx, $qid);
  if (mysqli_stmt_execute($stmt)) {
    echo "<div class='alert alert-success' style='max-width:900px;margin:16px auto'><b>Saved.</b> Your answer was updated.</div>";
  } else {
    echo "<div class='alert alert-danger' style='max-width:900px;margin:16px auto'>Update failed: "
         . htmlspecialchars(mysqli_error($connect)) . "</div>";
  }
  mysqli_stmt_close($stmt);
}

/* -------- Load the record -------- */
$stmt = mysqli_prepare($connect, "SELECT Qid, Eid, `Query`, `Ans`" . ($hasPublished ? ", Published" : "") . " FROM `query` WHERE Qid=?");
mysqli_stmt_bind_param($stmt, "i", $qid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$row) {
  echo "<div class='alert alert-warning' style='max-width:900px;margin:16px auto'>Query not found.</div>";
  include 'allfoot.php'; exit();
}
$isPublished = $hasPublished ? (int)$row['Published'] === 1 : false;
?>
<style>
  .wrap {max-width:900px;margin:24px auto}
  .title {text-align:center;margin-bottom:8px;font-weight:600}
  .title .green{color:#1fa73b}
  .meta {text-align:center;color:#6b7280;font-size:12px;margin-bottom:16px}
  .label {font-weight:600;margin:8px 0 6px}
  .bubble-query{
    background:#2fbf5b; color:#fff; border-radius:14px;
    padding:12px 14px; white-space:pre-wrap; line-height:1.35;
  }
  .answer-box{
    background:#fff; border:1px solid #e6eee9; border-radius:12px;
    padding:12px; min-height:140px; line-height:1.35; white-space:pre-wrap;
  }
  textarea.answer-input{
    width:100%; resize:vertical; min-height:160px;
    border:1px solid #e6eee9; border-radius:12px; padding:12px;
  }
  .btn-primary{
    background:#21a448;border:#21a448;color:#fff;border-radius:8px;
    padding:8px 22px; font-weight:600;
  }
  .btn-primary:hover{filter:brightness(0.95);}
</style>

<div class="wrap">
  <h3>Welcome Faculty:
    <a href="welcomefaculty.php"><span style="color:#1fa73b"><?= htmlspecialchars($fname) ?></span></a>
  </h3>

  <h3 class="title"><span class="green">Query</span> Details</h3>
  <div class="meta">
    Query ID: <b><?= (int)$row['Qid'] ?></b>
    &nbsp;&nbsp;•&nbsp;&nbsp;
    Query From: <b><?= htmlspecialchars($row['Eid']) ?></b>
  </div>

  <div class="label">Query</div>
  <div class="bubble-query"><?= htmlspecialchars($row['Query']) ?></div>

  <div class="label" style="margin-top:14px;">Answer:</div>

  <?php if ($isPublished): ?>
    <div class="answer-box"><?= nl2br(htmlspecialchars($row['Ans'])) ?></div>
    <div class="meta" style="margin-top:8px">This query is published and can no longer be edited.</div>
  <?php else: ?>
    <form method="post" style="margin-top:4px">
      <textarea name="ansx" class="answer-input"><?= htmlspecialchars(trim((string)$row['Ans'])) ?></textarea>
      <div style="text-align:center;margin-top:14px">
        <input type="hidden" name="action" value="upd">
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php include ('allfoot.php'); ?>
