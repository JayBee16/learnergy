<?php
session_start();

if (empty($_SESSION["sidx"])) {
    header('Location:studentlogin');
    exit();
}

$userid    = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$userlname = $_SESSION["lname"];

include('studenthead.php');
include('database.php');

// simple title search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$safeSearch = mysqli_real_escape_string($connect, $search);
$sql = "SELECT * FROM video";
if ($safeSearch !== '') {
  $sql .= " WHERE V_Title LIKE '%$safeSearch%'";
}
$sql .= " ORDER BY V_id ASC";
$rs  = mysqli_query($connect, $sql);
?>
<style>
  :root{
    --green:#1fb85c;
    --green-600:#16a34a;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#d1d5db;
    --bg:#ffffff;
    --th:#f8fafc;
    --link:#2563eb;
  }

  .videos-shell{
    max-width:1100px;
    margin:32px auto 56px;
    padding:0 16px;
  }

  .bar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:14px;
  }

  .welcome{
    font-size:14px;color:var(--muted);
  }
  .welcome .name{ color:var(--green-600); font-weight:700; }

  .title{
    flex:1;text-align:center;font-weight:800;color:var(--text);
  }
  .title .accent{ color:var(--green-600); }

  .search{
    display:flex;gap:6px;align-items:center;
  }
  .search input{
    height:34px;border:1px solid var(--border);border-radius:8px;
    padding:0 10px;font-size:13px;min-width:220px;
  }
  .search button{
    height:34px;border:none;border-radius:8px;background:var(--bg);
    padding:0 10px;font-weight:700;cursor:pointer;border:1px solid var(--border);
  }
  .search button:hover{ background:#f3f4f6; }

  table{
    width:100%;border-collapse:collapse;background:var(--bg);
    border:1px solid var(--border);
  }
  th, td{
    border-left:1px solid var(--border);
    border-bottom:1px solid var(--border);
    padding:10px 12px;color:var(--text);
    vertical-align:top;
  }
  th:first-child, td:first-child{ border-left:none; }
  th{
    background:var(--th);font-weight:700;text-align:center;
    font-size:14px;letter-spacing:.2px;
  }
  td:nth-child(1){ width:60px; text-align:center; font-weight:600; }
  td:nth-child(2){ width:28%; text-align:center; font-weight:700; }
  td:nth-child(3){ width:52%; font-size:13px; line-height:1.35; color:#374151; }
  td:nth-child(4){ width:120px; text-align:center; }

  .view-link{
    color:var(--link); font-weight:800; text-decoration:none; letter-spacing:.3px;
  }
  .view-link:hover{ text-decoration:underline; }

  .no-rows{
    text-align:center; padding:16px; color:var(--muted);
  }

  @media (max-width: 760px){
    .bar{ flex-direction:column; gap:8px; }
    .title{ order:-1; }
    .search input{ min-width: 100%; }
    td:nth-child(3){ font-size:12.5px; }
  }
</style>

<div class="videos-shell">
  <div class="bar">
    <div class="welcome">
      Welcome: <span class="name"><?php echo htmlspecialchars($userfname . " " . $userlname); ?></span>
    </div>

    <h2 class="title">Video <span class="accent">Details</span></h2>

    <form class="search" method="GET" action="">
      <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search Video Title">
      <button type="submit">🔍</button>
    </form>
  </div>

  <table>
    <tr>
      <th>#</th>
      <th>Video Title</th>
      <th>Description</th>
      <th>Action</th>
    </tr>

    <?php
    if ($rs && mysqli_num_rows($rs) > 0) {
      $count = 1;
      while ($row = mysqli_fetch_assoc($rs)) {
        ?>
        <tr>
          <td><?php echo $count; ?></td>
          <td><?php echo nl2br(htmlspecialchars($row['V_Title'])); ?></td>
          <td><?php echo nl2br(htmlspecialchars($row['V_Remarks'])); ?></td>
          <td>
            <a class="view-link" href="viewvideos2.php?viewid=<?php echo urlencode($row['V_id']); ?>">VIEW</a>
          </td>
        </tr>
        <?php
        $count++;
      }
    } else {
      echo '<tr><td colspan="4" class="no-rows">No videos found.</td></tr>';
    }
    ?>
  </table>
</div>

<?php include('allfoot.php'); ?>
