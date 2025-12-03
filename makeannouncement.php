<?php
session_start();

// Allow access to both admin and faculty
if (
  (empty($_SESSION["umail"])) &&
  (empty($_SESSION["fidx"]))
) {
  header('Location: AdminLogin.php');
  exit();
}

// Who's logged in (optional)
$userid = !empty($_SESSION["umail"]) ? $_SESSION["umail"] : $_SESSION["fidx"];

// Include the correct header
if (!empty($_SESSION["umail"])) {
  include('adminhead.php');      // admin header
} else {
  include('fhead.php');          // faculty header
}
?>
<style>
  :root{
    --mint:#e7f7ef;
    --mint-2:#cfeede;
    --corner:#0f6f5e;
    --corner-deep:#0b5a4c;
    --text:#0f1c16;
    --muted:#5f6f67;
    --shadow: 0 8px 22px rgba(0,0,0,.08);
    --radius:18px;
  }
  .announce-wrap{ max-width:980px; margin:32px auto 64px; }
  .title{
    text-align:center; font-weight:600; margin:8px 0 26px; color:var(--text);
    font-family: 'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
  }
  .title span{ color:#1fa73b; }
  .card-grid{
    display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:28px; justify-items:center;
  }
  .card{
    position:relative; width:100%; max-width:340px; height:150px;
    border-radius:var(--radius); overflow:hidden; text-decoration:none;
    background: linear-gradient(180deg,var(--mint) 0%, #f5fffb 100%);
    box-shadow: var(--shadow); border:1px solid #e9efe9;
    transition: transform .18s ease, box-shadow .18s ease;
    display:flex; align-items:flex-end; padding:18px 20px;
    color:var(--text);
  }
  .card:hover{ transform: translateY(-4px); box-shadow: 0 12px 26px rgba(0,0,0,.12); }
  /* corner accent */
  .card::before{
    content:""; position:absolute; top:-90px; right:-90px; width:220px; height:220px;
    background: var(--corner); border-radius:50%;
  }
  .card::after{
    content:""; position:absolute; top:-46px; right:-46px; width:120px; height:120px;
    background: var(--corner-deep); border-radius:50%;
    box-shadow: inset 0 0 0 6px rgba(255,255,255,.06);
  }
  /* icon badge */
  .badge{
    position:absolute; top:16px; right:16px; width:36px; height:36px; border-radius:50%;
    background:#0a4c40; display:grid; place-items:center; color:#fff; font-weight:700;
    box-shadow: 0 4px 10px rgba(0,0,0,.15);
  }
  .badge svg{ width:18px; height:18px; }
  .label{
    font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
  }
.label .kicker {
  font-size:22px;
  font-weight:700;
  line-height:1.05;
  color:#0f1c16; /* darker color for kicker */
}
.label .sub {
  margin-top:2px;
  font-size:13px;
  color:var(--muted);
  font-weight:600;
}

</style>

<div class="container announce-wrap">
  <h3 class="title">Make <span>Announcement</span></h3>

  <div class="card-grid">
    <!-- Add Announcement -->
    <a href="addannouncement.php" class="card" aria-label="Add Announcement">
      <div class="badge" aria-hidden="true">
        <!-- plus icon -->
        <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
      </div>
      <div class="label">
        <div class="kicker">Add</div>
        <div class="sub">Announcement</div>
      </div>
    </a>

    <!-- Manage Announcements -->
    <a href="manageannouncement.php" class="card" aria-label="Manage Announcements">
      <div class="badge" aria-hidden="true">
        <!-- gear icon -->
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z" stroke="white" stroke-width="2"/>
          <path d="M19 12a7 7 0 0 0-.09-1.09l2.1-1.63-2-3.46-2.49 1a7 7 0 0 0-1.88-1.09L12 2 9.36 5.73c-.65.22-1.28.52-1.88 1.09l-2.49-1-2 3.46 2.1 1.63A7 7 0 0 0 5 12c0 .37.03.74.09 1.09l-2.1 1.63 2 3.46 2.49-1c.6.57 1.23.87 1.88 1.09L12 22l2.64-3.73c.65-.22 1.28-.52 1.88-1.09l2.49 1 2-3.46-2.1-1.63c.06-.35.09-.72.09-1.09Z"
                stroke="white" stroke-width="1.6" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="label">
        <div class="kicker">Manage</div>
        <div class="sub">Announcements</div>
      </div>
    </a>
  </div>
</div>

<?php include('allfoot.php'); ?>
