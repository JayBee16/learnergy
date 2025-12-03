<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location: facultylogin'); exit(); }

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

/* ---------- Delete (safer) ---------- */
if (isset($_GET['deleteid'])) {
  $del = (int)$_GET['deleteid'];
  $stmt = mysqli_prepare($connect, "DELETE FROM `video` WHERE V_id = ?");
  mysqli_stmt_bind_param($stmt, "i", $del);
  if (mysqli_stmt_execute($stmt)) {
    $flash = "<div class='alert alert-success' style='margin-top:12px'><strong>Success!</strong> Video deleted.</div>";
  } else {
    $flash = "<div class='alert alert-danger' style='margin-top:12px'>Delete failed.</div>";
  }
  mysqli_stmt_close($stmt);
}

/* ---------- Search ---------- */
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$where = '';
if ($q !== '') {
  $qEsc = mysqli_real_escape_string($connect, $q);
  $where = "WHERE V_Title LIKE '%$qEsc%' OR V_Url LIKE '%$qEsc%' OR V_Remarks LIKE '%$qEsc%'";
}

/* ---------- Fetch ---------- */
$sql = "SELECT V_id, V_Title, V_Url, V_Remarks FROM video $where ORDER BY V_id DESC";
$rs  = mysqli_query($connect, $sql);
?>
<style>
  :root{
    --green:#1fa73b; --mint1:#f4fbf6; --stroke:#e7e7e7; --text:#17231b;
  }
  body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
  .wrap{max-width:1100px;margin:26px auto 60px}
  .hello{margin-bottom:6px}
  .hello a span{color:var(--green)}
  .page-title{font-weight:600;text-align:center;margin:8px 0 8px}
  .page-title span{color:var(--green)}
  .toolbar{display:flex; justify-content:flex-end; gap:8px; margin:8px 0 14px}
  .search{display:flex; align-items:center; gap:6px}
  .search input{
    width:260px; border:1px solid var(--stroke); border-radius:999px; padding:9px 14px;
    outline:none; font-size:13px;
  }
  .search button{
    border:0; background:var(--green); color:#fff; padding:9px 16px; border-radius:999px; font-weight:600;
  }
  /* table look */
  .table-slim{width:100%; border-collapse:separate; border-spacing:0}
  .table-slim th, .table-slim td{
    border:1px solid var(--stroke);
    padding:10px 10px; font-size:12px; vertical-align:top;
  }
  .table-slim th{background:var(--mint1); font-weight:700; text-align:center}
  .table-slim td:nth-child(1){width:48px; text-align:center}
  .table-slim td:nth-child(2){width:220px; font-weight:600}
  .table-slim td:nth-child(3){width:240px; word-break:break-word}
  .table-slim td:nth-child(4){min-width:260px; max-width:360px; word-break:break-word}
  .table-slim td:nth-child(5), .table-slim td:nth-child(6){width:90px; text-align:center}
  .link-edit{color:#1fa73b; font-weight:700; text-decoration:none}
  .link-del{color:#e02424; font-weight:700; text-decoration:none}
</style>

<div class="container">
  <div class="wrap">
    <h3 class="hello">Welcome Faculty:
      <a href="welcomefaculty.php"><span><?= htmlspecialchars($fname) ?></span></a>
    </h3>

    <h3 class="page-title">Manage <span>Videos</span></h3>

    <?= $flash ?? '' ?>

    <div class="toolbar">
      <form class="search" method="get" action="">
        <input type="text" name="q" placeholder="Search…" value="<?= htmlspecialchars($q) ?>">
        <button type="submit">Search</button>
      </form>
    </div>

    <table class="table-slim">
      <tr>
        <th>#</th>
        <th>Video Title</th>
        <th>Video URL</th>
        <th>Description</th>
        <th>Action</th>
        <th>Delete</th>
      </tr>
      <?php
      $i = 1;
      if ($rs && mysqli_num_rows($rs) > 0):
        while ($row = mysqli_fetch_assoc($rs)):
      ?>
      <tr>
        <td><?= $i ?></td>
        <td><?= htmlspecialchars($row['V_Title']) ?></td>
        <td><?= htmlspecialchars($row['V_Url']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['V_Remarks'])) ?></td>
        <td><a class="link-edit" href="managevideos2.php?editassid=<?= (int)$row['V_id'] ?>">EDIT</a></td>
        <td><a class="link-del"  href="managevideos.php?deleteid=<?= (int)$row['V_id'] ?>" onclick="return confirm('Delete this video?');">DELETE</a></td>
      </tr>
      <?php
        $i++;
        endwhile;
      else: ?>
      <tr><td colspan="6" style="text-align:center; padding:18px">No videos found.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>

<?php include('allfoot.php'); ?>
