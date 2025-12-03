<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location: facultylogin'); exit; }

$fname = $_SESSION["fname"];

include 'fhead.php';
include 'database.php';

// --------- Get Result row ----------
$editid = isset($_GET['editid']) ? (int)$_GET['editid'] : 0;
if ($editid <= 0) {
  echo "<div class='alert alert-danger'>Missing result ID.</div>";
  include 'allfoot.php'; exit;
}

$stmt = mysqli_prepare($connect, "SELECT RsID, Eno, Marks FROM result WHERE RsID = ?");
mysqli_stmt_bind_param($stmt, "i", $editid);
mysqli_stmt_execute($stmt);
$row = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if (!$row) {
  echo "<div class='alert alert-danger'>Result not found.</div>";
  include 'allfoot.php'; exit;
}

// Normalize marks (“Under Progress” vs “In Progress”) so UI shows one label
$currentMark = (strtolower($row['Marks']) === 'under progress') ? 'In Progress' : $row['Marks'];
$editableStates = ['In Progress', 'Under Progress']; // treat both as editable
$canEdit = in_array($currentMark, $editableStates, true);

// --------- Handle update ----------
if (isset($_POST['update'])) {
  // Re-check from DB to avoid stale UI
  $chk = mysqli_prepare($connect, "SELECT Marks FROM result WHERE RsID = ?");
  mysqli_stmt_bind_param($chk, "i", $editid);
  mysqli_stmt_execute($chk);
  $fresh = mysqli_stmt_get_result($chk)->fetch_assoc();
  mysqli_stmt_close($chk);

  $freshMark = $fresh ? $fresh['Marks'] : '';
  $freshEditable = in_array($freshMark, ['Under Progress', 'In Progress'], true);

  if (!$freshEditable) {
    echo "<div class='alert alert-warning' style='max-width:760px;margin:16px auto;'>Editing is disabled because the result is already <b>".htmlspecialchars($freshMark)."</b>.</div>";
  } else {
    $new = trim($_POST['marks'] ?? '');
    // Accept “In Progress” or “Under Progress” and store as “Under Progress” for consistency
    if ($new === 'In Progress')   $new = 'Under Progress';
    if (!in_array($new, ['Pass','Fail','Under Progress'], true)) {
      echo "<div class='alert alert-danger' style='max-width:760px;margin:16px auto;'>Invalid mark.</div>";
    } else {
      $up = mysqli_prepare($connect, "UPDATE result SET Marks = ? WHERE RsID = ?");
      mysqli_stmt_bind_param($up, "si", $new, $editid);
      if (mysqli_stmt_execute($up)) {
        echo "<div class='alert alert-success' style='max-width:760px;margin:16px auto;'>
                <strong>Success!</strong> Result updated to <b>".htmlspecialchars($new)."</b>.
              </div>";
        // Refresh currentMark for UI
        $currentMark = ($new === 'Under Progress') ? 'In Progress' : $new;
        $canEdit = in_array($currentMark, $editableStates, true);
      } else {
        echo "<div class='alert alert-danger' style='max-width:760px;margin:16px auto;'>Update failed: "
              . htmlspecialchars(mysqli_error($connect)) . "</div>";
      }
      mysqli_stmt_close($up);
    }
  }
}
?>

<style>
  .wrap-card {
    max-width: 760px; margin: 24px auto; padding: 28px 22px;
    background: #eaf7ee; border-radius: 10px;
  }
  .title {
    text-align: center; margin-bottom: 14px; font-weight: 600;
  }
  .title .accent { color: #1fa73b; }
  .kv { text-align:center; margin: 6px 0; }
  .kv b { color:#333; }
  .label { font-weight:600; margin: 14px 0 8px; display:block; text-align:center; }
  .nice-select {
    display:block; margin: 0 auto 12px; width: 220px;
    border-radius: 999px; height: 36px; line-height: 36px;
    padding: 0 14px; border: 1px solid #d7e5da; background:#fff;
  }
  .btn-main {
    display:block; margin: 6px auto 0; border-radius: 999px;
    padding: 6px 16px;
  }
  .muted { color:#6b6b6b; font-size: 13px; text-align:center; }
</style>

<div class="wrap-card">
  <h4 class="title"><span class="accent">Update</span> Result Details</h4>

  <div class="kv">Result ID: <b><?= (int)$row['RsID'] ?></b></div>
  <div class="kv">Enrollment No: <b><?= htmlspecialchars($row['Eno']) ?></b></div>

  <form method="post">
    <label class="label">Mark:</label>

    <?php if ($canEdit): ?>
      <select name="marks" class="nice-select" required>
        <option value="In Progress"   <?= ($currentMark==='In Progress' || $currentMark==='Under Progress')?'selected':''; ?>>In Progress</option>
        <option value="Pass"          <?= ($currentMark==='Pass')?'selected':''; ?>>Pass</option>
        <option value="Fail"          <?= ($currentMark==='Fail')?'selected':''; ?>>Fail</option>
      </select>
      <button class="btn btn-success btn-main" name="update" type="submit">Update Result</button>
      <div class="muted">You can edit while status is “In Progress”.</div>
    <?php else: ?>
      <input class="nice-select" value="<?= htmlspecialchars($currentMark) ?>" readonly>
      <div class="muted">Result is final; editing is disabled.</div>
    <?php endif; ?>
  </form>
</div>

<?php
include 'allfoot.php'; ?>
