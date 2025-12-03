<?php
session_start();

// Check if student is logged in
if (empty($_SESSION["sidx"])) {
    header('Location: studentlogin');
    exit;
}

$eid         = $_SESSION["sidx"];
$fname       = $_SESSION["fname"];
$lname       = $_SESSION["lname"];
$studentName = $fname . ' ' . $lname;

include("database.php");

// Fetch ENo
$eno = '';
$enoQuery  = "SELECT ENo FROM studenttable WHERE Eid = '$eid' LIMIT 1";
$enoResult = mysqli_query($connect, $enoQuery);
if ($enoRow = mysqli_fetch_assoc($enoResult)) {
    $eno = $enoRow['ENo'];
}

// Fetch points and rank
$points = 0;
$rank   = "Unranked";
$rankIcon = "";
$isProdigy = false;

$pointsQuery  = "SELECT points, rank FROM cerebral_points WHERE eno = '$eno' LIMIT 1";
$pointsResult = mysqli_query($connect, $pointsQuery);
if ($pointsRow = mysqli_fetch_assoc($pointsResult)) {
    $points = (int)$pointsRow['points'];
    $rank   = $pointsRow['rank'];
    $badgeFile = strtolower(str_replace(" ", "_", $rank));
    $rankIcon  = "rank_badges/{$badgeFile}.png";
    if (strtolower($rank) === 'the prodigy') $isProdigy = true;
}

// Fetch challenge (latest)
$problemQuery  = "SELECT *, DATE_FORMAT(posted_on, '%m/%d/%Y %l:%i %p') AS posted_on_f FROM cerebral_problem ORDER BY posted_on DESC LIMIT 1";
$problemResult = mysqli_query($connect, $problemQuery);
$problem       = mysqli_fetch_assoc($problemResult);

$message = "";
$hasSubmitted = false;
$submittedAnswer = "";
$filePath = "";

if ($problem) {
    $problemId = (int)$problem['id'];

    // Existing submission?
    $submissionQuery  = "SELECT * FROM cerebral_submission WHERE eno = '$eno' AND problem_id = $problemId LIMIT 1";
    $submissionResult = mysqli_query($connect, $submissionQuery);

    if (mysqli_num_rows($submissionResult) > 0) {
        $hasSubmitted    = true;
        $submissionRow   = mysqli_fetch_assoc($submissionResult);
        $submittedAnswer = nl2br(htmlspecialchars($submissionRow['submitted_answer']));
        $filePath        = $submissionRow['file_path'];
    }

    // Handle submit
    if ($_SERVER["REQUEST_METHOD"] === "POST" && !$hasSubmitted) {
        $submittedAnswer = mysqli_real_escape_string($connect, $_POST['submitted_answer']);
        $filePath = "";

        if (isset($_FILES["attachment"]) && $_FILES["attachment"]["error"] === UPLOAD_ERR_OK) {
            $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];
            $fileTmpPath  = $_FILES["attachment"]["tmp_name"];
            $fileName     = basename($_FILES["attachment"]["name"]);
            $fileExt      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (in_array($fileExt, $allowedTypes)) {
                $targetDir  = "uploads/";
                if (!is_dir($targetDir)) { @mkdir($targetDir, 0755, true); }
                $safeName   = preg_replace("/[^a-zA-Z0-9_\.-]/", "_", $fileName);
                $uniqueName = time() . "_" . $safeName;
                $targetFile = $targetDir . $uniqueName;

                if (move_uploaded_file($fileTmpPath, $targetFile)) {
                    $filePath = $targetFile;
                } else {
                    $message = "File upload failed.";
                }
            } else {
                $message = "Only PDF, JPG, JPEG, and PNG files are allowed.";
            }
        }

        if ($message === "") {
            $insertQuery = "INSERT INTO cerebral_submission (eno, name, submitted_answer, file_path, submitted_on, problem_id)
                            VALUES ('$eno', '$studentName', '$submittedAnswer', '$filePath', NOW(), $problemId)";
            if (mysqli_query($connect, $insertQuery)) {
                $message = "Your answer has been submitted successfully.";
                $hasSubmitted = true;
            } else {
                $message = "Submission failed: " . mysqli_error($connect);
            }
        }
    }
}
?>

<?php include('studenthead.php'); ?>

<style>
  :root{
    --green:#1fb85c;
    --green-700:#15803d;
    --mint:#e9f7ee;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --pill:#dbeafe; /* bluish pill bg */
  }
  .wrap{ max-width:920px; margin:24px auto 56px; padding:0 16px; }

  /* Rank card */
  .rank-card{
    background: var(--mint);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 18px;
    display:flex;
    align-items:center;
    gap:16px;
    margin: 6px auto 18px;
    width: 520px;
    max-width: 100%;
  }
  .rank-badge{
    width:80px;height:80px; object-fit:contain; flex:0 0 80px;
  }
  .rank-info{
    flex:1; text-align:center; line-height:1.25;
  }
  .rank-info .name{ font-weight:800; color:#0b1f14; }
  .rank-info .points{ font-weight:800; }
  .rank-info .rank{ font-weight:800; color:#5b21b6; } /* purple-ish like sample */

  /* Challenge block */
  .challenge h5{
    font-weight:800; margin: 10px 0 6px; color:#111827;
  }
  .challenge .desc{
    color:#374151; line-height:1.6; margin-bottom: 6px;
  }
  .meta{ color:var(--muted); font-size:12px; margin-bottom: 14px; }

  /* Form */
  .field{ margin-bottom: 10px; }
  .label{ display:block; font-size:12px; color:#111827; margin-bottom:6px; }
  .pill{
    width:100%; height:34px; border-radius: 999px;
    background: var(--pill); border:none; padding: 6px 14px; font-weight:700; color:#0b1f14;
  }
  .pill[readonly]{ opacity:.95; }
  .textarea{
    width:100%; min-height:56px; border-radius:10px; border:1px solid var(--border);
    padding:10px 12px; font-size:14px; color:#111827;
  }
  .textarea:focus{ outline:none; box-shadow:0 0 0 3px rgba(16,185,129,.15); border-color:#a7f3d0; }

  /* File upload */
  .upload{
    display:flex; align-items:center; gap:12px; flex-wrap:wrap;
  }
  .file-input{ display:none; }
  .file-label{
    background:#f0fdf4; border:1px solid #bbf7d0; color:#065f46;
    padding:8px 12px; border-radius:10px; cursor:pointer; font-weight:700; font-size:13px;
  }
  .file-note{ color:var(--muted); font-size:12px; }

  .actions{ margin-top: 8px; }
  .btn-submit{
    height:38px; border:none; border-radius:10px; padding:0 16px;
    background: var(--green); color:#fff; font-weight:800; cursor:pointer;
  }
  .btn-submit:hover{ background:#17a24f; }

  .alert{ border-radius:10px; padding:10px 12px; margin-bottom:12px; }
  .alert-info{ background:#ecfeff; border:1px solid #bae6fd; color:#075985; }
  .alert-warning{ background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; }
</style>

<div class="wrap">
  <!-- Rank/Badge header card (centered) -->
  <div class="rank-card">
    <img class="rank-badge" src="<?php echo htmlspecialchars(file_exists($rankIcon) ? $rankIcon : 'rank_badges/default.png'); ?>" alt="badge">
    <div class="rank-info">
      <div class="name"><?php echo htmlspecialchars($studentName); ?></div>
      <div class="points">Points: <?php echo (int)$points; ?></div>
      <div class="rank">Rank: <?php echo htmlspecialchars($rank); ?></div>
    </div>
  </div>

  <!-- ⭐ Rewards button -->
  <div style="text-align:center; margin-bottom:20px;">
    <a href="rewards.php" style="
        display:inline-block;
        padding:10px 18px;
        background:#1fb85c;
        color:#fff;
        font-weight:800;
        border-radius:10px;
        text-decoration:none;
        transition:0.2s;
    ">
        🎁 View Rewards
    </a>
  </div>

  <?php if ($message): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <?php if (!$problem): ?>
    <div class="alert alert-warning">No challenge has been posted yet.</div>

  <?php elseif ($hasSubmitted): ?>
    <div class="alert alert-info">You have already submitted your answer.</div>

    <div class="challenge">
      <h5>Your Previous Submission</h5>
      <div class="desc"><strong>Answer:</strong> <?php echo $submittedAnswer; ?></div>
      <?php if (!empty($filePath)): ?>
        <div class="desc"><strong>File Submitted:</strong> <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank">View File</a></div>
      <?php else: ?>
        <div class="desc"><strong>No file attached.</strong></div>
      <?php endif; ?>
    </div>

  <?php else: ?>
    <!-- Challenge -->
    <div class="challenge">
      <h5>Challenge Question</h5>
      <div class="desc"><?php echo nl2br(htmlspecialchars($problem['question'])); ?></div>
      <div class="desc"><strong>Description:</strong> <?php echo htmlspecialchars($problem['subject']); ?></div>
      <div class="meta">Posted on: <?php echo htmlspecialchars($problem['posted_on_f']); ?></div>
    </div>

    <!-- Submission form -->
    <form method="POST" enctype="multipart/form-data">
      <div class="field">
        <span class="label">Student No.</span>
        <input class="pill" type="text" value="<?php echo htmlspecialchars($eno); ?>" readonly>
      </div>

      <div class="field">
        <span class="label">Student Name</span>
        <input class="pill" type="text" value="<?php echo htmlspecialchars($studentName); ?>" readonly>
      </div>

      <div class="field">
        <span class="label">Your Answer</span>
        <textarea name="submitted_answer" class="textarea" required></textarea>
      </div>

      <div class="field">
        <span class="label">Upload File(s)</span>
        <div class="upload">
          <label for="attachment" class="file-label">+ Choose Files</label>
          <input id="attachment" class="file-input" type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png">
          <span class="file-note">You can upload PDF, Images (JPG, JPEG, PNG)</span>
        </div>
      </div>

      <div class="actions">
        <button type="submit" class="btn-submit">Submit →</button>
      </div>
    </form>
  <?php endif; ?>
</div>

<script>
  // Show filename beside the button
  const input = document.getElementById('attachment');
  const label = document.querySelector('.file-label');
  input?.addEventListener('change', (e) => {
    if (input.files && input.files.length > 0) {
      label.textContent = input.files.length === 1
        ? input.files[0].name
        : input.files.length + ' files selected';
    } else {
      label.textContent = '+ Choose Files';
    }
  });
</script>

<?php include('allfoot.php'); ?>
