<?php
session_start();

$role = $_SESSION['role'] ?? '';
$fidx = $_SESSION['fidx'] ?? '';

if ($role !== 'faculty' || empty($fidx)) {

    // Kung student ang nag-attempt pumasok sa faculty page
    if ($role === 'student') {
        header('Location: welcomestudent.php'); // palitan mo kung iba student dashboard
        exit();
    }

    // Kung hindi logged in or unknown role
    header('Location: facultylogin.php'); // or 'facultylogin'
    exit();
}

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];

include('fhead.php');
include('database.php');

$flash = '';
$flash_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
  // Gather + sanitize
  $title     = mysqli_real_escape_string($connect, trim($_POST['AssessmentName'] ?? ''));
  $subject   = mysqli_real_escape_string($connect, trim($_POST['Subject'] ?? ''));
  $desc      = mysqli_real_escape_string($connect, trim($_POST['AssessmentDesc'] ?? ''));
  $forGrade  = (int)($_POST['for_grade'] ?? 0);

  if ($title === '' || $subject === '' || $forGrade < 1 || $forGrade > 12) {
    $flash = 'Please complete the form (valid grade, subject, and title).';
    $flash_type = 'danger';
  } else {

    // Upload (single file) – same behavior as before
    $filePath = '';
    if (!empty($_FILES['uploadFile']['name']) && $_FILES['uploadFile']['error'] === UPLOAD_ERR_OK) {
      $allowed = ['pdf','jpg','jpeg','png'];
      $dir = 'uploads/';
      if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
      $orig   = basename($_FILES['uploadFile']['name']);
      $ext    = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
      if (in_array($ext, $allowed, true)) {
        $safe   = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $orig);
        $target = $dir . time() . '_' . $safe;
        if (move_uploaded_file($_FILES['uploadFile']['tmp_name'], $target)) {
          $filePath = $target;
        } else {
          $flash = 'Upload failed. Please try again.';
          $flash_type = 'danger';
        }
      } else {
        $flash = 'Only PDF, JPG, JPEG, and PNG files are allowed.';
        $flash_type = 'danger';
      }
    }

    if ($flash === '') {
      // Main assessment insert
      $sql = "INSERT INTO examdetails (ExamName, Subject, ExamDesc, FilePath, ForGrade)
              VALUES ('$title', '$subject', '$desc', '$filePath', $forGrade)";

      try {
        if (mysqli_query($connect, $sql)) {

          // Kinuha natin yung ExamID na kaka-insert lang
          $examId = mysqli_insert_id($connect);

          // 🧠 Kapag Grade 1–4: save Multiple Choice questions
          if ($forGrade >= 1 && $forGrade <= 4) {

            for ($i = 1; $i <= 5; $i++) {
              $qKey   = "q$i";
              $c1Key  = "q{$i}_choice1";
              $c2Key  = "q{$i}_choice2";
              $c3Key  = "q{$i}_choice3";
              $c4Key  = "q{$i}_choice4";
              $aKey   = "q{$i}_answer";

              $qRaw  = trim($_POST[$qKey]  ?? '');
              // kung walang question text, skip natin yung row na yun
              if ($qRaw === '') {
                continue;
              }

              $qText = mysqli_real_escape_string($connect, $qRaw);
              $c1    = mysqli_real_escape_string($connect, trim($_POST[$c1Key] ?? ''));
              $c2    = mysqli_real_escape_string($connect, trim($_POST[$c2Key] ?? ''));
              $c3    = mysqli_real_escape_string($connect, trim($_POST[$c3Key] ?? ''));
              $c4    = mysqli_real_escape_string($connect, trim($_POST[$c4Key] ?? ''));
              $ans   = (int)($_POST[$aKey] ?? 0);

              if ($ans < 1 || $ans > 4) {
                $ans = 0; // 0 = no valid answer selected (optional handling)
              }

              $sqlMC = "INSERT INTO exam_mc_questions
                        (ExamID, QuestionNo, QuestionText, Choice1, Choice2, Choice3, Choice4, CorrectAnswer)
                        VALUES
                        ($examId, $i, '$qText', '$c1', '$c2', '$c3', '$c4', $ans)";
              mysqli_query($connect, $sqlMC);
            }
          }

          $flash = 'Assessment added successfully.';
          $flash_type = 'success';

        } else {
          $flash = 'Database error while saving assessment.';
          $flash_type = 'danger';
        }

      } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
          // duplicate key on unique index (ExamName)
          $flash = 'An assessment with this title already exists. Please use a different title.';
        } else {
          $flash = 'Database error: ' . $e->getMessage();
        }
        $flash_type = 'danger';
      }
    }
  }
}
?>

<style>
  :root{
    --green:#1fb85c;
    --green-700:#15803d;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --bg:#ffffff;
    --pill:#f9fafb;
  }

  /* ✅ para sure scrollable yung page at di makut-off sa baba */
  html, body {
    height: auto;
    min-height: 100%;
    overflow-y: auto;
  }

  .wrap{
    max-width:820px;
    margin:28px auto 64px;
    padding:0 16px 160px; /* extra bottom space para di matakpan ng ground/footer */
  }
  .title{
    text-align:center; font-size:22px; font-weight:800; margin-bottom:18px; color:var(--text);
  }
  .title .accent{ color:var(--green); }
  .card{
    background:var(--bg); border:1px solid var(--border); border-radius:14px; padding:18px;
  }
  .grid{
    display:grid; grid-template-columns: 1fr 1fr; gap:14px 18px;
  }
  .full{ grid-column: 1 / -1; }
  label{ display:block; font-size:12px; color:#111827; margin-bottom:6px; }
  .input, .select, .textarea{
    width:100%; border:1px solid var(--border); background:#fff; color:var(--text);
    border-radius:12px; padding:10px 12px; font-size:14px; height:40px;
  }
  .textarea{ height:auto; min-height:86px; resize:vertical; }
  .input:focus, .select:focus, .textarea:focus{
    outline:none; border-color:#a7f3d0; box-shadow:0 0 0 3px rgba(16,185,129,.15);
  }

  /* File input (custom) */
  .file-wrap{
    display:flex; align-items:center; gap:10px; flex-wrap:wrap;
  }
  .file-input{ display:none; }
  .file-btn{
    border:1px solid #bbf7d0; background:#f0fdf4; color:#065f46; font-weight:800;
    height:40px; border-radius:12px; padding:0 14px; cursor:pointer;
  }
  .file-name{ color:var(--muted); font-size:13px; }

  .actions{ display:flex; justify-content:center; margin-top:8px; }
  .submit{
    height:42px; padding:0 18px; border-radius:12px; border:none; background:var(--green);
    color:#fff; font-weight:800; cursor:pointer;
  }
  .submit:hover{ background:var(--green-700); }

  .alert{
    border-radius:10px; padding:10px 12px; margin:10px 0 0;
    font-size:14px; text-align:center;
  }
  .alert-success{ background:#ecfeff; border:1px solid #bae6fd; color:#075985; }
  .alert-danger{ background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; }

  @media (max-width:700px){ .grid{ grid-template-columns:1fr; } }
</style>

<div class="wrap">
  <div class="title">Add <span class="accent">Assessment</span></div>

  <div class="card">
    <?php if ($flash): ?>
      <div class="alert alert-<?php echo $flash_type; ?>"><?php echo htmlspecialchars($flash); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="grid">
        <div>
          <label>For Grade:</label>
          <select name="for_grade" id="for_grade" class="select" required>
            <option value="">▼ Select</option>
            <?php
              $cur = $_POST['for_grade'] ?? '';
              for ($g=1; $g<=12; $g++){
                $sel = ($cur == $g) ? 'selected' : '';
                echo "<option value='$g' $sel>Grade $g</option>";
              }
            ?>
          </select>
        </div>

        <div>
          <label>Title</label>
          <input class="input" type="text" name="AssessmentName"
                 value="<?php echo htmlspecialchars($_POST['AssessmentName'] ?? ''); ?>" required>
        </div>

        <div class="full">
          <label>Description</label>
          <textarea class="textarea" name="AssessmentDesc" placeholder="Write a brief description..." required><?php
              echo htmlspecialchars($_POST['AssessmentDesc'] ?? '');
          ?></textarea>
        </div>

        <div>
          <label>Subject</label>
          <select name="Subject" class="select" required>
            <?php
              $curSub = $_POST['Subject'] ?? '';
              $opts = ['English','Mathematics','Science','Social Studies','Filipino','MAPEH','TLE'];
              echo '<option value="">▼ Select</option>';
              foreach ($opts as $o){
                $sel = ($curSub === $o) ? 'selected' : '';
                echo "<option value=\"".$o."\" $sel>$o</option>";
              }
            ?>
          </select>
        </div>

        <div id="upload_wrapper">
          <label>Upload File(s)</label>
          <div class="file-wrap">
            <label class="file-btn" for="uploadFile">+ Choose Files</label>
            <input id="uploadFile" class="file-input" type="file" name="uploadFile" accept=".pdf,.jpg,.jpeg,.png">
            <span id="fileName" class="file-name">
              <?php echo !empty($_FILES['uploadFile']['name']) ? htmlspecialchars($_FILES['uploadFile']['name']) : 'You can upload PDFs, images, etc.'; ?>
            </span>
          </div>
        </div>

        <div id="mc_wrapper" class="full" style="display:none; margin-top: 8px;">

          <!-- ========== QUESTION 1 ========== -->
          <h4 style="margin-bottom:5px;">Question 1</h4>
          <input type="text" class="input" name="q1" placeholder="Enter question 1...">

          <label style="margin-top:10px;">Choices:</label>
          <input type="text" class="input" name="q1_choice1" placeholder="Choice 1">
          <input type="text" class="input" name="q1_choice2" placeholder="Choice 2">
          <input type="text" class="input" name="q1_choice3" placeholder="Choice 3">
          <input type="text" class="input" name="q1_choice4" placeholder="Choice 4">

          <label style="margin-top:10px;">Correct Answer:</label>
          <select name="q1_answer" class="select">
             <option value="">Select correct answer</option>
             <option value="1">Choice 1</option>
             <option value="2">Choice 2</option>
             <option value="3">Choice 3</option>
             <option value="4">Choice 4</option>
          </select>

          <hr style="margin:15px 0;">

          <!-- ========== QUESTION 2 ========== -->
          <h4 style="margin-bottom:5px;">Question 2</h4>
          <input type="text" class="input" name="q2" placeholder="Enter question 2...">

          <label style="margin-top:10px;">Choices:</label>
          <input type="text" class="input" name="q2_choice1" placeholder="Choice 1">
          <input type="text" class="input" name="q2_choice2" placeholder="Choice 2">
          <input type="text" class="input" name="q2_choice3" placeholder="Choice 3">
          <input type="text" class="input" name="q2_choice4" placeholder="Choice 4">

          <label style="margin-top:10px;">Correct Answer:</label>
          <select name="q2_answer" class="select">
             <option value="">Select correct answer</option>
             <option value="1">Choice 1</option>
             <option value="2">Choice 2</option>
             <option value="3">Choice 3</option>
             <option value="4">Choice 4</option>
          </select>

          <hr style="margin:15px 0;">

          <!-- ========== QUESTION 3 ========== -->
          <h4 style="margin-bottom:5px;">Question 3</h4>
          <input type="text" class="input" name="q3" placeholder="Enter question 3...">

          <label style="margin-top:10px;">Choices:</label>
          <input type="text" class="input" name="q3_choice1" placeholder="Choice 1">
          <input type="text" class="input" name="q3_choice2" placeholder="Choice 2">
          <input type="text" class="input" name="q3_choice3" placeholder="Choice 3">
          <input type="text" class="input" name="q3_choice4" placeholder="Choice 4">

          <label style="margin-top:10px;">Correct Answer:</label>
          <select name="q3_answer" class="select">
             <option value="">Select correct answer</option>
             <option value="1">Choice 1</option>
             <option value="2">Choice 2</option>
             <option value="3">Choice 3</option>
             <option value="4">Choice 4</option>
          </select>

          <hr style="margin:15px 0;">

          <!-- ========== QUESTION 4 ========== -->
          <h4 style="margin-bottom:5px;">Question 4</h4>
          <input type="text" class="input" name="q4" placeholder="Enter question 4...">

          <label style="margin-top:10px;">Choices:</label>
          <input type="text" class="input" name="q4_choice1" placeholder="Choice 1">
          <input type="text" class="input" name="q4_choice2" placeholder="Choice 2">
          <input type="text" class="input" name="q4_choice3" placeholder="Choice 3">
          <input type="text" class="input" name="q4_choice4" placeholder="Choice 4">

          <label style="margin-top:10px;">Correct Answer:</label>
          <select name="q4_answer" class="select">
             <option value="">Select correct answer</option>
             <option value="1">Choice 1</option>
             <option value="2">Choice 2</option>
             <option value="3">Choice 3</option>
             <option value="4">Choice 4</option>
          </select>

          <hr style="margin:15px 0;">

          <!-- ========== QUESTION 5 ========== -->
          <h4 style="margin-bottom:5px;">Question 5</h4>
          <input type="text" class="input" name="q5" placeholder="Enter question 5...">

          <label style="margin-top:10px;">Choices:</label>
          <input type="text" class="input" name="q5_choice1" placeholder="Choice 1">
          <input type="text" class="input" name="q5_choice2" placeholder="Choice 2">
          <input type="text" class="input" name="q5_choice3" placeholder="Choice 3">
          <input type="text" class="input" name="q5_choice4" placeholder="Choice 4">

          <label style="margin-top:10px;">Correct Answer:</label>
          <select name="q5_answer" class="select">
             <option value="">Select correct answer</option>
             <option value="1">Choice 1</option>
             <option value="2">Choice 2</option>
             <option value="3">Choice 3</option>
             <option value="4">Choice 4</option>
          </select>

        </div>

      </div>

      <div class="actions">
        <button class="submit" type="submit" name="submit">Post Assessment →</button>
      </div>
    </form>
  </div>
</div>

<script>
  const input = document.getElementById('uploadFile');
  const label = document.getElementById('fileName');
  const gradeSelect = document.getElementById('for_grade');
  const uploadWrapper = document.getElementById('upload_wrapper');
  const mcWrapper = document.getElementById('mc_wrapper');

  // Update file label text
  if (input && label) {
    input.addEventListener('change', () => {
      if (input.files && input.files.length > 0) {
        label.textContent = input.files[0].name;
      } else {
        label.textContent = 'You can upload PDFs, images, etc.';
      }
    });
  }

  // Switch between Upload mode and Multiple Choice mode
  function updateFormMode() {
    const grade = parseInt(gradeSelect.value);

    if (!isNaN(grade) && grade >= 1 && grade <= 4) {
      // Grade 1–4: Multiple choice mode (keep Description, hide Upload)
      if (uploadWrapper) uploadWrapper.style.display = "none";
      if (mcWrapper) mcWrapper.style.display = "block";
    } else {
      // Grade 5–12: Normal mode (keep Description, show Upload)
      if (uploadWrapper) uploadWrapper.style.display = "block";
      if (mcWrapper) mcWrapper.style.display = "none";
    }
  }

  if (gradeSelect) {
    gradeSelect.addEventListener("change", updateFormMode);
    // Run on load (para tumama pag may old value or validation error)
    updateFormMode();
  }
</script>

<?php include('allfoot.php'); ?>
