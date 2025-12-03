<?php
session_start();
include("database.php");

if (empty($_SESSION["fidx"])) {
  header("Location: facultylogin");
  exit();
}

/* Fetch latest problem */
$problemRes = mysqli_query($connect, "SELECT * FROM cerebral_problem ORDER BY posted_on DESC LIMIT 1");
$problem = $problemRes ? mysqli_fetch_assoc($problemRes) : null;
if (!$problem) { die("No problem to manage."); }

$message = "";

/* Update */
if (isset($_POST['update'])) {
  $q = mysqli_real_escape_string($connect, $_POST['question']);
  $s = mysqli_real_escape_string($connect, $_POST['subject']);
  mysqli_query($connect, "UPDATE cerebral_problem SET question='$q', subject='$s' WHERE id={$problem['id']}");
  $message = "Problem updated.";
  // refresh latest
  $problemRes = mysqli_query($connect, "SELECT * FROM cerebral_problem WHERE id={$problem['id']} LIMIT 1");
  $problem = $problemRes ? mysqli_fetch_assoc($problemRes) : $problem;
}

/* Delete */
if (isset($_POST['delete'])) {
  mysqli_query($connect, "DELETE FROM cerebral_submission WHERE problem_id={$problem['id']}");
  mysqli_query($connect, "DELETE FROM cerebral_problem WHERE id={$problem['id']}");
  header("Location: managecerebralshowdown.php");
  exit();
}

include('fhead.php');
?>
<style>
  :root{
    --green:#22a047;
    --green-dark:#0e7b34;
    --line:#e8efec;
    --ink:#121a16;
    --muted:#5e736a;
  }

  body{
    font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
    background:#f5f7f6;
  }

  .wrap{
    max-width:760px;
    margin:26px auto 56px;
    padding:0 16px;
  }

  .title{
    text-align:center;
    font-weight:700;
    color:var(--ink);
    margin:4px 0 18px;
    font-size:20px;
  }
  .title span{color:var(--green)}

  .card{
    border:1px solid var(--line);
    border-radius:16px;
    background:#fff;
    box-shadow:0 10px 22px rgba(0,0,0,.05);
    padding:18px 18px 8px;
  }

  .lbl{
    font-weight:700;
    font-size:13px;
    color:var(--ink);
    margin:8px 0 6px;
  }
  .hint{
    color:var(--muted);
    font-size:12px;
  }

  .select,
  .input,
  .ta{
    width:100%;
    border:1px solid var(--line);
    background:#fff;
    border-radius:12px;
    padding:11px 14px;
    outline:none;
    box-shadow:inset 0 0 0 1px transparent;
    transition:box-shadow .15s ease, border-color .15s ease;
    font-size:14px;
  }
  .select:focus,
  .input:focus,
  .ta:focus{
    border-color:#bfe7cf;
    box-shadow:0 0 0 4px rgba(34,160,71,.12);
  }

  .ta{
    min-height:150px;
    resize:vertical;
    background:#fff;
  }

  .row-actions{
    display:flex;
    gap:14px;
    justify-content:center;
    margin:14px 0 2px;
  }

  .btn-pill{
    border:none;
    color:#fff;
    padding:10px 24px;
    border-radius:10px;
    font-weight:700;
    cursor:pointer;
    box-shadow:0 6px 14px rgba(34,160,71,.25);
    transition:transform .12s ease, opacity .12s ease, box-shadow .12s ease;
    font-size:14px;
  }
  .btn-pill:disabled{
    opacity:.6;
    cursor:not-allowed;
    box-shadow:none;
  }
  .btn-green{
    background:var(--green);
  }
  .btn-green:hover{
    background:var(--green-dark);
    transform:translateY(-1px);
  }
  .btn-red{
    background:#e3383b;
    box-shadow:0 6px 14px rgba(227,56,59,.18);
  }
  .btn-red:hover{
    opacity:.95;
    transform:translateY(-1px);
  }

  .alert-success{
    margin:10px 0 0;
  }

  /* ====== RESPONSIVE ====== */
  @media (max-width: 768px){
    .wrap{
      margin:20px auto 40px;
      padding:0 12px;
    }
    .title{
      font-size:18px;
      margin-bottom:14px;
    }
    .card{
      padding:16px 14px 8px;
    }
    .btn-pill{
      font-size:13px;
      padding:9px 18px;
    }
  }

  @media (max-width: 480px){
    .title{
      font-size:16px;
    }
    .row-actions{
      flex-direction:column;
      align-items:stretch;
    }
    .btn-pill{
      width:100%;
      text-align:center;
    }
    .ta{
      min-height:130px;
    }
  }
</style>

<div class="container wrap">
  <h4 class="title">Manage <span>Challenge Problem</span></h4>

  <?php if (!empty($message)): ?>
    <div class="alert alert-success text-center"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <div class="card">
    <form method="POST">
      <!-- Subject -->
      <div class="lbl">Subject</div>
      <select name="subject" class="select" required>
        <option value="Mathematics"         <?= $problem['subject']==='Mathematics'?'selected':''; ?>>Mathematics</option>
        <option value="Science"             <?= $problem['subject']==='Science'?'selected':''; ?>>Science</option>
        <option value="Social Studies"      <?= $problem['subject']==='Social Studies'?'selected':''; ?>>Social Studies</option>
        <option value="Literature and Arts" <?= $problem['subject']==='Literature and Arts'?'selected':''; ?>>Literature and Arts</option>
      </select>

      <!-- Question -->
      <div class="lbl" style="margin-top:12px;">Question/Description</div>
      <textarea name="question" class="ta" required placeholder="Logical Reasoning"><?= htmlspecialchars($problem['question']); ?></textarea>

      <!-- Actions -->
      <div class="row-actions">
        <button name="update" class="btn-pill btn-green" type="submit">Update</button>
        <button name="delete" class="btn-pill btn-red" type="submit"
                onclick="return confirm('Delete this problem and all its submissions?')">Delete</button>
      </div>
    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
