<?php
session_start();

$role = $_SESSION['role'] ?? '';
$fidx = $_SESSION['fidx'] ?? '';

if ($role !== 'faculty' || empty($fidx)) {
    // Kung student ang nag-attempt pumasok sa faculty page
    if ($role === 'student') {
        header('Location: welcomestudent.php');
        exit();
    }

    // Kung hindi logged in or unknown role
    header('Location: facultylogin.php');
    exit();
}

include('fhead.php');
include('database.php');

$examId = isset($_GET['examid']) ? (int)$_GET['examid'] : 0;
$senrl  = isset($_GET['senrl']) ? trim($_GET['senrl']) : '';

$examId = max(0, $examId);
$senrl  = mysqli_real_escape_string($connect, $senrl);

if ($examId <= 0 || $senrl === '') {
    echo "<div class='container'><div class='alert alert-danger'>Invalid parameters.</div></div>";
    include('allfoot.php');
    exit();
}

/* ---- Load exam ---- */
$hasForGrade = false;
if ($chk = mysqli_query($connect, "SHOW COLUMNS FROM `examdetails` LIKE 'ForGrade'")) {
    $hasForGrade = mysqli_num_rows($chk) > 0;
    mysqli_free_result($chk);
}

$cols = "ExamID, ExamName, Subject, ExamDesc".($hasForGrade ? ", ForGrade" : "");
$examRes = mysqli_query($connect, "SELECT $cols FROM examdetails WHERE ExamID = $examId LIMIT 1");
if (!$examRes || mysqli_num_rows($examRes) === 0) {
    echo "<div class='container'><div class='alert alert-danger'>Exam not found.</div></div>";
    include('allfoot.php');
    exit();
}
$exam = mysqli_fetch_assoc($examRes);
mysqli_free_result($examRes);

/* ---- Load student ---- */
$stuRes = mysqli_query($connect, "SELECT ENo, FName, LName, Course FROM studenttable WHERE ENo = '$senrl' LIMIT 1");
if (!$stuRes || mysqli_num_rows($stuRes) === 0) {
    echo "<div class='container'><div class='alert alert-danger'>Student not found.</div></div>";
    include('allfoot.php');
    exit();
}
$stu = mysqli_fetch_assoc($stuRes);
mysqli_free_result($stuRes);

/* ---- Load MC questions ---- */
$questions = [];
$qRes = mysqli_query(
    $connect,
    "SELECT QuestionNo, QuestionText, Choice1, Choice2, Choice3, Choice4, CorrectAnswer
     FROM exam_mc_questions
     WHERE ExamID = $examId
     ORDER BY QuestionNo ASC"
);
if ($qRes) {
    while ($row = mysqli_fetch_assoc($qRes)) {
        $questions[(int)$row['QuestionNo']] = $row;
    }
    mysqli_free_result($qRes);
}

/* ---- Load answers ---- */
$answers = [];
$aRes = mysqli_query(
    $connect,
    "SELECT QuestionNo, SelectedAnswer
     FROM exam_mc_answers
     WHERE ExamID = $examId AND Senrl = '$senrl'"
);
if ($aRes) {
    while ($row = mysqli_fetch_assoc($aRes)) {
        $answers[(int)$row['QuestionNo']] = (int)$row['SelectedAnswer'];
    }
    mysqli_free_result($aRes);
}

/* ---- Compute score ---- */
$total = count($questions);
$score = 0;
foreach ($questions as $no => $q) {
    $correct = (int)$q['CorrectAnswer'];
    $sel     = $answers[$no] ?? 0;
    if ($correct > 0 && $sel === $correct) {
        $score++;
    }
}

?>
<style>
  :root{
    --green:#16a34a;
    --border:#e5e7eb;
    --muted:#6b7280;
  }
  .wrap{max-width:960px;margin:20px auto 60px;padding:0 16px;}
  .card{
    background:#fff;border:1px solid var(--border);border-radius:14px;
    padding:20px 22px;box-shadow:0 4px 14px rgba(0,0,0,.04);
  }
  .title{text-align:center;font-weight:800;font-size:22px;margin-bottom:10px;}
  .title span{color:var(--green);}
  .meta-row{display:flex;flex-wrap:wrap;gap:14px;font-size:13px;color:#374151;margin-bottom:10px;}
  .meta-row b{color:#111827;}
  .badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:11px;background:#ecfdf5;color:#166534;border:1px solid #bbf7d0;}
  .score-box{
    margin:10px 0 16px;
    padding:10px 14px;
    border-radius:10px;
    background:#ecfdf5;
    border:1px solid #bbf7d0;
    color:#14532d;
    font-weight:600;
  }
  .q-block{
    margin-top:14px;
    padding:10px 12px;
    border-radius:10px;
    border:1px solid var(--border);
    background:#f9fafb;
  }
  .q-title{font-weight:600;margin-bottom:4px;}
  .q-text{margin-bottom:6px;font-size:14px;color:#111827;}
  .choice{font-size:13px;margin-bottom:3px;}
  .choice.correct{color:#166534;font-weight:600;}
  .choice.wrong-selected{color:#b91c1c;font-weight:600;}
  .choice .tag{
    font-size:11px;
    margin-left:4px;
    padding:1px 6px;
    border-radius:999px;
  }
  .tag-correct{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;}
  .tag-selected{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
  .back-link{margin-top:16px;}
</style>

<div class="wrap">
  <div class="card">
    <div class="title">MCQ <span>Result</span></div>

    <div class="meta-row">
      <div>Exam: <b><?= htmlspecialchars($exam['ExamName']); ?></b></div>
      <div>Subject: <span class="badge"><?= htmlspecialchars($exam['Subject']); ?></span></div>
      <?php if ($hasForGrade && isset($exam['ForGrade'])): ?>
        <div>For Grade: <b><?= (int)$exam['ForGrade']; ?></b></div>
      <?php endif; ?>
    </div>

    <div class="meta-row">
      <div>Student No: <b><?= htmlspecialchars($stu['ENo']); ?></b></div>
      <div>Student Name: <b><?= htmlspecialchars($stu['FName'].' '.$stu['LName']); ?></b></div>
      <div>Grade &amp; Section: <b><?= htmlspecialchars($stu['Course']); ?></b></div>
    </div>

    <?php if ($total > 0): ?>
      <div class="score-box">
        Score: <?= $score; ?> / <?= $total; ?>
      </div>

      <?php foreach ($questions as $no => $q): 
          $sel = $answers[$no] ?? 0;
          $correct = (int)$q['CorrectAnswer'];
      ?>
        <div class="q-block">
          <div class="q-title">Question <?= (int)$no; ?></div>
          <div class="q-text"><?= nl2br(htmlspecialchars($q['QuestionText'])); ?></div>

          <?php for ($i=1; $i<=4; $i++):
              $text = $q['Choice'.$i];
              if ($text === '' || $text === null) continue;

              $classes = ['choice'];
              $tags = [];

              if ($i === $correct) {
                  $classes[] = 'correct';
                  $tags[] = '<span class="tag tag-correct">Correct</span>';
              }
              if ($i === $sel && $sel !== $correct) {
                  $classes[] = 'wrong-selected';
                  $tags[] = '<span class="tag tag-selected">Chosen</span>';
              } elseif ($i === $sel && $sel === $correct) {
                  // already marked correct, add "Chosen" tag lang
                  $tags[] = '<span class="tag tag-selected">Chosen</span>';
              }
          ?>
            <div class="<?= implode(' ', $classes); ?>">
              <?= htmlspecialchars($text); ?>
              <?= implode(' ', $tags); ?>
            </div>
          <?php endfor; ?>
        </div>
      <?php endforeach; ?>

    <?php else: ?>
      <div class="alert alert-warning" style="margin-top:10px;">
        No MC questions found for this exam.
      </div>
    <?php endif; ?>

    <div class="back-link">
      <a href="viewassessmentdetails.php" class="btn btn-default" style="border-radius:0;">← Back to Assessments</a>
    </div>
  </div>
</div>

<?php
mysqli_close($connect);
include('allfoot.php');
?>
