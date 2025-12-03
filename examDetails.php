<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location:facultylogin'); exit(); }

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

/* ---------------- Actions ---------------- */
if (isset($_GET['deleteid'], $_GET['senrl'])) {
  $eid = (int)$_GET['deleteid'];
  $sen = mysqli_real_escape_string($connect, $_GET['senrl']);
  $stmt = mysqli_prepare($connect, "DELETE FROM examans WHERE ExamID=? AND Senrl=?");
  mysqli_stmt_bind_param($stmt, "is", $eid, $sen);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
}

if (isset($_GET['checkid'], $_GET['senrl'])) {
  $cid = (int)$_GET['checkid'];
  $sen = mysqli_real_escape_string($connect, $_GET['senrl']);
  $by  = mysqli_real_escape_string($connect, $fname);
  $stmt = mysqli_prepare($connect, "UPDATE examans SET Checked=1, CheckedBy=? WHERE ExamID=? AND Senrl=?");
  mysqli_stmt_bind_param($stmt, "sis", $by, $cid, $sen);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
}

/* ---------------- Filters ---------------- */
$fltSubject    = isset($_GET['subject'])    ? trim($_GET['subject'])    : '';
$fltAssessment = isset($_GET['assessment']) ? trim($_GET['assessment']) : '';
$fltGrade      = isset($_GET['grade'])      ? trim($_GET['grade'])      : ''; // NEW
$fltSection    = isset($_GET['section'])    ? trim($_GET['section'])    : '';

$where = [];
if ($fltSubject !== '') {
  $where[] = "ed.Subject = '".mysqli_real_escape_string($connect, $fltSubject)."'";
}
if ($fltAssessment !== '') {
  $like = mysqli_real_escape_string($connect, $fltAssessment);
  $where[] = "ed.ExamName LIKE '%$like%'";
}
// grade filter – match "Grade X" sa Course
if ($fltGrade !== '') {
  $gNum = (int)$fltGrade;
  if ($gNum > 0) {
    $gLabel = mysqli_real_escape_string($connect, "Grade $gNum");
    $where[] = "st.Course LIKE '%$gLabel%'";
  }
}
if ($fltSection !== '') {
  $sec = mysqli_real_escape_string($connect, $fltSection);
  $where[] = "st.Course LIKE '%$sec%'";
}
$whereSQL = $where ? ("WHERE ".implode(" AND ", $where)) : "";

/* ---------------- Subject dropdown ---------------- */
$subjects = [];
$subQ = mysqli_query($connect, "SELECT DISTINCT Subject FROM examdetails WHERE Subject<>'' ORDER BY Subject");
while ($r = mysqli_fetch_assoc($subQ)) $subjects[] = $r['Subject'];
mysqli_free_result($subQ);

/* ---------------- Data (NO ed.ForGrade here) ---------------- */
$sql = "SELECT
          ea.ExamID, ea.Senrl, ea.Sname, ea.FilePath, ea.SubmittedAt,
          COALESCE(ea.Checked,0) AS Checked, COALESCE(ea.CheckedBy,'') AS CheckedBy,
          ed.ExamName, ed.Subject,
          st.FName AS SF, st.LName AS SL, st.Course
        FROM examans ea
        LEFT JOIN examdetails ed ON ed.ExamID = ea.ExamID
        LEFT JOIN studenttable st ON st.ENo   = ea.Senrl
        $whereSQL
        ORDER BY ea.SubmittedAt DESC, ea.ExamID DESC";
$rs = mysqli_query($connect, $sql);
?>
<style>
  :root{
    --green:#16a34a;
    --text:#1f2937;
    --border:#e5e7eb;
    --th:#f8fafc;
  }

  body{
    background:#fafafa;
    font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;
  }

  .wrap{
    max-width:1220px;
    margin:22px auto 56px;
    padding:0 16px;
  }

  .title{
    text-align:center;
    font-weight:800;
    color:var(--green);
    margin-bottom:10px;
  }

  .filters{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    flex-wrap:wrap;
    margin:6px 0 12px;
  }
  .filters label{
    font-weight:700;
    margin-right:4px;
    color:#111827;
    font-size:13px;
  }
  .select,
  .input{
    height:30px;
    border:1px solid var(--border);
    border-radius:6px;
    padding:0 10px;
    font-size:13px;
    background:#fff;
  }
  .btn{
    height:30px;
    border:1px solid var(--border);
    border-radius:6px;
    padding:0 12px;
    background:#fff;
    cursor:pointer;
    font-weight:700;
    font-size:13px;
  }
  .btn:hover{
    background:#f3f4f6;
  }

  .table-container{
    border:1px solid var(--border);
    border-radius:10px;
    background:#fff;
    overflow-x:auto;
  }

  table{
    width:100%;
    min-width:980px;
    border-collapse:collapse;
    background:#fff;
  }
  th,td{
    border-left:1px solid var(--border);
    border-bottom:1px solid var(--border);
    padding:8px 10px;
    font-size:13px;
    color:#111827;
    vertical-align:top;
  }
  th:first-child,
  td:first-child{
    border-left:none;
  }
  th{
    background:var(--th);
    text-align:center;
    font-weight:700;
  }

  td:nth-child(1){ width:36px; text-align:center; }
  td:nth-child(2){ width:18%; font-weight:700; }
  td:nth-child(3){ width:8%; text-align:center; }
  td:nth-child(4){ width:7%; text-align:center; }
  td:nth-child(5){ width:14%; }
  td:nth-child(6){ width:10%; text-align:center; }
  td:nth-child(7){ width:9%; text-align:center; }
  td:nth-child(8){ width:10%; word-break:break-all; text-align:center; }
  td:nth-child(9){ width:10%; text-align:center; }
  td:nth-child(10){ width:8%; text-align:center; }
  td:nth-child(11){ width:6%; text-align:center; }
  td:nth-child(12){ width:9%; text-align:center; }

  .link-green{ color:#16a34a; font-weight:800; text-decoration:none; }
  .link-red{ color:#ef4444; font-weight:800; text-decoration:none; }
  .link-amber{ color:#f59e0b; font-weight:800; text-decoration:none; }
  .link-green:hover,
  .link-red:hover,
  .link-amber:hover{
    text-decoration:underline;
  }

  @media (max-width: 900px){
    .wrap{
      margin:18px auto 44px;
      padding:0 12px;
    }
  }

  @media (max-width: 780px){
    .title{
      font-size:18px;
    }
    .filters{
      flex-direction:column;
      align-items:flex-start;
    }
    .select,
    .input,
    .btn{
      width:100%;
    }
  }

  @media (max-width: 480px){
    .title{
      font-size:16px;
    }
    th,td{
      font-size:12px;
      padding:6px 8px;
    }
  }
</style>

<div class="wrap">
  <div class="title">Assessment <span style="color:#111827">Details</span></div>

  <form class="filters" method="get" action="">
    <div>
      <label>Subject:</label>
      <select name="subject" class="select">
        <option value="">▼</option>
        <?php foreach ($subjects as $s): ?>
          <option value="<?php echo htmlspecialchars($s); ?>" <?php echo ($fltSubject===$s?'selected':''); ?>>
            <?php echo htmlspecialchars($s); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label>Assessment:</label>
      <input class="input" type="text" name="assessment"
             placeholder="Search by Assessment..."
             value="<?php echo htmlspecialchars($fltAssessment); ?>">
    </div>

    <!-- NEW: Grade filter -->
    <div>
      <label>Grade:</label>
      <select name="grade" class="select">
        <option value="">▼</option>
        <?php for ($g=1; $g<=12; $g++): ?>
          <option value="<?php echo $g; ?>" <?php echo ($fltGrade == $g ? 'selected' : ''); ?>>
            Grade <?php echo $g; ?>
          </option>
        <?php endfor; ?>
      </select>
    </div>

    <div>
      <label>Section:</label>
      <input class="input" type="text" name="section"
             placeholder="Search by Section..."
             value="<?php echo htmlspecialchars($fltSection); ?>">
    </div>

    <button class="btn" type="submit">Search</button>
  </form>

  <div class="table-container">
    <table>
      <tr>
        <th>#</th>
        <th>Assessment Name</th>
        <th>Subject</th>
        <th>For Grade</th>
        <th>Examinee Name</th>
        <th>Grade & Section</th>
        <th>Enrolment No.</th>
        <th>File</th>
        <th>Submitted At</th>
        <th>Action</th>
        <th>Delete</th>
        <th>Checked by</th>
      </tr>
      <?php
        $i=1;
        if ($rs && mysqli_num_rows($rs) > 0) {
          while ($row = mysqli_fetch_assoc($rs)) {
            // Derive "For Grade" from Course (e.g., "Grade 9 - Section 5")
            $forGrade = '';
            if (!empty($row['Course']) && preg_match('/grade\s*(\d+)/i', $row['Course'], $m)) {
              $forGrade = $m[1];
            }

            $submitted = $row['SubmittedAt'] ? date('m/d/Y g:i A', strtotime($row['SubmittedAt'])) : '—';
            $name = trim(($row['SF'] ?? '').' '.($row['SL'] ?? ''));

            // 🔹 FILE COLUMN LOGIC (dito lang ang bago)
            $fileHtml = '—';
            if (!empty($row['FilePath'])) {
              if ($row['FilePath'] === 'MC_SUBMISSION') {
                // MC exam – open result page
                $fileHtml = "<a href='view_mc_result.php?examid=".(int)$row['ExamID']."&senrl=".urlencode($row['Senrl'])."' class='link-green'>MC Result</a>";
              } else {
                // normal uploaded file
                $fileHtml = '<a href="' . htmlspecialchars($row['FilePath']) . '" target="_blank">'
                            . htmlspecialchars(basename($row['FilePath'])) . '</a>';
              }
            }

            echo "<tr>";
            echo "<td>".$i."</td>";
            echo "<td>".htmlspecialchars($row['ExamName'])."</td>";
            echo "<td style='text-align:center;'>".htmlspecialchars($row['Subject'])."</td>";
            echo "<td style='text-align:center;'>".htmlspecialchars($forGrade)."</td>";
            echo "<td>".htmlspecialchars($name ?: $row['Sname'])."</td>";
            echo "<td style='text-align:center;'>".htmlspecialchars($row['Course'])."</td>";
            echo "<td style='text-align:center;'>".htmlspecialchars($row['Senrl'])."</td>";
            echo "<td style='text-align:center;'>".$fileHtml."</td>";
            echo "<td>".htmlspecialchars($submitted)."</td>";
            echo "<td><a class='link-green' href='makeresult.php?examid=".(int)$row['ExamID']."&senrl=".urlencode($row['Senrl'])."'>Make Result</a></td>";
            echo "<td><a class='link-red' href='examDetails.php?deleteid=".(int)$row['ExamID']."&senrl=".urlencode($row['Senrl'])."'>DELETE</a></td>";
            echo "<td>";
            if ((int)$row['Checked'] === 1) {
              echo "<span style='color:#16a34a;font-weight:800;'>".htmlspecialchars($row['CheckedBy'])."</span>";
            } else {
              echo "<a class='link-amber' href='examDetails.php?checkid=".(int)$row['ExamID']."&senrl=".urlencode($row['Senrl'])."'>Mark as Checked</a>";
            }
            echo "</td>";
            echo "</tr>";
            $i++;
          }
        } else {
          echo "<tr><td colspan='12' style='text-align:center;color:#6b7280;padding:14px;'>No records found.</td></tr>";
        }
        if ($rs) mysqli_free_result($rs);
        mysqli_close($connect);
      ?>
    </table>
  </div>
</div>

<?php include('allfoot.php'); ?>
