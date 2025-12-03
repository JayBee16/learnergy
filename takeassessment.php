<?php
session_start();
if (empty($_SESSION["sidx"])) { header('Location:studentlogin'); exit(); }

$userid    = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$userlname = $_SESSION["lname"];

include('studenthead.php');
include('database.php');

/* ---------- Student grade from Course (e.g., "Grade 9 - Section 5") ---------- */
$studentGrade = null;
$safeId = mysqli_real_escape_string($connect, $userid);
$q = ctype_digit((string)$userid)
     ? "SELECT Course FROM studenttable WHERE ENo = '$safeId' LIMIT 1"
     : "SELECT Course FROM studenttable WHERE Eid = '$safeId' LIMIT 1";

if ($res = mysqli_query($connect, $q)) {
  if ($row = mysqli_fetch_assoc($res)) {
    if (preg_match('/Grade\s+(\d{1,2})/i', (string)$row['Course'], $m)) $studentGrade = (int)$m[1];
  }
  mysqli_free_result($res);
}

/* ---------- Detect ForGrade column ---------- */
$hasForGrade = false;
if ($chk = mysqli_query($connect, "SHOW COLUMNS FROM `examdetails` LIKE 'ForGrade'")) {
  $hasForGrade = mysqli_num_rows($chk) > 0;
  mysqli_free_result($chk);
}

/* ---------- Filters (GET) ---------- */
$selSubject = isset($_GET['subject']) ? trim($_GET['subject']) : '';
$selGrade   = isset($_GET['grade'])   ? trim($_GET['grade'])   : '';
$searchQ    = isset($_GET['q'])       ? trim($_GET['q'])       : '';

$where = [];
if ($selSubject !== '') {
  $s = mysqli_real_escape_string($connect, $selSubject);
  $where[] = "ed.Subject = '$s'";
}
if ($selGrade !== '' && ctype_digit($selGrade) && $hasForGrade) {
  $where[] = "ed.ForGrade = ".((int)$selGrade);
}
if ($searchQ !== '') {
  $s = mysqli_real_escape_string($connect, $searchQ);
  $where[] = "ed.ExamName LIKE '%$s%'";
}
$filterSQL = count($where) ? "WHERE ".implode(" AND ", $where) : "";

/* ---------- Build SELECT safely ---------- */
$cols = "ed.ExamID, ed.ExamName, ed.Subject, ed.FilePath, ed.ExamDesc" . ($hasForGrade ? ", ed.ForGrade" : "");
$sql  = "SELECT $cols FROM examdetails ed $filterSQL ORDER BY ed.ExamID DESC";
$result = mysqli_query($connect, $sql);

/* subjects for dropdown */
$subOpts = [];
$subRes = mysqli_query($connect, "SELECT DISTINCT Subject FROM examdetails ORDER BY Subject ASC");
while ($r = mysqli_fetch_assoc($subRes)) { if ($r['Subject']!=='') $subOpts[] = $r['Subject']; }
mysqli_free_result($subRes);
?>
<style>
  :root{
    --green:#1da34a;
    --dark:#0f3d18;
    --gray:#e5e7eb;
    --text:#111827;
  }

  .page-top{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:12px;
    margin:6px 0 14px;
    flex-wrap:wrap; /* allow wrapping on smaller screens */
  }

  .title{
    font-weight:700;
    text-align:center;
  }

  .filters{
    display:flex;
    gap:10px;
    align-items:center;
    flex-wrap:wrap; /* so they wrap on smaller screens */
  }

  .chip{
    position:relative;
  }

  .chip select,
  .search input{
    border:1px solid var(--gray);
    border-radius:16px;
    padding:6px 14px;
    outline:none;
    min-width:120px;
    background:#fff;
    font-size:14px;
  }

  .search{
    display:flex;
    align-items:center;
    gap:8px;
  }

  .search input{
    min-width:220px;
  }

  .search .btn{
    white-space:nowrap;
  }

  .btn{
    background:var(--green);
    color:#fff;
    border:none;
    border-radius:16px;
    padding:8px 14px;
    font-weight:700;
    font-size:13px;
  }

  .btn-sm{
    padding:6px 10px;
    font-size:12px;
  }

  .table-wrap{
    margin-top:8px;
    overflow-x:auto;        /* horizontal scroll on small screens */
  }

  table.pretty{
    width:100%;
    min-width:750px;        /* so columns don’t sobrang siksik sa mobile */
    border-collapse:separate;
    border-spacing:0;
    background:#fff;
  }

  table.pretty th,
  table.pretty td{
    border:1px solid var(--gray);
    padding:8px 10px;
    font-size:13px;
  }

  table.pretty th{
    background:#f9fafb;
    font-weight:700;
    text-align:center;
  }

  table.pretty th:first-child{ border-top-left-radius:8px; }
  table.pretty th:last-child{  border-top-right-radius:8px; }

  table.pretty td{
    vertical-align:top;
  }

  .start-link{
    color:var(--green);
    font-weight:800;
    text-decoration:none;
  }
  .start-link:hover{
    text-decoration:underline;
  }

  .center{ text-align:center; }

  /* ---------- Responsive tweaks ---------- */

  @media (max-width: 992px){
    .title h3{
      font-size:20px;
    }
  }

  @media (max-width: 768px){
    .page-top{
      flex-direction:column;
      align-items:flex-start;
    }

    .title{
      text-align:left;
      width:100%;
    }

    .filters{
      width:100%;
      justify-content:flex-start;
    }

    .filters .chip,
    .filters .search{
      width:100%;
    }

    .filters select,
    .search input{
      width:100%;
      min-width:0;
    }

    .search{
      justify-content:flex-start;
    }

    table.pretty th,
    table.pretty td{
      font-size:12px;
      padding:6px 8px;
    }
  }

  @media (max-width: 480px){
    .title h3{
      font-size:18px;
    }
    .center{ font-size:14px; }
  }
</style>

<div class="container">
  <div class="row">
    <div class="col-12">
      <div class="page-top">
        <div class="title">
          <h3 style="margin:0;">
            Welcome:
            <a href="welcomestudent.php" style="color:#16a34a;text-decoration:none;">
              <?php echo htmlspecialchars($userfname.' '.$userlname); ?>
            </a>
          </h3>
          <div class="center" style="margin-top:4px;">Take Assessment</div>
        </div>

        <form class="filters" method="get">
          <div class="chip">
            <select name="subject">
              <option value="">▼ Subject</option>
              <?php foreach ($subOpts as $opt): ?>
                <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo ($selSubject===$opt)?'selected':''; ?>>
                  <?php echo htmlspecialchars(ucfirst($opt)); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="chip">
            <select name="grade">
              <option value="">▼ Grade</option>
              <?php for ($g=1;$g<=12;$g++): ?>
                <option value="<?php echo $g; ?>" <?php echo ($selGrade!=='' && (int)$selGrade===$g)?'selected':''; ?>>
                  <?php echo $g; ?>
                </option>
              <?php endfor; ?>
            </select>
          </div>

          <div class="search">
            <input type="text" name="q" placeholder="Search Assessment Name" value="<?php echo htmlspecialchars($searchQ); ?>">
            <button class="btn btn-sm" type="submit">Search</button>
          </div>
        </form>
      </div>

      <div class="table-wrap">
        <table class="pretty">
          <tr>
            <th style="width:60px;">#</th>
            <th style="width:200px;">Assessment Name</th>
            <th style="width:120px;">Subject</th>
            <th style="width:100px;">For Grade</th>
            <th style="width:140px;">File</th>
            <th>Description</th>
            <th style="width:100px;">Action</th>
          </tr>

          <?php
          $count = 1;
          while ($row = mysqli_fetch_assoc($result)):
            $examID   = (int)$row['ExamID'];
            $examName = htmlspecialchars($row['ExamName']);
            $subject  = htmlspecialchars($row['Subject']);
            $desc     = htmlspecialchars($row['ExamDesc']);
            $filePath = trim((string)$row['FilePath']);
            $fileLink = $filePath
                        ? "<a href='".htmlspecialchars($filePath)."' target='_blank'>"
                          .htmlspecialchars(basename($filePath))."</a>"
                        : "No file";
            $forGrade = ($hasForGrade && isset($row['ForGrade'])) ? (int)$row['ForGrade'] : null;

            // If ForGrade column doesn't exist, let everyone start; else enforce grade match
            $canTake = $hasForGrade ? ($studentGrade !== null && $forGrade !== null && $forGrade === $studentGrade) : true;
          ?>
          <tr>
            <td class="center"><?php echo $count; ?></td>
            <td><?php echo $examName; ?></td>
            <td class="center"><?php echo ucfirst($subject); ?></td>
            <td class="center"><?php echo $hasForGrade ? ($forGrade ?: '—') : '—'; ?></td>
            <td><?php echo $fileLink; ?></td>
            <td style="line-height:1.2;"><?php echo $desc; ?></td>
            <td class="center">
              <?php if ($canTake): ?>
                <a class="start-link" href="takeassessment2.php?exid=<?php echo $examID; ?>">START</a>
              <?php else: ?>
                <span style="color:#9ca3af;">START</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php
            $count++;
          endwhile;
          mysqli_close($connect);
          ?>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include('allfoot.php'); ?>
