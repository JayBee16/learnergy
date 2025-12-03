<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location: facultylogin'); exit(); }

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

// simple CSRF
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }

$flash = '';
if (isset($_POST['submit'])) {
  // CSRF check
  if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    $flash = "<div class='alert alert-danger'>Invalid request. Please reload the page.</div>";
  } else {
    $title  = trim($_POST['videotitle'] ?? '');
    $v_url  = trim($_POST['VideoURL'] ?? '');
    $v_info = trim($_POST['Videoinfo'] ?? '');

    if ($title === '' || $v_url === '' || $v_info === '') {
      $flash = "<div class='alert alert-warning'>Please complete all fields.</div>";
    } else {
      // basic escaping
      $titleEsc  = mysqli_real_escape_string($connect, $title);
      $urlEsc    = mysqli_real_escape_string($connect, $v_url);
      $infoEsc   = mysqli_real_escape_string($connect, $v_info);
      mysqli_query($connect, "INSERT INTO `Video` (`V_Title`, `V_Url`, `V_Remarks`) VALUES ('$titleEsc','$urlEsc','$infoEsc')");
      $flash = "
        <div class='alert alert-success' style='margin-top:12px'>
          <strong>Success!</strong> Video added successfully.
        </div>";
    }
  }
}
?>
<style>
  :root{
    --green:#1fa73b;
    --mint1:#f4fbf6;
    --mint2:#eaf7ef;
    --stroke:#e7e7e7;
    --text:#1c2b21;
  }
  body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
  .wrap{max-width:820px;margin:26px auto 40px}
  .hello{margin-bottom:18px}
  .hello a span{color:var(--green)}
  .page-title{font-weight:600;text-align:center;margin:8px 0 22px}
  .page-title span{color:var(--green)}
  .card{
    background:linear-gradient(180deg,var(--mint1),var(--mint2));
    border:1px solid var(--stroke);
    border-radius:14px;
    padding:22px 22px 8px;
  }
  .form-row{margin-bottom:16px}
  label{
    display:block; font-size:12px; font-weight:700; color:#5c6b62;
    letter-spacing:.02em; margin:0 0 8px;
  }
  .pill{
    width:100%; border:1px solid var(--stroke); background:#fff;
    border-radius:999px; padding:12px 16px; outline:none;
    font-size:14px; color:var(--text);
  }
  textarea.pill{
    border-radius:12px; resize:vertical; min-height:110px; line-height:1.4;
  }
  .help{font-size:11px; color:#7a8a81; margin-top:6px}
  .actions{display:flex; justify-content:center; margin-top:10px}
  .btn-green{
    background:var(--green); border:none; color:#fff; font-weight:600;
    padding:12px 28px; border-radius:8px; min-width:180px;
  }
  .btn-green:focus,.btn-green:hover{filter:brightness(.95)}
</style>

<div class="container">
  <div class="wrap">
    <h3 class="hello">Welcome Faculty:
      <a href="welcomefaculty.php"><span><?= htmlspecialchars($fname) ?></span></a>
    </h3>

    <h3 class="page-title">Add <span>Video</span></h3>

    <?= $flash ?>

    <div class="card">
      <form method="POST" action="">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

        <div class="form-row">
          <label for="videotitle">Video Title</label>
          <input id="videotitle" name="videotitle" type="text" class="pill" required
                 placeholder="Understanding the Solar System: Planets and Beyond"
                 value="<?= isset($_POST['videotitle']) ? htmlspecialchars($_POST['videotitle']) : '' ?>">
        </div>

        <div class="form-row">
          <label for="videourl">Video URL</label>
          <input id="videourl" name="VideoURL" type="url" class="pill" required
                 placeholder="https://www.example.com/videos/solar-system-explained"
                 value="<?= isset($_POST['VideoURL']) ? htmlspecialchars($_POST['VideoURL']) : '' ?>">
          <div class="help">Paste a full URL (e.g., https://…)</div>
        </div>

        <div class="form-row">
          <label for="videoinfo">Description</label>
          <textarea id="videoinfo" name="Videoinfo" class="pill" required
            placeholder="Short summary, topics covered, duration, and target learners."><?= isset($_POST['Videoinfo']) ? htmlspecialchars($_POST['Videoinfo']) : '' ?></textarea>
        </div>

        <div class="actions">
          <button type="submit" name="submit" class="btn-green">Add Video</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include('allfoot.php'); ?>
