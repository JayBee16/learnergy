<?php
session_start();

if (empty($_SESSION["fidx"])) {
  header('Location:facultylogin');
  exit();
}

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
?>
<style>
  :root{
    --green:#1fb85c;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
  }
  .wrap{ max-width:980px; margin:22px auto 56px; padding:0 16px; }
  .bar{
    display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:24px;
  }
  .welcome{ font-size:18px; color:var(--text); }
  .welcome .name{ color:var(--green); font-weight:800; display:block; }
  .title{ flex:1; text-align:center; font-weight:800; color:var(--green); }

  .grid{
    display:grid; grid-template-columns: repeat(2, 240px); gap:22px; justify-content:center;
  }

  .card{
    position:relative; overflow:hidden;
    height:120px; width:240px; border-radius:14px;
    background: linear-gradient(180deg, #8fd3b5 0%, #eaf7f2 100%);
    border:1px solid var(--border);
    box-shadow: 0 2px 6px rgba(0,0,0,.06);
    transition: transform .15s ease, box-shadow .15s ease;
    text-decoration:none;
    color:#0b1f14;
  }
  .card:hover{ transform: translateY(-2px); box-shadow: 0 6px 14px rgba(0,0,0,.12); }
  .card .blob{
    position:absolute; top:0; right:0; width:84px; height:84px; border-bottom-left-radius:100px;
    background: #0a7057;
  }
  .card .icon{
    position:absolute; top:14px; right:14px; width:30px; height:30px; border-radius:999px;
    display:flex; align-items:center; justify-content:center;
    background:#0b4f41; color:#fff; font-weight:900; line-height:1;
  }
  .card .body{
    position:absolute; left:14px; bottom:14px; right:14px;
    font-weight:700; font-size:14px; color:#0b1f14;
  }
  .card .body small{ display:block; font-weight:600; color:#222; opacity:.85; }

  @media (max-width:640px){
    .grid{ grid-template-columns: 1fr; }
    .card{ width:100%; }
  }
</style>

<div class="wrap">
  <div class="bar">
    <div class="welcome">
      Welcome <span class="name">Faculty: <?php echo htmlspecialchars("Data ".$fname); ?></span>
    </div>
    <div class="title">Assessment</div>
    <div style="width:140px;"></div>
  </div>

  <div class="grid">
    <!-- Add Assessment -->
    <a class="card" href="addassessment.php">
      <div class="blob"></div>
      <div class="icon">+</div>
      <div class="body">
        Add <small>Assessment</small>
      </div>
    </a>

    <!-- Manage Assessment -->
    <a class="card" href="manageassessment.php">
      <div class="blob"></div>
      <div class="icon">⚙</div>
      <div class="body">
        Manage <small>Assessment</small>
      </div>
    </a>
  </div>
</div>

<?php include('allfoot.php'); ?>
