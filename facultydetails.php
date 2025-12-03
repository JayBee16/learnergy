<?php
// -------------------- Session gate --------------------
session_start();
if (!isset($_SESSION["umail"]) || $_SESSION["umail"] === "") {
    header('Location: AdminLogin.php');
    exit;
}
$userid = $_SESSION["umail"];

// -------------------- DB connection --------------------
include("database.php");

// -------------------- Delete (safe) --------------------
$alert = "";
if (isset($_GET['deleteid'])) {
    $deleteid = (int) $_GET['deleteid'];
    if ($deleteid > 0) {
        $delStmt = mysqli_prepare($connect, "DELETE FROM facutlytable WHERE FID = ?");
        mysqli_stmt_bind_param($delStmt, "i", $deleteid);
        if (mysqli_stmt_execute($delStmt)) {
            $alert = "<div class='alert alert-success mt-3 mb-0'>Faculty details have been deleted.</div>";
        } else {
            $alert = "<div class='alert alert-danger mt-3 mb-0'>Faculty deletion failed. " . htmlspecialchars(mysqli_error($connect)) . "</div>";
        }
        mysqli_stmt_close($delStmt);
    }
}

// -------------------- Read (with optional search) --------------------
$q = trim($_GET['q'] ?? "");

$sql = "SELECT FID, FName, Addrs, Gender, JDate, PhNo, Email, City, FaName, EmergencyContact
        FROM facutlytable";
$params = [];
$types  = "";

if ($q !== "") {
    // search across common columns
    $sql .= " WHERE FName LIKE ? OR Email LIKE ? OR Addrs LIKE ? OR City LIKE ? OR PhNo LIKE ? OR FaName LIKE ? OR EmergencyContact LIKE ?";
    $needle = "%$q%";
    $params = [$needle,$needle,$needle,$needle,$needle,$needle,$needle];
    $types  = "sssssss";
}
$sql .= " ORDER BY FID DESC";

$stmt = mysqli_prepare($connect, $sql);
if ($types) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// -------------------- ADMIN HEAD (HTML skeleton, CSS/JS includes) --------------------
include 'adminhead.php';
?>

<style>
  :root{
    --green:#2ECC71;
    --border:#e8e8e8;
  }

  body{
    background:#fafafa;
    font-family:"Poppins", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
  }

  .page-shell{
    max-width:1200px;
    margin:20px auto 60px;
    padding:0 12px;
  }

  .page-wrap{
    border:1px solid var(--border);
    border-radius:14px;
    background:#fff;
    padding:18px;
    box-shadow:0 4px 14px rgba(0,0,0,.03);
  }

  /* TOP STRIP */
  .topbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:16px;
  }

  .welcome{
    color:#000;
    font-size:14px;
  }
  .welcome .name{
    color:var(--green);
    font-weight:600;
  }

  .title{
    font-weight:600;
    color:#444;
    font-size:20px;
    text-align:center;
    flex:1 1 auto;
  }

  .search-box{
    border:1px solid var(--border);
    border-radius:999px;
    padding:.4rem .75rem;
    display:flex;
    align-items:center;
    gap:.5rem;
    background:#fff;
  }

  .search-box input{
    border:0;
    outline:0;
    width:220px;
    max-width:100%;
    font-size:13px;
  }

  .search-box button{
    border:none;
    background:transparent;
    cursor:pointer;
    padding:0;
    display:flex;
    align-items:center;
    justify-content:center;
  }

  /* BUTTON: ADD */
  .btn-add{
    background:#eaf8f0;
    border:1px solid #cfeedd;
    color:#2a9d5b;
    font-weight:600;
    border-radius:10px;
    font-size:13px;
    padding:7px 12px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:6px;
  }
  .btn-add:hover{
    background:#dff4e9;
    color:#218c50;
  }

  /* TABLE */
  .table-wrap{
    margin-top:12px;
  }

  .table thead th{
    background:#f6f7f8;
    color:#4d4d4d;
    font-weight:600;
    font-size:12px;
    vertical-align:middle;
  }

  .table td,
  .table th{
    vertical-align:middle;
    font-size:12.5px;
  }

  .table-striped>tbody>tr:nth-of-type(odd)>*{
    --bs-table-accent-bg:#fbfbfb;
  }

  .sticky-actions{
    white-space:nowrap;
  }

  .link-edit{
    color:#2ECC71;
    font-weight:700;
    text-decoration:none;
  }
  .link-delete{
    color:#ff3b30;
    font-weight:700;
    text-decoration:none;
  }
  .link-edit:hover,
  .link-delete:hover{
    text-decoration:underline;
  }

  /* Para hindi mag-overlap ang long text */
  td:nth-child(2), /* Full Name */
  td:nth-child(3), /* Address */
  td:nth-child(7), /* Email */
  td:nth-child(8){ /* Emergency Contact Name */
    word-break:break-word;
  }

  @media (max-width: 991.98px){
    .title{
      text-align:left;
      flex-basis:100%;
      margin-left:0;
    }
    .search-box input{
      width:140px;
    }
  }
</style>

<div class="page-shell">
  <div class="topbar">
    <div class="welcome">
      Welcome <span class="name">Admin</span>
    </div>

    <div class="title text-center">
      Faculty Details
    </div>

    <form class="d-flex" role="search" method="get" action="facultydetails.php">
      <div class="search-box">
        <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search">
        <button class="btn btn-sm p-0" type="submit" title="Search">
          <i class="bi bi-search"></i>
        </button>
      </div>
    </form>
  </div>

  <!-- Alert (delete success/fail) -->
  <?php if ($alert) echo $alert; ?>

  <!-- Add button -->
  <div class="my-3">
    <a href="addnewfaculty.php" class="btn btn-add">
      <i class="bi bi-plus-lg"></i> Add New Faculty
    </a>
  </div>

  <!-- Table -->
  <div class="page-wrap">
    <div class="table-wrap table-responsive">
      <table class="table table-striped table-hover align-middle mb-0">
        <thead>
          <tr>
            <th style="min-width:90px;">Faculty ID</th>
            <th style="min-width:180px;">Full Name</th>
            <th style="min-width:160px;">Address</th>
            <th style="min-width:90px;">Gender</th>
            <th style="min-width:120px;">Joining Date</th>
            <th style="min-width:130px;">Contact</th>
            <th style="min-width:200px;">Email</th>
            <th style="min-width:180px;">Emergency Contact Name</th>
            <th style="min-width:150px;">Emergency Contact</th>
            <th style="min-width:140px;">City / Province</th>
            <th style="min-width:90px;">Action</th>
            <th style="min-width:90px;">Delete</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['FID']); ?></td>
            <td><?php echo htmlspecialchars($row['FName']); ?></td>
            <td><?php echo htmlspecialchars($row['Addrs']); ?></td>
            <td><?php echo htmlspecialchars($row['Gender']); ?></td>
            <td><?php echo htmlspecialchars($row['JDate']); ?></td>
            <td><?php echo htmlspecialchars($row['PhNo']); ?></td>
            <td><?php echo htmlspecialchars($row['Email']); ?></td>
            <td><?php echo htmlspecialchars($row['FaName']); ?></td>
            <td><?php echo htmlspecialchars($row['EmergencyContact']); ?></td>
            <td><?php echo htmlspecialchars($row['City']); ?></td>
            <td class="sticky-actions">
              <a class="link-edit" href="updatefaculty.php?fid=<?php echo urlencode($row['FID']); ?>">EDIT</a>
            </td>
            <td class="sticky-actions">
              <a class="link-delete"
                 href="facultydetails.php?deleteid=<?php echo urlencode($row['FID']); ?>"
                 onclick="return confirm('Are you sure you want to delete this faculty?');">
                 DELETE
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
// close statement & connection
mysqli_stmt_close($stmt);
mysqli_close($connect);

// FOOTER (closes body/html, scripts, etc.)
include 'allfoot.php';
?>
