<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location: facultylogin'); exit(); }
$fname = $_SESSION["fname"];
include('fhead.php');
?>
<style>
  :root{
    --mint-1:#bfead5;
    --mint-2:#eaf6f0;
    --green-600:#0b6b57;
    --green-700:#0a6150;
    --green-800:#095646;
    --text:#0b1b14;
  }
  body{font-family: 'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
  .wrap{max-width:1040px;margin:28px auto}
  .header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:20px}
  .header h3{margin:0;font-weight:600}
  .header a span{color:#1fa73b}
  .title{color:#1fa73b;font-weight:600;text-align:left;margin:8px 0 22px}

  /* grid */
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:24px}

  /* card */
  .card{
    position:relative; border-radius:18px; overflow:hidden;
    background:linear-gradient(180deg,var(--mint-1) 0%, var(--mint-2) 100%);
    height:140px; padding:20px 22px; color:var(--text); text-decoration:none;
    box-shadow:0 10px 18px rgba(0,0,0,.08);
    display:flex; flex-direction:column; justify-content:flex-end;
    transition:transform .15s ease, box-shadow .15s ease;
  }
  .card:hover{ transform:translateY(-4px); box-shadow:0 14px 26px rgba(0,0,0,.14); }

  /* big quarter circle in top-right */
  .card::before{
    content:"";
    position:absolute; right:0; top:0;
    width:210px; height:210px; border-bottom-left-radius:210px;
    background:var(--green-700);
  }
  /* darker cap to match reference */
  .card::after{
    content:""; position:absolute; right:0; top:0;
    width:110px; height:110px; border-bottom-left-radius:110px;
    background:var(--green-600);
  }

  /* small icon button */
  .icon-dot{
    position:absolute; right:24px; top:18px; width:34px; height:34px;
    border-radius:50%; display:grid; place-items:center;
    background:var(--green-800); color:white; font-size:16px; font-weight:700;
    box-shadow:0 2px 6px rgba(0,0,0,.25);
  }

  /* text */
  .card .line-1{font-size:20px; font-weight:700; margin:0 0 2px}
  .card .line-2{font-size:14px; font-weight:600; color:rgba(0,0,0,.65); margin:0}
</style>

<div class="wrap">
  <div class="header">
    <h3>Welcome Faculty:
      <a href="welcomefaculty.php"><span><?= htmlspecialchars($fname) ?></span></a>
    </h3>
  </div>

  <div class="title">Videos</div>

  <div class="grid">
    <!-- Add -->
    <a class="card" href="addvideos.php" aria-label="Add Videos">
      <div class="icon-dot">+</div>
      <p class="line-1">Add</p>
      <p class="line-2">Videos</p>
    </a>

    <!-- Manage -->
    <a class="card" href="managevideos.php" aria-label="Manage Videos">
      <div class="icon-dot">⚙</div>
      <p class="line-1">Manage</p>
      <p class="line-2">Videos</p>
    </a>
  </div>
</div>

<?php include('allfoot.php'); ?>
