<?php
// Error reporting (dev only)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
session_regenerate_id(true);
date_default_timezone_set('Asia/Manila');

if (empty($_SESSION["sidx"])) { header('Location: studentlogin'); exit; }

include('studenthead.php');
include('database.php');

/* ---------------- Student record (by email in session) ---------------- */
$sid = mysqli_real_escape_string($connect, $_SESSION['sidx']);
$studentResult = mysqli_query($connect, "SELECT * FROM studenttable WHERE Eid = '$sid' LIMIT 1");
if (!$studentResult || mysqli_num_rows($studentResult) === 0) {
    die("<div class='alert alert-danger'>❌ Student not found. Please login again.</div>");
}
$studentData = mysqli_fetch_assoc($studentResult);

/* Refresh session */
$_SESSION['eno']   = $studentData['ENo'];
$_SESSION['fname'] = $studentData['FName'];
$_SESSION['lname'] = $studentData['LName'];

$eno       = mysqli_real_escape_string($connect, $_SESSION["eno"]);
$userfname = htmlspecialchars($_SESSION["fname"]);
$userlname = htmlspecialchars($_SESSION["lname"]);

/* Student grade from Course (e.g., 'Grade 10 - 7') */
$studentGrade = null;
if (!empty($studentData['Course']) && preg_match('/Grade\s+(\d{1,2})/i', $studentData['Course'], $m)) {
    $studentGrade = (int)$m[1];
}

/* CSRF token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* Exam id */
if (empty($_GET['exid'])) { echo "<div class='alert alert-danger'>No exam selected. Please go back.</div>"; exit; }
$exid = mysqli_real_escape_string($connect, $_GET['exid']);

/* Detect if 'ForGrade' exists */
$hasForGrade = false;
if ($chk = mysqli_query($connect, "SHOW COLUMNS FROM `examdetails` LIKE 'ForGrade'")) {
    $hasForGrade = mysqli_num_rows($chk) > 0;
    mysqli_free_result($chk);
}

/* Get exam */
$cols = "ExamID, ExamName, Subject, ExamDesc, FilePath" . ($hasForGrade ? ", ForGrade" : "");
$examResult = mysqli_query($connect, "SELECT $cols FROM examdetails WHERE ExamID='$exid'");
if (!$examResult || mysqli_num_rows($examResult) === 0) { die("<div class='alert alert-danger'>❌ Exam not found.</div>"); }
$examData  = mysqli_fetch_assoc($examResult);
$examGrade = ($hasForGrade && isset($examData['ForGrade'])) ? (int)$examData['ForGrade'] : null;

/* Gate by grade only if ForGrade column exists */
if ($hasForGrade) {
    if ($studentGrade === null || $examGrade === null || $studentGrade !== $examGrade) {
        echo "<div class='container'><div class='row'><div class='col-md-12'>
                <div class='alert alert-warning'>
                    ⚠️ This assessment is for <strong>Grade ".htmlspecialchars((string)$examGrade)."</strong> only.
                    Your grade is <strong>Grade ".htmlspecialchars((string)$studentGrade)."</strong>.
                </div>
                <a href='takeassessment.php' class='btn btn-default' style='border-radius:0'>Back</a>
              </div></div></div>";
        exit;
    }
}

/* Load MC questions if Grade 1–4 */
$mcQuestions = [];
if ($hasForGrade && $examGrade !== null && $examGrade >= 1 && $examGrade <= 4) {
    $mcRes = mysqli_query($connect,
        "SELECT QuestionNo, QuestionText, Choice1, Choice2, Choice3, Choice4, CorrectAnswer
         FROM exam_mc_questions
         WHERE ExamID = '$exid'
         ORDER BY QuestionNo ASC"
    );
    if ($mcRes) {
        while ($row = mysqli_fetch_assoc($mcRes)) {
            $qNo = (int)$row['QuestionNo'];
            $mcQuestions[$qNo] = $row;
        }
        mysqli_free_result($mcRes);
    }
}

/* Is this exam MC-type for this student? */
$isMcExam = ($hasForGrade && $examGrade !== null && $examGrade >= 1 && $examGrade <= 4 && count($mcQuestions) > 0);

/* Already submitted? (file or MC, both recorded in examans) */
$alreadyTaken = false;
$takenResult  = mysqli_query($connect, "SELECT 1 FROM examans WHERE ExamID = '$exid' AND Senrl = '$eno' LIMIT 1");
if ($takenResult) $alreadyTaken = mysqli_num_rows($takenResult) > 0;
?>

<style>
/* ====== Aesthetics to match your screenshot ====== */
.assess-wrap{max-width:900px;margin:0 auto 40px auto}
.assess-card{
  background:#fff;border:1px solid #e6e6e6;border-radius:14px;
  box-shadow:0 4px 14px rgba(0,0,0,.04); padding:22px 28px;
}
.assess-title{font-weight:600;text-align:center;margin-bottom:6px;color:#2a2a2a}
.assess-title .hl{color:#27ae60}
.meta-row{display:flex;gap:28px;justify-content:flex-start;margin:2px 0 10px 0}
.meta{font-size:12px;color:#5c5c5c}
.meta b{color:#111}
.big-green{color:#23a25b;font-weight:700}
.kv-table{
  width:100%;border-collapse:separate;border-spacing:0;border:1px solid #ddd;border-radius:10px;overflow:hidden;margin-top:10px
}
.kv-table td{padding:10px 14px;border-bottom:1px solid #eee}
.kv-table tr:last-child td{border-bottom:0}
.kv-table td:first-child{width:32%;font-weight:600;color:#444;background:#fafafa}
.desc{
  background:#f9fdfb;border:1px dashed #aee3c3;border-radius:10px;
  padding:14px 16px; font-size:14px; color:#333; line-height:1.55
}
.view-file{font-weight:600;color:#1d9156;text-decoration:none}
.view-file:hover{text-decoration:underline}
.fileline{display:flex;align-items:center;gap:10px;margin-top:6px}
.file-pill{
  display:inline-flex;align-items:center;gap:8px;border:1px solid #aee3c3;background:#ecfbf3;
  color:#208a51;padding:8px 14px;border-radius:999px;font-weight:600;cursor:pointer;user-select:none
}
.file-pill .plus{font-weight:900;display:inline-block;transform:translateY(-1px)}
.file-name{font-size:13px;color:#3b3b3b}
.help{font-size:11px;color:#9b9b9b;margin-top:4px}
.btn-submit{
  display:inline-block;background:#28b463;color:#fff;border:none;border-radius:8px;
  padding:10px 22px;font-weight:600;letter-spacing:.2px
}
.btn-submit:hover{filter:brightness(.95)}
.center{text-align:center}
.hr{height:1px;background:#eee;margin:16px 0}
.badge-green{color:#1e9158;font-weight:700}
.mc-question{margin-top:16px}
.mc-question h4{margin:0 0 4px 0;font-weight:600}
.mc-choices{margin-top:6px}
.mc-choice{display:block;margin-bottom:4px;font-size:14px}
.mc-choice input{margin-right:6px}
.mc-note{font-size:12px;color:#777;margin-top:8px}
</style>

<div class="container assess-wrap">
  <div class="assess-card">
    <h3 class="assess-title">Assessment <span class="hl">Details</span></h3>

    <div class="meta-row">
      <div class="meta">Student No: <b><?= htmlspecialchars($studentData['ENo']) ?></b></div>
      <div class="meta">Student Name: <b><?= htmlspecialchars($studentData['FName'].' '.$studentData['LName']) ?></b></div>
      <div class="meta">Grade & Section: <b><?= htmlspecialchars($studentData['Course']) ?></b></div>
      <div class="meta">Applied for Exam ID: <b><?= htmlspecialchars($exid) ?></b></div>
    </div>

    <div class="hr"></div>

    <table class="kv-table">
      <tr>
        <td>Assessment Name</td>
        <td class="center"><span class="big-green"><?= htmlspecialchars($examData['ExamName']) ?></span></td>
      </tr>
      <tr>
        <td>Subject</td>
        <td class="center">
          <span class="badge-green"><?= htmlspecialchars($examData['Subject']) ?></span>
          &nbsp;•&nbsp;
          <?php if (!empty($examData['FilePath'])): ?>
            <a class="view-file" href="<?= htmlspecialchars($examData['FilePath']) ?>" target="_blank">View: File</a>
          <?php else: ?>
            <span class="meta">No file</span>
          <?php endif; ?>
        </td>
      </tr>
      <tr>
        <td>Description</td>
        <td><div class="desc"><?= nl2br(htmlspecialchars($examData['ExamDesc'])) ?></div></td>
      </tr>
    </table>

    <form action="" method="POST" enctype="multipart/form-data" style="margin-top:14px">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <?php if (!$alreadyTaken): ?>

        <?php if ($isMcExam): ?>
          <!-- MC MODE for Grade 1–4 -->
          <div class="mc-note">Please answer all questions by choosing the correct option.</div>

          <?php foreach ($mcQuestions as $qNo => $q): ?>
            <div class="mc-question">
              <h4>Question <?= (int)$qNo; ?></h4>
              <div><?= nl2br(htmlspecialchars($q['QuestionText'])); ?></div>
              <div class="mc-choices">
                <?php for ($i = 1; $i <= 4; $i++):
                  $choiceText = $q['Choice'.$i];
                  if ($choiceText === '' || $choiceText === null) continue;
                ?>
                  <label class="mc-choice">
                    <input type="radio"
                           name="ans[<?= (int)$qNo; ?>]"
                           value="<?= $i; ?>">
                    <?= htmlspecialchars($choiceText); ?>
                  </label>
                <?php endfor; ?>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="center" style="margin-top:16px">
            <button type="submit" name="done" class="btn-submit">Submit Answers →</button>
          </div>

        <?php else: ?>
          <!-- FILE-UPLOAD MODE (Grade 5–12 or no MC set) -->
          <div style="margin-top:14px">
            <div class="meta" style="margin-bottom:6px"><b>Upload File(s)</b></div>
            <label class="file-pill" for="assessmentFile"><span class="plus">+</span> Choose Files</label>
            <input id="assessmentFile" name="assessmentFile" type="file"
                   accept=".pdf,.doc,.docx,.txt,.zip,.rar,.jpg,.jpeg,.png"
                   style="position:absolute;left:-9999px" required>
            <span id="chosenName" class="file-name">No file chosen</span>
            <div class="help">You can upload PDFs, images, docs, etc.</div>
          </div>

          <div class="center" style="margin-top:16px">
            <button type="submit" name="done" class="btn-submit">Submit →</button>
          </div>
        <?php endif; ?>

      <?php else: ?>
        <div class="alert alert-info" style="margin-top:10px">✅ You have already submitted this assessment.</div>
      <?php endif; ?>
    </form>
  </div>
</div>

<?php if (!$isMcExam): ?>
<script>
document.getElementById('assessmentFile')?.addEventListener('change', function(){
  const el = document.getElementById('chosenName');
  if(!this.files || this.files.length === 0){ el.textContent = 'No file chosen'; return; }
  el.textContent = this.files[0].name;
});
</script>
<?php endif; ?>

<?php
/* --------- Submission handler --------- */
if (isset($_POST['done']) && !$alreadyTaken) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("<div class='container assess-wrap'><div class='alert alert-danger'>Invalid CSRF token.</div></div>");
    }

    $name = mysqli_real_escape_string($connect, $userfname . " " . $userlname);
    $submittedAt = date('Y-m-d H:i:s');

    if ($isMcExam) {
        /* MC MODE: validate answers */
        $answers = $_POST['ans'] ?? [];
        $errors  = [];

        foreach ($mcQuestions as $qNo => $q) {
            if (!isset($answers[$qNo]) || !in_array($answers[$qNo], ['1','2','3','4'], true)) {
                $errors[] = "Please answer Question $qNo.";
            }
        }

        if (!empty($errors)) {
            echo "<div class='container assess-wrap'><div class='alert alert-danger'>";
            foreach ($errors as $e) {
                echo htmlspecialchars($e) . "<br>";
            }
            echo "</div></div>";
        } else {
            // Insert main record into examans (FilePath can be 'MC_SUBMISSION')
            $fp = 'MC_SUBMISSION';
            $insertSQL = "INSERT INTO examans (ExamID, Senrl, Sname, FilePath, SubmittedAt)
                          VALUES (?, ?, ?, ?, ?)";
            $insertStmt = mysqli_prepare($connect, $insertSQL);
            mysqli_stmt_bind_param($insertStmt, "issss", $exid, $eno, $name, $fp, $submittedAt);

            if (mysqli_stmt_execute($insertStmt)) {
                // Insert per-question answers
                $ansSQL = "INSERT INTO exam_mc_answers (ExamID, Senrl, QuestionNo, SelectedAnswer, SubmittedAt)
                           VALUES (?, ?, ?, ?, ?)";
                $ansStmt = mysqli_prepare($connect, $ansSQL);

                foreach ($mcQuestions as $qNo => $q) {
                    $sel = (int)$answers[$qNo];
                    mysqli_stmt_bind_param($ansStmt, "isiss", $exid, $eno, $qNo, $sel, $submittedAt);
                    mysqli_stmt_execute($ansStmt);
                }
                mysqli_stmt_close($ansStmt);

                echo "<div class='container assess-wrap'><div class='alert alert-success'>
                        ✅ Answers submitted successfully at <strong>$submittedAt</strong>.
                      </div></div>";
            } else {
                echo "<div class='container assess-wrap'><div class='alert alert-danger'>
                        ❌ Submission failed. Error: ".htmlspecialchars(mysqli_stmt_error($insertStmt))."
                      </div></div>";
            }
            mysqli_stmt_close($insertStmt);
        }

    } else {
        /* FILE MODE (original behavior) */
        if (empty($_FILES['assessmentFile']['name'])) {
            echo "<div class='container assess-wrap'><div class='alert alert-danger'>❌ File upload is required.</div></div>";
        } else {
            $allowedTypes = [
                'application/pdf','application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'text/plain','application/zip','application/x-rar-compressed',
                'image/jpeg','image/png'
            ];

            if (!in_array($_FILES['assessmentFile']['type'], $allowedTypes)) {
                echo "<div class='container assess-wrap'><div class='alert alert-danger'>❌ Invalid file type uploaded.</div></div>";
            } else {
                $uploadDir = "uploads/";
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $safeName  = time() . "_" . preg_replace("/[^a-zA-Z0-9.\-_]/", "_", basename($_FILES['assessmentFile']['name']));
                $fullPath  = $uploadDir . $safeName;

                if (move_uploaded_file($_FILES["assessmentFile"]["tmp_name"], $fullPath)) {

                    $insertSQL = "INSERT INTO examans (ExamID, Senrl, Sname, FilePath, SubmittedAt)
                                  VALUES (?, ?, ?, ?, ?)";
                    $insertStmt = mysqli_prepare($connect, $insertSQL);
                    mysqli_stmt_bind_param($insertStmt, "issss", $exid, $eno, $name, $fullPath, $submittedAt);

                    if (mysqli_stmt_execute($insertStmt)) {
                        echo "<div class='container assess-wrap'><div class='alert alert-success'>
                                ✅ Submitted successfully at <strong>$submittedAt</strong>.
                              </div></div>";
                    } else {
                        echo "<div class='container assess-wrap'><div class='alert alert-danger'>
                                ❌ Submission failed. Error: ".htmlspecialchars(mysqli_stmt_error($insertStmt))."
                              </div></div>";
                    }
                    mysqli_stmt_close($insertStmt);
                } else {
                    echo "<div class='container assess-wrap'><div class='alert alert-warning'>⚠️ File upload failed.</div></div>";
                }
            }
        }
    }
}

mysqli_close($connect);
include('allfoot.php');
?>
