<?php
session_start();

// Allow both admin and faculty
if (
  (empty($_SESSION["umail"])) &&
  (empty($_SESSION["fidx"]))
) {
  header('Location: AdminLogin.php');
  exit();
}

$userid = isset($_SESSION["umail"]) ? $_SESSION["umail"] : $_SESSION["fidx"];

// Include correct header
if (!empty($_SESSION["umail"])) include('adminhead.php');
else include('fhead.php');

include('database.php');

// Identify who’s posting
$posted_by = '';
if (isset($_SESSION["fidx"])) {
  $faculty_id = $_SESSION["fidx"];
  $res = mysqli_query($connect, "SELECT Fname FROM facutlytable WHERE FID='$faculty_id' LIMIT 1");
  if ($res && mysqli_num_rows($res) > 0) {
    $posted_by = mysqli_fetch_assoc($res)['Fname'];
  }
} else {
  $posted_by = 'Admin';
}

$success = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
  $title = mysqli_real_escape_string($connect, $_POST['title']);
  $desc  = mysqli_real_escape_string($connect, $_POST['description']);
  $files = [];

  if (!empty($_FILES['files']['name'][0])) {
    $dir = 'uploads/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    foreach ($_FILES['files']['name'] as $i => $name) {
      $tmp = $_FILES['files']['tmp_name'][$i];
      $unique = time().'_'.preg_replace("/[^a-zA-Z0-9.\-_]/", "_", basename($name));
      $path = $dir.$unique;
      if (move_uploaded_file($tmp, $path)) {
        $files[] = $unique;
      }
    }
  }

  $json = json_encode($files);

  $q = "INSERT INTO announcements (title, description, file_path, posted_by)
        VALUES ('$title','$desc','$json','$posted_by')";

  if (mysqli_query($connect, $q)) $success = true;
  else $error = "Error: " . mysqli_error($connect);
}
?>
<style>
:root{
  --green:#1fa73b; 
  --mint:#f8fcf9; 
  --border:#e3e9e5; 
  --text:#142018;
}

body{
  font-family:'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
}

/* WRAPPER — prevents CSS conflicts */
.announce-page { 
  padding: 20px 0; 
}

/* Container (custom — no conflict) */
.announce-container{
  max-width: 750px;
  margin: 40px auto 80px;
}

/* Title */
h3.title{
  text-align:center; 
  font-weight:600; 
  margin-bottom:24px;
}
h3.title span{ 
  color:var(--green); 
}

/* CARD safe class */
.card-ann{
  background:#fff; 
  border:1px solid var(--border); 
  border-radius:18px;
  padding:30px 36px 20px; 
  box-shadow:0 8px 20px rgba(0,0,0,.06);
}

/* Labels */
.label{
  font-weight:600; 
  font-size:14px; 
  color:#1b1b1b; 
  margin-bottom:6px;
}

/* Inputs */
.in, .ta{
  width:100%; 
  border:1px solid var(--border); 
  border-radius:999px;
  padding:12px 16px; 
  font-size:14px; 
  background:#fff; 
  outline:none;
}
.ta{ 
  border-radius:12px; 
  resize:vertical; 
  min-height:120px; 
}
.in:focus, .ta:focus{
  border-color:var(--green); 
  box-shadow:0 0 0 3px rgba(31,167,59,.12);
}

.btn-ann{
  background:var(--green);
  border:none;
  color:#fff;
  padding:12px 26px;
  border-radius:8px;
  font-weight:600;
  font-size:15px;
  cursor:pointer;
  transition:background .2s ease;
}
.btn-ann:hover{
  background:#15962e;
}

.hint{
  color:#6c757d;
  font-size:12px;
  margin-top:3px;
}

.alert{ 
  border-radius:10px; 
}
</style>

<div class="announce-page">
  <div class="announce-container">

    <h3 class="title">Add <span>Announcement</span></h3>

    <?php if ($success): ?>
      <div class="alert alert-success text-center">✅ Announcement posted successfully!</div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card-ann">

      <div class="form-group mb-3">
        <label class="label">Title</label>
        <input type="text" name="title" class="in" required>
      </div>

      <div class="form-group mb-3">
        <label class="label">Description</label>
        <textarea name="description" class="ta" required></textarea>
      </div>

      <div class="form-group mb-4">
        <label class="label">Upload File(s)</label>
        <input type="file" name="files[]" class="in" multiple style="border-radius:12px;">
        <div class="hint">You can upload PDFs, images, docs, etc.</div>
      </div>

      <div style="text-align:center;">
        <button type="submit" name="submit" class="btn-ann">Post Announcement →</button>
      </div>

    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
