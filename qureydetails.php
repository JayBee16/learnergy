<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location: facultylogin'); exit(); }

$fname = $_SESSION["fname"];

include 'fhead.php';
include 'database.php';

/* ------------ DELETE (safe) ------------ */
if (isset($_GET['deleteid'])) {
  $del = (int)$_GET['deleteid'];
  $stmt = mysqli_prepare($connect, "DELETE FROM `query` WHERE Qid = ?");
  mysqli_stmt_bind_param($stmt, "i", $del);
  if (mysqli_stmt_execute($stmt)) {
    echo "<div class='alert alert-success' style='max-width:1080px;margin:16px auto'>
            <b>Success!</b> Query deleted.
          </div>";
  } else {
    echo "<div class='alert alert-danger' style='max-width:1080px;margin:16px auto'>
            Delete failed: ".htmlspecialchars(mysqli_error($connect))."
          </div>";
  }
  mysqli_stmt_close($stmt);
}

/* ------------ FILTER (search box) ------------ */
$filter = trim($_GET['q'] ?? '');
$sql = "SELECT Qid, Eid, `Query`, `Ans` FROM `query`";
$params = [];
if ($filter !== '') {
  $sql .= " WHERE Eid LIKE ? OR `Query` LIKE ? OR `Ans` LIKE ?";
  $like = '%'.$filter.'%';
  $params = [$like, $like, $like];
}
$sql .= " ORDER BY Qid DESC";

$stmt = mysqli_prepare($connect, $sql);
if ($params) {
  mysqli_stmt_bind_param($stmt, "sss", $params[0], $params[1], $params[2]);
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<style>
  :root{
    --green:#1fa73b;
    --border:#dfe6e0;
    --bg:#ffffff;
    --th:#f7fbf8;
    --text:#111827;
    --muted:#6b7280;
  }

  body{
    background:#fafafa;
    font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;
  }

  .page-wrap{
    max-width:1080px;
    margin:24px auto 56px;
    padding:0 16px;
  }

  .topbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:8px;
    gap:12px;
    flex-wrap:wrap; /* allow wrapping on small screens */
  }

  .topbar h3{
    margin:0;
    font-weight:600;
    font-size:16px;
  }

  .topbar h3 .green{
    color:var(--green);
  }

  .searchbox{
    display:flex;
    gap:8px;
    align-items:center;
  }

  .searchbox input{
    width:260px;
    border-radius:999px;
    border:1px solid var(--border);
    padding:6px 12px;
    font-size:13px;
  }

  .searchbox button{
    border-radius:999px;
    font-size:13px;
    white-space:nowrap;
  }

  .page-title{
    margin:8px 0 14px;
    font-size:18px;
    font-weight:600;
    text-align:center;
    color:var(--text);
  }

  .page-title .green{
    color:var(--green);
  }

  /* table wrapper for horizontal scroll */
  .table-wrap{
    border:1px solid var(--border);
    border-radius:10px;
    background:var(--bg);
    overflow-x:auto;
  }

  table.table{
    border-collapse:separate;
    border-spacing:0;
    width:100%;
    min-width:800px; /* keep columns readable; scroll on very small screens */
  }

  table.table th,
  table.table td{
    border:1px solid #e6eee9 !important;
    vertical-align:top;
    padding:8px 10px;
    font-size:13px;
    color:var(--text);
  }

  table.table thead th{
    background:var(--th);
    font-weight:600;
    text-align:center;
  }

  .col-num{
    width:60px;
    text-align:center;
  }

  .col-email{
    width:220px;
  }

  .col-actions{
    width:140px;
    text-align:center;
  }

  .nowrap{
    white-space:nowrap;
  }

  .clamp{
    max-width:100%;
    display:-webkit-box;
    -webkit-line-clamp:7;
    -webkit-box-orient:vertical;
    overflow:hidden;
    line-height:1.25rem;
  }

  .link-edit{
    color:var(--green);
    font-weight:600;
    text-decoration:none;
  }

  .link-del{
    color:#f44336;
    font-weight:600;
    text-decoration:none;
  }

  .link-edit:hover,
  .link-del:hover{
    text-decoration:underline;
  }

  /* --------- Responsive tweaks --------- */
  @media (max-width: 768px){
    .topbar{
      flex-direction:column;
      align-items:flex-start;
    }
    .searchbox{
      width:100%;
      justify-content:flex-start;
    }
    .searchbox input{
      width:100%;
    }
    .page-title{
      font-size:16px;
    }
  }

  @media (max-width: 480px){
    .topbar h3{
      font-size:14px;
    }
    table.table th,
    table.table td{
      font-size:12px;
      padding:6px 8px;
    }
  }
</style>

<div class="page-wrap">
  <div class="topbar">
    <h3>
      Welcome Faculty:
      <a href="welcomefaculty.php"><span class="green"><?= htmlspecialchars($fname) ?></span></a>
    </h3>
    <form class="searchbox" method="get">
      <input type="text" name="q" placeholder="Search…" value="<?= htmlspecialchars($filter) ?>">
      <button class="btn btn-primary btn-sm" type="submit">Search</button>
    </form>
  </div>

  <h3 class="page-title">
    <span class="green">Query</span> Details
  </h3>

  <div class="table-wrap">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th class="col-num">#</th>
          <th class="col-email">Student’s Email</th>
          <th>Query</th>
          <th>Answer</th>
          <th class="col-actions">Action</th>
          <th class="col-actions">Delete</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        while ($row = mysqli_fetch_assoc($res)): ?>
          <tr>
            <td class="text-center"><?= $i ?></td>
            <td><?= htmlspecialchars($row['Eid']) ?></td>
            <td><div class="clamp"><?= nl2br(htmlspecialchars($row['Query'])) ?></div></td>
            <td><div class="clamp"><?= nl2br(htmlspecialchars($row['Ans'])) ?></div></td>
            <td class="text-center">
              <a class="link-edit" href="updatequery.php?gid=<?= (int)$row['Qid'] ?>">EDIT</a>
            </td>
            <td class="text-center">
              <a class="link-del"
                 href="qureydetails.php?deleteid=<?= (int)$row['Qid'] ?>"
                 onclick="return confirm('Delete this query?');">DELETE</a>
            </td>
          </tr>
        <?php $i++; endwhile; ?>
        <?php if ($i === 1): ?>
          <tr><td colspan="6" class="text-center text-muted">No queries found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
mysqli_stmt_close($stmt);
include ('allfoot.php');
?>
