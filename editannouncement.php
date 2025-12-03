<?php
session_start();

/* ---------------- Auth (Admin or Faculty) ---------------- */
if (
  (empty($_SESSION["umail"])) &&
  (empty($_SESSION["fidx"]))
) {
  header('Location: AdminLogin.php');
  exit();
}

/* ---------------- Header include ---------------- */
if (!empty($_SESSION["umail"])) { include('adminhead.php'); }
else { include('fhead.php'); }

include('database.php');

/* ---------------- Who updates (posted_by) ---------------- */
$posted_by = 'Admin';
if (!empty($_SESSION["fidx"])) {
  $fid = mysqli_real_escape_string($connect, $_SESSION["fidx"]);
  $fq  = mysqli_query($connect, "SELECT Fname FROM facutlytable WHERE FID = '$fid' LIMIT 1");
  if ($fq && mysqli_num_rows($fq) > 0) {
    $posted_by = mysqli_fetch_assoc($fq)['Fname'];
  }
}

/* ---------------- Get record ---------------- */
if (empty($_GET['id'])) { header("Location: manageannouncement.php"); exit(); }
$announcement_id = (int)$_GET['id'];

$aq = mysqli_query($connect, "SELECT * FROM announcements WHERE id = $announcement_id LIMIT 1");
if (!$aq || mysqli_num_rows($aq) === 0) {
  echo "<div class='alert alert-danger text-center'>Announcement not found.</div>";
  include('allfoot.php'); exit();
}
$announcement = mysqli_fetch_assoc($aq);

/* Existing files as array */
$existing_files = [];
if (!empty($announcement['file_path'])) {
  $decoded = json_decode($announcement['file_path'], true);
  if (is_array($decoded)) $existing_files = $decoded;
}

$flash_ok = false; $flash_err = "";

/* ---------------- Update handler ---------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
  $title = mysqli_real_escape_string($connect, $_POST['title']);
  $description = mysqli_real_escape_string($connect, $_POST['description']);

  // Keep existing by default
  $final_files = $existing_files;

  // If there are new uploads, append them
  if (!empty($_FILES['files']['name'][0])) {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }

    foreach ($_FILES['files']['name'] as $k => $name) {
      if (empty($name)) continue;
      $tmp = $_FILES['files']['tmp_name'][$k];
      $safe = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($name));
      $dest = $upload_dir . $safe;
      if (move_uploaded_file($tmp, $dest)) {
        $final_files[] = $safe; // store filename only (same scheme as manage page)
      }
    }
  }

  $file_json = json_encode($final_files);

  $uq = "
    UPDATE announcements
       SET title = '$title',
           description = '$description',
           file_path = '$file_json',
           posted_by = '".mysqli_real_escape_string($connect, $posted_by)."'
     WHERE id = $announcement_id
     LIMIT 1";
  if (mysqli_query($connect, $uq)) {
    $flash_ok = true;
    // refresh data for the form
    $aq = mysqli_query($connect, "SELECT * FROM announcements WHERE id = $announcement_id LIMIT 1");
    $announcement = mysqli_fetch_assoc($aq);
    $existing_files = json_decode($announcement['file_path'], true) ?: [];
  } else {
    $flash_err = "Error: ".htmlspecialchars(mysqli_error($connect));
  }
}
?>

<style>
  :root{
    --accent:#21a04a;       /* green text */
    --accent-dark:#0e6a2b;  /* button hover */
    --kicker:#0b4f24;       /* dark kicker if needed elsewhere */
    --border:#e6efe9;
    --muted:#6f8a7c;
  }
  body{ font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; }
  .wrap{ max-width:860px; margin:24px auto 70px; }
  .title{ text-align:center; font-weight:600; margin:0 0 18px; }
  .title span{ color:var(--accent); }

  .form-card{
    border:1px solid var(--border);
    border-radius:16px;
    box-shadow:0 10px 24px rgba(0,0,0,.06);
    padding:22px 20px 16px;
    background:#fff;
  }

  label{ font-weight:600; font-size:13px; color:#1d2b22; margin-bottom:6px; display:block; }
  .ipt, .txt{
    width:100%; border:1px solid var(--border); border-radius:12px;
    padding:12px 14px; outline:none; transition:box-shadow .15s, border-color .15s;
    font-size:14px; background:#fff;
  }
  .txt{ min-height:120px; resize:vertical; }
  .ipt:focus, .txt:focus{
    border-color:#bfe3ce; box-shadow:0 0 0 4px rgba(33,160,74,.12);
  }

  .file-pill{
    display:flex; align-items:center; gap:10px;
    border:1px dashed var(--border); border-radius:12px; padding:10px 12px;
    background:#f7fbf8;
  }
  .btn-primary{
    background:var(--accent); border:none; color:#fff; font-weight:600;
    border-radius:10px; padding:10px 18px; min-width:200px;
  }
  .btn-primary:hover{ background:var(--accent-dark); }
  .muted{ color:var(--muted); font-size:12px; margin-top:6px; }
  .chips{ display:flex; gap:8px; flex-wrap:wrap; margin-top:8px; }
  .chip{
    background:#eef7f1; color:#0a5a29; border:1px solid #dcefe3;
    padding:6px 10px; border-radius:999px; font-size:12px;
  }
</style>

<div class="wrap">
  <h3 class="title">Edit <span>Announcement</span></h3>

  <?php if ($flash_ok): ?>
    <div class="alert alert-success text-center">Announcement updated successfully!</div>
  <?php elseif (!empty($flash_err)): ?>
    <div class="alert alert-danger text-center"><?= $flash_err ?></div>
  <?php endif; ?>

  <div class="form-card">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Title</label>
        <input class="ipt" type="text" name="title" required
               value="<?= htmlspecialchars($announcement['title']) ?>">
      </div>

      <div class="mb-3">
        <label>Description</label>
        <textarea class="txt" name="description" required><?= htmlspecialchars($announcement['description']) ?></textarea>
      </div>

      <div class="mb-3">
        <label>Upload File(s)</label>
        <div class="file-pill">
          <input type="file" name="files[]" multiple class="form-control" style="border:none;background:transparent;padding:0;">
        </div>
        <div class="muted">You can upload PDFs, images, docs, etc. (New files will be added; existing files are kept.)</div>

        <?php if (!empty($existing_files)): ?>
          <div class="chips">
            <?php foreach ($existing_files as $f): ?>
              <span class="chip"><?= htmlspecialchars($f) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="text-center" style="margin-top:8px;">
        <button type="submit" name="update" class="btn btn-primary">Update Announcement →</button>
      </div>
    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
