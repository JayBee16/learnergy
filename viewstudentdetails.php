<?php
session_start();

if (empty($_SESSION["fidx"])) {
    header('Location:facultylogin');
    exit();
}

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

/* -------- Search (by name, email, ENo) -------- */
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$where = '';
if ($q !== '') {
    $s = mysqli_real_escape_string($connect, $q);
    $where = "WHERE CONCAT(IFNULL(FName,''),' ',IFNULL(LName,'')) LIKE '%$s%'
              OR Eid LIKE '%$s%'
              OR ENo LIKE '%$s%'";
}

$sql = "SELECT ENo, FName, LName, Addrs, Gender, Course, DOB, PhNo, Eid, FaName, EmergencyContact
        FROM studenttable
        $where
        ORDER BY ENo ASC";
$rs = mysqli_query($connect, $sql);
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
  }

  body{
    background:#fafafa;
    font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;
  }

  .wrap{
    max-width:1120px;
    margin:26px auto 56px;
    padding:0 16px;
  }

  .bar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:14px;
    flex-wrap:wrap; /* allow wrapping for smaller screens */
  }

  .welcome{
    font-size:16px;
    color:var(--text);
  }
  .welcome .name{
    color:var(--green-600);
    font-weight:700;
    display:block;
  }

  .title{
    flex:1;
    text-align:center;
    font-weight:700;
    color:var(--text);
  }

  .search{
    display:flex;
    align-items:center;
    gap:6px;
  }
  .search input{
    height:34px;
    border:1px solid var(--border);
    border-radius:8px;
    padding:0 10px;
    min-width:220px;
    font-size:13px;
  }
  .search button{
    height:34px;
    border:1px solid var(--border);
    border-radius:8px;
    background:#fff;
    padding:0 10px;
    font-weight:700;
    cursor:pointer;
  }
  .search button:hover{
    background:#f3f4f6;
  }

  /* table wrapper for horizontal scroll on mobile */
  .table-container{
    border:1px solid var(--border);
    border-radius:10px;
    background:var(--bg);
    overflow-x:auto;
  }

  table.student-table{
    width:100%;
    min-width:900px; /* keep columns readable; scroll instead on very small screens */
    border-collapse:collapse;
  }

  table.student-table th,
  table.student-table td{
    border-left:1px solid var(--border);
    border-bottom:1px solid var(--border);
    padding:10px 12px;
    color:#111827;
    vertical-align:top;
    font-size:14px;
  }

  table.student-table th:first-child,
  table.student-table td:first-child{
    border-left:none;
  }

  table.student-table th{
    background:var(--th);
    font-weight:700;
    text-align:left;
    font-size:14px;
  }

  /* just to guide widths; table can still scroll */
  table.student-table td:nth-child(1){ width:120px; }
  table.student-table td:nth-child(2){ width:180px; }
  table.student-table td:nth-child(3){ width:180px; }
  table.student-table td:nth-child(4){ width:90px; }
  table.student-table td:nth-child(5){ width:140px; }
  table.student-table td:nth-child(6){ width:120px; }
  table.student-table td:nth-child(7){ width:120px; }
  table.student-table td:nth-child(8){ width:180px; }
  table.student-table td:nth-child(9){ width:160px; }
  table.student-table td:nth-child(10){ width:150px; }

  /* --------- RESPONSIVE --------- */
  @media (max-width: 780px){
    .wrap{
      margin:18px auto 40px;
      padding:0 12px;
    }
    .bar{
      flex-direction:column;
      align-items:flex-start;
      gap:8px;
    }
    .title{
      order:-1;
      text-align:left;
      width:100%;
    }
    .search{
      width:100%;
      justify-content:flex-start;
    }
    .search input{
      min-width:0;
      width:100%;
    }
    table.student-table th,
    table.student-table td{
      font-size:13px;
      padding:8px 10px;
    }
  }

  @media (max-width: 480px){
    .welcome{ font-size:14px; }
    .title{ font-size:16px; }
  }
</style>

<div class="wrap">
  <div class="bar">
    <div class="welcome">
      Welcome Faculty:
      <span class="name"><?php echo htmlspecialchars("Data ".$fname); ?></span>
    </div>

    <div class="title">Student Details</div>

    <form class="search" method="GET" action="">
      <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search">
      <button type="submit">🔍</button>
    </form>
  </div>

  <div class="table-container">
    <table class="student-table">
      <tr>
        <th>Enrollment No.</th>
        <th>Name</th>
        <th>Address</th>
        <th>Gender</th>
        <th>Grade and Section</th>
        <th>Date Of Birth</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Guardian Name</th>
        <th>Emergency Contact</th>
      </tr>
      <?php
        if ($rs && mysqli_num_rows($rs) > 0) {
          while ($row = mysqli_fetch_assoc($rs)) {
            echo '<tr>';
            echo '<td>'.htmlspecialchars($row['ENo']).'</td>';
            echo '<td>'.htmlspecialchars(trim($row['FName'].' '.$row['LName'])).'</td>';
            echo '<td>'.htmlspecialchars($row['Addrs']).'</td>';
            echo '<td>'.htmlspecialchars($row['Gender']).'</td>';
            echo '<td>'.htmlspecialchars($row['Course']).'</td>';
            echo '<td>'.htmlspecialchars($row['DOB']).'</td>';
            echo '<td>'.htmlspecialchars($row['PhNo']).'</td>';
            echo '<td>'.htmlspecialchars($row['Eid']).'</td>';
            echo '<td>'.htmlspecialchars($row['FaName']).'</td>';
            echo '<td>'.htmlspecialchars($row['EmergencyContact']).'</td>';
            echo '</tr>';
          }
        } else {
          echo "<tr><td colspan='10' style='text-align:center;color:#6b7280;padding:16px;'>No students found.</td></tr>";
        }
        mysqli_free_result($rs);
        mysqli_close($connect);
      ?>
    </table>
  </div>
</div>

<?php include('allfoot.php'); ?>
