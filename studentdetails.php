<?php
session_start();
if (!isset($_SESSION["umail"]) || $_SESSION["umail"] == "") {
  header('Location:AdminLogin.php'); exit;
}
$userid = $_SESSION["umail"];
?>
<?php include('adminhead.php'); ?>

<?php
include("database.php");

/* delete */
if (isset($_GET['delete'])) {
  $deleteId = (int) $_GET['delete'];
  $sql = "DELETE FROM studenttable WHERE ENo = $deleteId";
  if (mysqli_query($connect, $sql)) {
    $flash = ['type'=>'success','msg'=>'Student record deleted.'];
  } else {
    $flash = ['type'=>'danger','msg'=>'Unable to delete record. Please try again.'];
  }
}

/* data */
$sql = "SELECT * FROM studenttable ORDER BY ENo ASC";
$result = mysqli_query($connect, $sql);
?>

<style>
  :root{
    --green:#22a047;
    --green-dark:#0f6c43;
    --ink:#111418;
    --muted:#6b7a72;
    --line:#e7ece9;
    --bg:#ffffff;
  }

  body{
    background:#f5f7f6;
  }

  .page-wrap{
    max-width:1080px;
    margin:24px auto 64px;
    padding:0 12px; /* para hindi dumikit sa gilid */
  }

  /* TOP BAR */
  .topbar{
    display:grid;
    grid-template-columns:1fr auto 1fr;
    align-items:center;
    gap:16px;
    margin-bottom:18px;
  }
  .welcome{
    color:#5b6a62;
    font-size:14px;
  }
  .welcome a{
    color:var(--green);
    font-weight:700;
    text-decoration:none;
  }
  .title{
    justify-self:center;
    font-weight:700;
    margin:0;
    color:var(--ink);
    font-size:20px;
  }
  .title span{
    color:var(--green);
  }
  .searchbox{
    justify-self:end;
    display:flex;
    gap:8px;
    align-items:center;
  }
  .searchbox input{
    width:260px;
    max-width:100%;
    border:1px solid var(--line);
    outline:none;
    border-radius:999px;
    padding:8px 14px;
    font-size:13px;
    background:#fff;
  }
  .searchbox button{
    border:none;
    padding:8px 10px;
    border-radius:999px;
    background:#eaf6ef;
    color:var(--green);
    cursor:pointer;
  }

  .actions-row{
    display:flex;
    gap:10px;
    align-items:center;
    margin:0 0 14px;
  }
  .btn-add{
    display:inline-flex;
    align-items:center;
    gap:8px;
    border:none;
    background:linear-gradient(180deg,#39b26a,#1c8f49);
    color:#fff;
    padding:8px 14px;
    border-radius:10px;
    font-size:13px;
    font-weight:600;
    text-decoration:none;
  }
  .btn-add i{
    background:#fff2;
    width:22px;
    height:22px;
    display:grid;
    place-items:center;
    border-radius:999px;
  }

  /* TABLE WRAPPER */
  .table-responsive{
    margin-top:6px;
    border:1px solid var(--line);
    border-radius:12px;
    background:var(--bg);
    overflow-x:auto;          /* ✅ horizontal scroll on small screens */
  }

  .tbl{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
    background:var(--bg);
    /* para hindi siksikan columns; scroll na lang on small screens */
    min-width:1000px;
  }
  .tbl thead th{
    font-size:12px;
    letter-spacing:.02em;
    color:#4b5b53;
    background:#f6fbf8;
    border-bottom:1px solid var(--line);
    padding:10px 6px;
    text-align:center;
    vertical-align:middle;
  }
  .tbl td{
    border-bottom:1px solid var(--line);
    padding:8px 6px;
    font-size:12.5px;
    vertical-align:middle;
  }
  .tbl tr:last-child td{
    border-bottom:none;
  }

  /* column widths */
  .col-idx{width:40px; text-align:center; font-weight:700;}
  .col-en{width:95px; text-align:center;}
  .col-gs{width:110px; text-align:center;}
  .col-dob{width:105px; text-align:center;}
  .col-contact{width:120px; text-align:center;}
  .col-pass{width:110px; text-align:center;}
  .col-action{width:70px; text-align:center;}
  .col-delete{width:70px; text-align:center;}

  /* Para hindi magkapatong text sa loob ng cells */
  .tbl td:nth-child(3),  /* Name */
  .tbl td:nth-child(4),  /* Address */
  .tbl td:nth-child(9),  /* Email */
  .tbl td:nth-child(10){ /* Guardian Name */
    word-break:break-word;
  }

  /* links */
  .link-edit{
    color:#19a05a;
    font-weight:800;
    text-transform:uppercase;
    font-size:12px;
    text-decoration:none;
  }
  .link-del{
    color:#d12e2e;
    font-weight:800;
    text-transform:uppercase;
    font-size:12px;
    text-decoration:none;
  }

  .link-edit:hover,
  .link-del:hover{
    text-decoration:underline;
  }

  /* RESPONSIVE FIXES */
  /* sa mas makitid (kasi may admin sidebar ka pa) */
  @media (max-width:1200px){
    .topbar{
      grid-template-columns:1fr;
      align-items:flex-start;
    }
    .title{
      justify-self:flex-start;
      margin-top:4px;
    }
    .searchbox{
      justify-self:flex-start;
      width:100%;
    }
    .searchbox input{
      width:100%;
    }
  }

  @media (max-width:900px){
    .page-wrap{
      margin-top:16px;
      padding:0 8px;
    }
    .tbl thead th,
    .tbl td{
      padding:8px 4px;
      font-size:12px;
    }
  }

  @media (max-width:600px){
    .title{
      font-size:18px;
    }
    .welcome{
      font-size:13px;
    }
    .btn-add{
      font-size:12px;
      padding:7px 12px;
    }
  }
</style>


<div class="container page-wrap">

  <div class="topbar">
    <div class="welcome">Welcome <a href="welcomeadmin.php">Admin</a></div>
    <h3 class="title">Student <span>Details</span></h3>
    <div class="searchbox">
      <input type="text" id="search" placeholder="Search">
      <button type="button" aria-label="search" onclick="document.getElementById('search').focus()">🔍</button>
    </div>
  </div>

  <?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type']; ?>"><?= htmlspecialchars($flash['msg']); ?></div>
  <?php endif; ?>

  <div class="actions-row">
    <a href="addnewstudent.php" class="btn-add"><i>＋</i> Add New Student</a>
  </div>

  <div class="table-responsive">
    <table class="tbl" id="studentsTable">
      <thead>
        <tr>
          <th class="col-idx">#</th>
          <th class="col-en">Enrollment No.</th>
          <th>Name</th>
          <th>Address</th>
          <th>Gender</th>
          <th class="col-gs">Grade and Section</th>
          <th class="col-dob">Date Of Birth</th>
          <th class="col-contact">Contact</th>
          <th>Email</th>
          <th>Guardian Name</th>
          <th>Emergency Contact</th>
          <th class="col-pass">Password</th>
          <th class="col-action">Action</th>
          <th class="col-delete">Delete</th>
        </tr>
      </thead>
      <tbody>
      <?php
        $i=1;
        while ($row = mysqli_fetch_assoc($result)):
          $eNo = $row['ENo'] ?? '';
      ?>
        <tr>
          <td class="col-idx"><?= $i++; ?></td>
          <td class="col-en"><?= htmlspecialchars($eNo); ?></td>
          <td><?= htmlspecialchars($row['FName'].' '.$row['LName']); ?></td>
          <td><?= htmlspecialchars($row['Addrs']); ?></td>
          <td><?= htmlspecialchars($row['Gender']); ?></td>
          <td class="col-gs"><?= htmlspecialchars($row['Course']); ?></td>
          <td class="col-dob"><?= htmlspecialchars($row['DOB']); ?></td>
          <td class="col-contact"><?= htmlspecialchars($row['PhNo']); ?></td>
          <td><?= htmlspecialchars($row['Eid']); ?></td>
          <td><?= htmlspecialchars($row['FaName']); ?></td>
          <td><?= htmlspecialchars($row['EmergencyContact']); ?></td>
          <td class="col-pass"><?= htmlspecialchars($row['Pass']); ?></td>
          <td class="col-action">
            <a class="link-edit" href="updatestudent.php?eno=<?= urlencode($eNo); ?>">EDIT</a>
          </td>
          <td class="col-delete">
            <a class="link-del" href="studentdetails.php?delete=<?= urlencode($eNo); ?>"
               onclick="return confirm('Are you sure you want to delete this student?')">DELETE</a>
          </td>
        </tr>
      <?php endwhile; mysqli_close($connect); ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  // client-side table filter (by name, course, email, eno)
  const q = document.getElementById('search');
  const tbody = document.querySelector('#studentsTable tbody');
  q.addEventListener('input', function(){
    const needle = this.value.trim().toLowerCase();
    for (const row of tbody.rows){
      // columns: 1 eno, 2 name, 5 course, 8 email
      const hay = [
        row.cells[1].innerText,
        row.cells[2].innerText,
        row.cells[5].innerText,
        row.cells[8].innerText
      ].join(' ').toLowerCase();
      row.style.display = hay.includes(needle) ? '' : 'none';
    }
  });
</script>

<?php include('allfoot.php'); ?>
