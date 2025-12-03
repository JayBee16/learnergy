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

/* -------- helpers -------- */
function has_col($conn, $table, $col){
  $q = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '".mysqli_real_escape_string($conn,$col)."'");
  $ok = $q && mysqli_num_rows($q) > 0;
  if ($q) mysqli_free_result($q);
  return $ok;
}
$hasForGrade = has_col($connect, 'examdetails', 'ForGrade');

/* -------- load record -------- */
$examId = isset($_GET['editassid']) ? (int)$_GET['editassid'] : 0;
$selectCols = "`ExamID`,`ExamName`,`Subject`,`ExamDesc`,`FilePath`".($hasForGrade ? ",`ForGrade`" : "");
$rec = null;
if ($examId > 0) {
  $rs = mysqli_query($connect, "SELECT $selectCols FROM `examdetails` WHERE `ExamID`=$examId LIMIT 1");
  $rec = $rs ? mysqli_fetch_assoc($rs) : null;
  if ($rs) mysqli_free_result($rs);
}

/* load MC questions if Grade 1–4 */
$mc = [];
if ($rec && $hasForGrade && isset($rec['ForGrade'])) {
  $fg = (int)$rec['ForGrade'];
  if ($fg >= 1 && $fg <= 4) {
    $mcRs = mysqli_query($connect, "SELECT QuestionNo, QuestionText, Choice1, Choice2, Choice3, Choice4, CorrectAnswer
                                   FROM exam_mc_questions
                                   WHERE ExamID=$examId
                                   ORDER BY QuestionNo ASC");
    if ($mcRs) {
      while ($r = mysqli_fetch_assoc($mcRs)) {
        $no = (int)$r['QuestionNo'];
        $mc[$no] = $r;
      }
      mysqli_free_result($mcRs);
    }
  }
}

/* -------- handle update -------- */
$msg = "";
if ($_SERVER['REQUEST_METHOD']==='POST' && $rec){
  $name   = mysqli_real_escape_string($connect, $_POST['ExamName']);
  $desc   = mysqli_real_escape_string($connect, $_POST['ExamDesc']);
  $subject= mysqli_real_escape_string($connect, $_POST['Subject']);

  $forGrade = 0;
  if ($hasForGrade) {
    $forGrade = isset($_POST['for_grade']) ? (int)$_POST['for_grade'] : 0;
    if ($forGrade < 1 || $forGrade > 12) { // pinalawig to 1–12 para align sa Add
      $msg = "Please select a valid Grade (1–12).";
    }
  }

  // keep current file unless a new one is uploaded
  $file_path = $_POST['current_file'] ?? '';

  if ($msg === "") {
    if (!empty($_FILES['FilePath']['name'])) {
      $target_dir  = "uploads/";
      if (!file_exists($target_dir)) { @mkdir($target_dir, 0777, true); }
      $safeBase = preg_replace('/[^A-Za-z0-9_.-]/','_', basename($_FILES['FilePath']['name']));
      $target_file = $target_dir . time() . "_" . $safeBase;
      $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
      $allowed = ['pdf','jpg','jpeg','png'];
      if (in_array($ext, $allowed) && move_uploaded_file($_FILES['FilePath']['tmp_name'], $target_file)) {
        $file_path = $target_file;
      } else {
        $msg = "File upload failed or unsupported file type.";
      }
    }
  }

  if ($msg === "") {
    $sets = [
      "ExamName='$name'",
      "ExamDesc='$desc'",
      "FilePath='".mysqli_real_escape_string($connect,$file_path)."'",
      "Subject='$subject'"
    ];
    if ($hasForGrade) { $sets[] = "ForGrade='$forGrade'"; }

    $sql = "UPDATE `examdetails` SET ".implode(',', $sets)." WHERE `ExamID`=$examId";

    /* --------- DUPLICATE TITLE + MC HANDLING --------- */
    try {
      if (mysqli_query($connect, $sql)) {

        // handle MC questions based on grade
        if ($hasForGrade && $forGrade >= 1 && $forGrade <= 4) {
          // clear old MC records
          mysqli_query($connect, "DELETE FROM exam_mc_questions WHERE ExamID=$examId");

          // insert new ones from POST
          for ($i = 1; $i <= 5; $i++) {
            $qKey   = "q$i";
            $c1Key  = "q{$i}_choice1";
            $c2Key  = "q{$i}_choice2";
            $c3Key  = "q{$i}_choice3";
            $c4Key  = "q{$i}_choice4";
            $aKey   = "q{$i}_answer";

            $qRaw  = trim($_POST[$qKey]  ?? '');
            if ($qRaw === '') {
              continue; // skip empty question row
            }

            $qText = mysqli_real_escape_string($connect, $qRaw);
            $c1    = mysqli_real_escape_string($connect, trim($_POST[$c1Key] ?? ''));
            $c2    = mysqli_real_escape_string($connect, trim($_POST[$c2Key] ?? ''));
            $c3    = mysqli_real_escape_string($connect, trim($_POST[$c3Key] ?? ''));
            $c4    = mysqli_real_escape_string($connect, trim($_POST[$c4Key] ?? ''));
            $ans   = (int)($_POST[$aKey] ?? 0);
            if ($ans < 1 || $ans > 4) { $ans = 0; }

            $sqlMC = "INSERT INTO exam_mc_questions
                      (ExamID, QuestionNo, QuestionText, Choice1, Choice2, Choice3, Choice4, CorrectAnswer)
                      VALUES
                      ($examId, $i, '$qText', '$c1', '$c2', '$c3', '$c4', $ans)";
            mysqli_query($connect, $sqlMC);
          }
        } else {
          // if grade is now >4, remove any existing MCs for cleanliness
          mysqli_query($connect, "DELETE FROM exam_mc_questions WHERE ExamID=$examId");
        }

        $msg = "Assessment updated.";

        // refresh record
        $rs2 = mysqli_query($connect, "SELECT $selectCols FROM `examdetails` WHERE `ExamID`=$examId LIMIT 1");
        $rec = $rs2 ? mysqli_fetch_assoc($rs2) : $rec;
        if ($rs2) mysqli_free_result($rs2);

        // reload MC based on possibly updated grade
        $mc = [];
        if ($rec && $hasForGrade && isset($rec['ForGrade'])) {
          $fg2 = (int)$rec['ForGrade'];
          if ($fg2 >= 1 && $fg2 <= 4) {
            $mcRs2 = mysqli_query($connect, "SELECT QuestionNo, QuestionText, Choice1, Choice2, Choice3, Choice4, CorrectAnswer
                                            FROM exam_mc_questions
                                            WHERE ExamID=$examId
                                            ORDER BY QuestionNo ASC");
            if ($mcRs2) {
              while ($rr = mysqli_fetch_assoc($mcRs2)) {
                $no2 = (int)$rr['QuestionNo'];
                $mc[$no2] = $rr;
              }
              mysqli_free_result($mcRs2);
            }
          }
        }

      }
    } catch (mysqli_sql_exception $e) {
      if ($e->getCode() == 1062) {
        // duplicate ExamName -> friendly prompt
        $msg = "Update failed: an assessment with this title already exists. Please use a different title.";
      } else {
        $msg = "Update failed: " . $e->getMessage();
      }
    }
    /* ---------------------------------------------------------- */
  }
}
?>
<style>
  :root{ --green:#16a34a; --border:#e5e7eb; --muted:#6b7280; }

  html, body {
    height:auto;
    min-height:100%;
    overflow-y:auto;
  }

  .wrap{ max-width:920px; margin:20px auto 56px; padding:0 14px 140px; }
  .title{ text-align:center; font-weight:800; margin-bottom:14px; }
  .title span{ color:var(--green); }
  .form-card{ background:#fff; border:1px solid var(--border); border-radius:12px; padding:18px; }
  .grid{ display:grid; grid-template-columns:1fr 1fr; gap:14px 22px; }
  .field label{ font-weight:700; font-size:13px; color:#111827; display:block; margin-bottom:6px; }
  .input, .select, .textarea{
    width:100%; border:1px solid var(--border); border-radius:10px; padding:10px 14px; font-size:14px; background:#fff;
  }
  .textarea{ min-height:120px; resize:vertical; }
  .muted{ color:var(--muted); font-size:12px; }
  .chip{ display:inline-block; padding:6px 10px; border:1px solid var(--border); border-radius:999px; font-size:12px; margin-top:6px; }
  .btn{
    display:inline-block; margin-top:14px; background:var(--green); color:#fff; border:none; border-radius:10px;
    padding:10px 20px; font-weight:800; cursor:pointer;
  }
  .btn:hover{ filter:brightness(0.95); }
  .alert{ margin:10px 0 16px; padding:10px 14px; border-radius:8px; }
  .alert-success{ background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; }
  .alert-danger{ background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
  @media (max-width:720px){ .grid{ grid-template-columns:1fr; } }
</style>

<div class="wrap">
  <div class="title">Edit <span>Assessment</span></div>

  <?php if ($msg): ?>
    <div class="alert <?php echo (strpos($msg,'failed')!==false || strpos($msg,'unsupported')!==false)?'alert-danger':'alert-success'; ?>">
      <?php echo htmlspecialchars($msg); ?>
    </div>
  <?php endif; ?>

  <?php if ($rec): ?>
  <form class="form-card" method="post" enctype="multipart/form-data">
    <div class="grid">
      <?php if ($hasForGrade): ?>
      <div class="field">
        <label>For Grade:</label>
        <select name="for_grade" id="for_grade" class="select" required>
          <?php
            $cg = isset($rec['ForGrade']) ? (int)$rec['ForGrade'] : 0;
            for($g=1;$g<=12;$g++){
              $sel = ($cg===$g)?'selected':''; 
              echo "<option value=\"$g\" $sel>Grade $g</option>";
            }
          ?>
        </select>
      </div>
      <?php else: ?>
      <div class="field">
        <label>For Grade:</label>
        <input type="text" class="input" value="—" readonly>
        <div class="muted">Tip: add a <code>ForGrade INT</code> column to <code>examdetails</code> to enable this.</div>
      </div>
      <?php endif; ?>

      <div class="field">
        <label>Title</label>
        <input name="ExamName" class="input" value="<?php echo htmlspecialchars($rec['ExamName']); ?>" required>
      </div>

      <div class="field" style="grid-column:1 / -1">
        <label>Description</label>
        <textarea name="ExamDesc" class="textarea" placeholder="Write a brief description..."><?php echo htmlspecialchars($rec['ExamDesc']); ?></textarea>
      </div>

      <div class="field">
        <label>Subject</label>
        <?php $sub = strtolower($rec['Subject']); ?>
        <select name="Subject" class="select" required>
          <?php
            $opts = [
              'languages' => 'English / Languages',
              'literature and arts' => 'Literature and Arts',
              'mathematics' => 'Mathematics',
              'science' => 'Science',
              'social studies' => 'Social Studies',
              'physical education' => 'Physical Education'
            ];
            foreach($opts as $val=>$label){
              $sel = ($sub === $val) ? 'selected' : '';
              echo "<option value=\"$val\" $sel>$label</option>";
            }
          ?>
        </select>
      </div>

      <div class="field" id="upload_wrapper">
        <label>Upload File(s)</label>
        <input type="file" name="FilePath" class="input" accept=".pdf,.jpg,.jpeg,.png">
        <?php if (!empty($rec['FilePath'])): ?>
          <div class="chip"><?php echo htmlspecialchars(basename($rec['FilePath'])); ?></div>
        <?php else: ?>
          <div class="muted">You can upload PDFs, images (jpg, png), etc.</div>
        <?php endif; ?>
        <input type="hidden" name="current_file" value="<?php echo htmlspecialchars($rec['FilePath']); ?>">
      </div>

      <!-- MC wrapper for Grade 1–4 (aligned with Add Assessment) -->
      <div class="field" id="mc_wrapper" style="display:none; grid-column:1 / -1; margin-top: 8px;">

        <?php
          for ($i = 1; $i <= 5; $i++):
            $qText = $mc[$i]['QuestionText'] ?? '';
            $c1    = $mc[$i]['Choice1'] ?? '';
            $c2    = $mc[$i]['Choice2'] ?? '';
            $c3    = $mc[$i]['Choice3'] ?? '';
            $c4    = $mc[$i]['Choice4'] ?? '';
            $ans   = isset($mc[$i]['CorrectAnswer']) ? (int)$mc[$i]['CorrectAnswer'] : 0;
        ?>
          <h4 style="margin-bottom:5px;">Question <?php echo $i; ?></h4>
          <input type="text" class="input" name="q<?php echo $i; ?>" placeholder="Enter question <?php echo $i; ?>..." value="<?php echo htmlspecialchars($qText); ?>">

          <label style="margin-top:10px;">Choices:</label>
          <input type="text" class="input" name="q<?php echo $i; ?>_choice1" placeholder="Choice 1" value="<?php echo htmlspecialchars($c1); ?>">
          <input type="text" class="input" name="q<?php echo $i; ?>_choice2" placeholder="Choice 2" value="<?php echo htmlspecialchars($c2); ?>">
          <input type="text" class="input" name="q<?php echo $i; ?>_choice3" placeholder="Choice 3" value="<?php echo htmlspecialchars($c3); ?>">
          <input type="text" class="input" name="q<?php echo $i; ?>_choice4" placeholder="Choice 4" value="<?php echo htmlspecialchars($c4); ?>">

          <label style="margin-top:10px;">Correct Answer:</label>
          <select name="q<?php echo $i; ?>_answer" class="select">
             <option value="">Select correct answer</option>
             <option value="1" <?php echo ($ans===1?'selected':''); ?>>Choice 1</option>
             <option value="2" <?php echo ($ans===2?'selected':''); ?>>Choice 2</option>
             <option value="3" <?php echo ($ans===3?'selected':''); ?>>Choice 3</option>
             <option value="4" <?php echo ($ans===4?'selected':''); ?>>Choice 4</option>
          </select>

          <?php if ($i < 5): ?>
            <hr style="margin:15px 0;">
          <?php endif; ?>

        <?php endfor; ?>

      </div>

    </div>

    <button class="btn" type="submit">Update →</button>
  </form>
  <?php else: ?>
    <div class="alert alert-danger">Assessment not found.</div>
  <?php endif; ?>
</div>

<script>
  const gradeSelect = document.getElementById('for_grade');
  const uploadWrapper = document.getElementById('upload_wrapper');
  const mcWrapper = document.getElementById('mc_wrapper');

  function updateFormMode() {
    if (!gradeSelect) return;
    const grade = parseInt(gradeSelect.value);

    if (!isNaN(grade) && grade >= 1 && grade <= 4) {
      // Grade 1–4: Multiple choice mode (hide upload, show MC)
      if (uploadWrapper) uploadWrapper.style.display = "none";
      if (mcWrapper) mcWrapper.style.display = "block";
    } else {
      // Grade 5–12: normal mode
      if (uploadWrapper) uploadWrapper.style.display = "block";
      if (mcWrapper) mcWrapper.style.display = "none";
    }
  }

  if (gradeSelect) {
    gradeSelect.addEventListener('change', updateFormMode);
    // run at load
    updateFormMode();
  }
</script>

<?php include('allfoot.php'); ?>
