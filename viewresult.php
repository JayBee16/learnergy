<?php
// ✅ Error reporting (dev; you can disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ Start session
session_start();

// ✅ Check login
if (empty($_SESSION["sidx"])) {
    header("Location: studentlogin");
    exit;
}

include('studenthead.php');
include('database.php');

// ✅ Always reload current student data from DB (by email stored in session)
$sidx = mysqli_real_escape_string($connect, $_SESSION["sidx"]);
$getUser = mysqli_query(
    $connect,
    "SELECT ENo, FName, LName, Course FROM studenttable WHERE Eid = '$sidx' LIMIT 1"
);

if ($getUser && mysqli_num_rows($getUser) > 0) {
    $user = mysqli_fetch_assoc($getUser);
    $_SESSION["eno"]   = $user["ENo"];
    $_SESSION["fname"] = $user["FName"];
    $_SESSION["lname"] = $user["LName"];
    $_SESSION["course"] = $user["Course"];
} else {
    die("<div class='alert alert-danger'>❌ Cannot find student info. Please login again.</div>");
}

// ✅ Use fresh session student data
$eno    = intval($_SESSION["eno"]);
$fname  = htmlspecialchars($_SESSION["fname"]);
$lname  = htmlspecialchars($_SESSION["lname"]);
$course = htmlspecialchars($_SESSION["course"] ?? '');
?>

<style>
  :root{
    --green:#16a34a;
    --green-soft:#eaf8f0;
    --border:#e5e7eb;
    --text:#111827;
  }

  body{
    background:#fafafa;
    font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;
  }

  .results-shell{
    max-width:1200px;
    margin:20px auto 60px;
    padding:0 16px;
  }

  /* Top bar (welcome + title + search) */
  .results-topbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:10px;
  }

  .welcome-text{
    font-size:14px;
    color:#111827;
  }
  .welcome-text a{
    color:var(--green);
    font-weight:600;
    text-decoration:none;
  }

  .results-title{
    font-size:20px;
    font-weight:600;
    text-align:center;
    flex:1 1 auto;
    color:#111827;
  }
  .results-title span{
    color:var(--green);
  }

  .results-search{
    display:flex;
    align-items:center;
    gap:8px;
  }

  .results-search-box{
    border:1px solid var(--border);
    border-radius:999px;
    padding:6px 10px;
    display:flex;
    align-items:center;
    gap:6px;
    background:#fff;
  }

  .results-search-box input{
    border:none;
    outline:none;
    font-size:13px;
    min-width:220px;
  }

  .results-search-box button{
    border:none;
    background:transparent;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
  }

  /* Table wrapper */
  .results-table-wrap{
    margin-top:8px;
    border:1px solid var(--border);
    border-radius:10px;
    background:#fff;
    overflow-x:auto;       /* horizontal scroll on small screens */
  }

  table.results-table{
    width:100%;
    min-width:900px;       /* keep columns readable on mobile; scroll instead */
    border-collapse:collapse;
    font-size:13px;
  }

  table.results-table th,
  table.results-table td{
    border:1px solid var(--border);
    padding:8px 10px;
    vertical-align:top;
  }

  table.results-table th{
    background:#f9fafb;
    font-weight:600;
    text-align:center;
  }

  table.results-table td:nth-child(5){
    word-break:break-word; /* assessment name column */
  }

  .text-center{ text-align:center; }

  .status-pass{
    color:#16a34a;
    font-weight:600;
  }
  .status-progress{
    color:#f59e0b;
    font-weight:600;
  }
  .status-fail{
    color:#dc2626;
    font-weight:600;
  }

  /* Responsive tweaks */
  @media (max-width: 992px){
    .results-title{
      font-size:18px;
      text-align:left;
    }
  }

  @media (max-width: 768px){
    .results-topbar{
      flex-direction:column;
      align-items:flex-start;
    }
    .results-search{
      width:100%;
      justify-content:flex-start;
    }
    .results-search-box{
      width:100%;
    }
    .results-search-box input{
      width:100%;
      min-width:0;
    }
  }

  @media (max-width: 480px){
    .welcome-text{ font-size:13px; }
    .results-title{ font-size:16px; }
  }
</style>

<div class="results-shell">

  <!-- TOP BAR -->
  <div class="results-topbar">
    <div class="welcome-text">
      Welcome:
      <a href="welcomestudent.php"><?= $fname . ' ' . $lname ?></a>
    </div>

    <div class="results-title">
      Your <span>Assessment Results</span>
    </div>

    <div class="results-search">
      <div class="results-search-box">
        <input type="text"
               id="resultsSearch"
               placeholder="Search Assessment Name">
        <button type="button" aria-label="Search">
          <!-- simple search icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#16a34a" viewBox="0 0 16 16">
            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242.656a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <?php
  // ✅ Strictly get results for the logged-in student
  $query = "
      SELECT 
          r.Eno,
          r.Marks,
          CONCAT(s.FName, ' ', s.LName) AS FullName,
          e.ExamName,
          e.Subject,
          s.Course,
          a.SubmittedAt
      FROM result r
      INNER JOIN studenttable s ON r.Eno = s.ENo
      INNER JOIN examdetails  e ON r.Ex_ID = e.ExamID
      LEFT  JOIN examans      a ON r.Ex_ID = a.ExamID AND r.Eno = a.Senrl
      WHERE r.Eno = '$eno'
      ORDER BY e.ExamID DESC
  ";

  $result = mysqli_query($connect, $query);

  if (!$result || mysqli_num_rows($result) === 0): ?>
    <div class="alert alert-warning mt-3">
      ⚠️ No results found for your account.
    </div>
  <?php else: ?>

    <div class="results-table-wrap">
      <table class="results-table" id="resultsTable">
        <thead>
          <tr>
            <th style="width:40px;">#</th>
            <th style="width:90px;">Enrolment No.</th>
            <th style="width:160px;">Full Name</th>
            <th style="width:120px;">Section</th>
            <th style="width:220px;">Assessment Name</th>
            <th style="width:120px;">Subject</th>
            <th style="width:140px;">Submitted At</th>
            <th style="width:90px;">Marks</th>
          </tr>
        </thead>
        <tbody>
        <?php
          $count = 1;
          while ($row = mysqli_fetch_assoc($result)) {

            $mark  = trim((string)($row['Marks'] ?? ''));
            $markLc = strtolower($mark);

            if ($markLc === 'pass') {
              $statusClass = 'status-pass';
            } elseif ($markLc === 'in progress' || $markLc === 'in-progress') {
              $statusClass = 'status-progress';
            } elseif ($mark === '') {
              $statusClass = '';
            } else {
              $statusClass = 'status-fail';
            }

            // ✅ Format SubmittedAt safely
            $submittedAtRaw = $row['SubmittedAt'] ?? null;
            if (!empty($submittedAtRaw) && $submittedAtRaw !== '0000-00-00 00:00:00') {
              $ts = strtotime($submittedAtRaw);
              $submittedAt = ($ts !== false) ? date('d/m/Y g:i A', $ts) : '—';
            } else {
              $submittedAt = '—';
            }
        ?>
          <tr>
            <td class="text-center"><?= $count; ?></td>
            <td class="text-center"><?= htmlspecialchars($row['Eno']); ?></td>
            <td><?= htmlspecialchars($row['FullName']); ?></td>
            <td class="text-center"><?= htmlspecialchars($row['Course']); ?></td>
            <td><?= htmlspecialchars($row['ExamName']); ?></td>
            <td class="text-center"><?= htmlspecialchars($row['Subject']); ?></td>
            <td class="text-center"><?= $submittedAt; ?></td>
            <td class="text-center">
              <?php if ($mark === ''): ?>
                —
              <?php else: ?>
                <span class="<?= $statusClass; ?>"><?= htmlspecialchars($mark); ?></span>
              <?php endif; ?>
            </td>
          </tr>
        <?php
            $count++;
          }
          mysqli_close($connect);
        ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
  // Simple client-side filter by Assessment Name column
  const searchInput = document.getElementById('resultsSearch');
  const tableBody   = document.querySelector('#resultsTable tbody');

  if (searchInput && tableBody) {
    searchInput.addEventListener('input', function () {
      const needle = this.value.trim().toLowerCase();
      const rows = tableBody.rows;
      for (let i = 0; i < rows.length; i++) {
        const assessCell = rows[i].cells[4]; // Assessment Name column
        const text = assessCell ? assessCell.innerText.toLowerCase() : '';
        rows[i].style.display = text.includes(needle) ? '' : 'none';
      }
    });
  }
</script>

<?php include('allfoot.php'); ?>
