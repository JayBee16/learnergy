<?php
session_start();
include("database.php");

if (empty($_SESSION["fidx"])) {
    header("Location: facultylogin");
    exit();
}

$postedBy = $_SESSION["fidx"];
$message  = "";
$flashCls = "info";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check if a problem has already been posted by this faculty
    $checkQuery  = "SELECT id FROM cerebral_problem WHERE posted_by = ? LIMIT 1";
    $checkStmt   = mysqli_prepare($connect, $checkQuery);
    mysqli_stmt_bind_param($checkStmt, "s", $postedBy);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($checkResult) > 0) {
        $message  = "You have already posted a challenge problem.";
        $flashCls = "warning";
    } else {
        $question = trim($_POST['question'] ?? "");
        $subject  = trim($_POST['subject'] ?? "");

        $sql  = "INSERT INTO cerebral_problem (question, posted_by, posted_on, subject)
                 VALUES (?, ?, NOW(), ?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $question, $postedBy, $subject);

        if (mysqli_stmt_execute($stmt)) {
            $message  = "Problem posted successfully.";
            $flashCls = "success";
        } else {
            $message  = "Error: " . htmlspecialchars(mysqli_error($connect));
            $flashCls = "danger";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_stmt_close($checkStmt);
}
?>
<?php include('fhead.php'); ?>

<style>
  :root{
    --green: #22a047;
    --green-dark:#0f7b34;
    --ring:#cdebd9;
    --text:#1a1f1b;
    --muted:#5d6a63;
    --field:#f8faf9;
    --border:#e3e8e5;
  }
  .cs-wrap{max-width:780px;margin:36px auto 60px;}
  .cs-title{
    text-align:center;margin-bottom:24px;color:var(--text);font-weight:600;
  }
  .cs-title span{color:var(--green);}
  .cs-card{
    background:#fff;border:1px solid var(--border);border-radius:14px;
    box-shadow:0 8px 20px rgba(0,0,0,.05);padding:22px 22px 26px;
  }
  .cs-label{
    font-size:12px;font-weight:700;color:var(--muted);letter-spacing:.02em;margin-bottom:8px;
  }
  .cs-select, .cs-input, .cs-textarea{
    width:100%; border:1px solid var(--border); background:#fff;
    border-radius:999px; padding:10px 14px; height:42px;
    outline:none; transition:.15s ease; font-size:13px; color:var(--text);
  }
  .cs-textarea{
    min-height:110px;height:auto;border-radius:14px;resize:vertical; padding:12px 14px;
  }
  .cs-select:focus, .cs-input:focus, .cs-textarea:focus{
    border-color:var(--green); box-shadow:0 0 0 4px var(--ring);
  }
  .cs-help{font-size:12px;color:var(--muted);margin-top:6px}
  .cs-btn{
    display:inline-block;border:none;background:var(--green);color:#fff;
    padding:10px 20px;border-radius:6px;font-weight:600;transition:.15s ease;
  }
  .cs-btn:hover{background:var(--green-dark); transform:translateY(-1px)}
  .cs-actions{text-align:center;margin-top:14px}
</style>

<div class="container cs-wrap">
  <h4 class="cs-title">Post a <span>Challenge</span> Problem</h4>

  <?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $flashCls; ?> text-center" role="alert" style="margin-bottom:18px;">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <div class="cs-card">
    <form method="POST" novalidate>
      <!-- Subject -->
      <div class="form-group" style="margin-bottom:14px;">
        <div class="cs-label">Subject</div>
        <select name="subject" class="cs-select" required>
          <option value="Mathematics">Mathematics</option>
          <option value="Science">Science</option>
          <option value="Social Studies">Social Studies</option>
          <option value="Literature and Arts">Literature and Arts</option>
        </select>
      </div>

      <!-- Question/Description -->
      <div class="form-group" style="margin-bottom:6px;">
        <div class="cs-label">Question/Description</div>
        <textarea name="question" class="cs-textarea" required placeholder="Logical Reasoning&#10;&#10;You are solving a code in the school’s digital treasure hunt. The clue says: 'I am a number. Multiply me by 4, then subtract 6, and you’ll get the same result as when you add 10 to me. What number am I?'"></textarea>
      </div>
      <div class="cs-help">Tip: Keep it concise but clear. Add any constraints or sample inputs/outputs if needed.</div>

      <div class="cs-actions">
        <button type="submit" class="cs-btn">Post Problem</button>
      </div>
    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
