<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location: facultylogin'); exit(); }

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

/* ---------- Get video to edit ---------- */
$vid = isset($_GET['editassid']) ? (int)$_GET['editassid'] : 0;

$stmt = mysqli_prepare($connect, "SELECT V_id, V_Title, V_Url, V_Remarks FROM video WHERE V_id = ?");
mysqli_stmt_bind_param($stmt, "i", $vid);
mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$video = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$video) {
  echo "<div class='container' style='max-width:860px;margin:24px auto'>
          <div class='alert alert-danger'>Video not found.</div>
        </div>";
  include('allfoot.php'); exit();
}

/* ---------- Handle update ---------- */
$flash = "";
if (isset($_POST['update'])) {
  $title = trim($_POST['V_Title'] ?? "");
  $url   = trim($_POST['V_Url'] ?? "");
  $desc  = trim($_POST['V_Remarks'] ?? "");

  $up = mysqli_prepare($connect, "UPDATE video SET V_Title=?, V_Url=?, V_Remarks=? WHERE V_id=?");
  mysqli_stmt_bind_param($up, "sssi", $title, $url, $desc, $vid);

  if (mysqli_stmt_execute($up)) {
    $flash = "<div class='alert alert-success' style='margin-top:12px'>✅ Video updated.</div>";
    // refresh values for the form
    $video['V_Title']   = $title;
    $video['V_Url']     = $url;
    $video['V_Remarks'] = $desc;
  } else {
    $flash = "<div class='alert alert-danger' style='margin-top:12px'>❌ Update failed. ".htmlspecialchars(mysqli_stmt_error($up))."</div>";
  }
  mysqli_stmt_close($up);
}
?>
<style>
  :root { --green:#1fa73b; --text:#17231b; --stroke:#e7e7e7; --mint:#f4fbf6; }
  body  { font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; }
  .wrap { max-width:820px; margin:26px auto 64px; }
  .hello a span{ color:#FF0004; }
  .title { text-align:center; font-weight:600; margin:8px 0 18px; }
  .title span{ color:var(--green); }
  .form-card{ background:#fff; border:1px solid var(--stroke); border-radius:16px; padding:22px 22px 10px; }
  .label{ font-weight:600; font-size:13px; margin:14px 0 6px; color:#222; }
  .in, .ta{
    width:100%; border:1px solid var(--stroke); border-radius:999px;
    padding:12px 16px; outline:none; font-size:13px; background:#fff;
  }
  .ta{ border-radius:12px; min-height:130px; resize:vertical; }
  .btn-row{ text-align:center; margin:18px 0 6px; }
  .btn{
    background:var(--green); border:0; color:#fff; padding:12px 28px;
    border-radius:8px; font-weight:700; cursor:pointer;
  }
  .hint{ font-size:12px; color:#6b6b6b; margin-top:4px }
</style>

<div class="container">
  <div class="wrap">
    <h3 class="hello">Welcome Faculty:
      <a href="welcomefaculty.php"><span><?= htmlspecialchars($fname) ?></span></a>
    </h3>

    <h3 class="title">Update <span>Video</span></h3>

    <?= $flash ?>

    <form method="post" class="form-card" action="">
      <div class="label">Video Title</div>
      <input class="in" type="text" name="V_Title"
             value="<?= htmlspecialchars($video['V_Title']) ?>" required>

      <div class="label">Video URL</div>
      <input class="in" type="url" name="V_Url"
             value="<?= htmlspecialchars($video['V_Url']) ?>" required>
      <div class="hint">Example: https://www.example.com/videos/solar-system-explained</div>

      <div class="label">Description</div>
      <textarea class="ta" name="V_Remarks" required><?= htmlspecialchars($video['V_Remarks']) ?></textarea>

      <div class="btn-row">
        <button type="submit" name="update" class="btn">Update</button>
      </div>
    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
