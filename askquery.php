<?php
session_start();

if (empty($_SESSION["sidx"])) {
    header('Location:studentlogin');
    exit();
}

$userid   = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$userlname = $_SESSION["lname"];

include('studenthead.php');
include('database.php');

$eid = isset($_GET['eid']) ? $_GET['eid'] : '';
$successMsg = $errorMsg = '';

if (isset($_POST['addq'])) {
    $tempsquery = mysqli_real_escape_string($connect, $_POST['squeryx']);
    $tempseid   = mysqli_real_escape_string($connect, $_POST['eid_hidden']);

    $sql = "INSERT INTO `query` (`Query`, `Eid`) VALUES ('$tempsquery', '$tempseid')";
    if (mysqli_query($connect, $sql)) {
        $successMsg = "Success! Your query was submitted. Ref. No: " . mysqli_insert_id($connect);
    } else {
        $errorMsg = "Submission failed. Please try again. Error: " . mysqli_error($connect);
    }
}
?>

<style>
  :root{
    --green:#1fb85c;
    --green-600:#16a34a;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --ring:#a7f3d0;
    --card:#ffffff;
  }

  .query-shell{
    max-width: 760px;
    margin: 32px auto 56px;
    padding: 0 16px;
  }

  .title{
    text-align:center;
    font-weight:700;
    color: var(--text);
    margin-bottom: 14px;
    letter-spacing:.2px;
  }
  .title .accent{ color: var(--green-600); }

  .card{
    background: var(--card);
    border:1px solid var(--border);
    border-radius: 14px;
    padding: 18px;
  }

  .field{
    margin: 6px 4px 12px;
  }
  .label{
    font-size:13px;
    color: var(--text);
    margin-bottom: 8px;
    display:block;
    font-weight:600;
  }

  .textarea{
    width:100%;
    min-height: 210px;
    border:1px solid var(--border);
    border-radius: 12px;
    padding: 12px 14px;
    font-size:14px;
    color: var(--text);
    resize: vertical;
    line-height:1.35;
    background:#fff;
  }
  .textarea:focus{
    outline:none;
    border-color: var(--ring);
    box-shadow: 0 0 0 3px rgba(16,185,129,.15);
  }

  /* slim scrollbar like in the mock */
  .textarea::-webkit-scrollbar{ width:8px; }
  .textarea::-webkit-scrollbar-thumb{
    background:#c7ead9;
    border-radius:8px;
  }

  .meta{
    font-size:12px;
    color: var(--muted);
    margin: 6px 4px 12px;
  }

  .actions{
    display:flex;
    justify-content:center;
    margin-top: 10px;
  }
  .btn{
    height:40px;
    padding:0 18px;
    border-radius: 10px;
    border: none;
    background: var(--green);
    color: #fff;
    font-weight:700;
    font-size:14px;
    cursor:pointer;
  }
  .btn:hover{ background:#17a24f; }
  .btn:focus{ outline:none; box-shadow:0 0 0 3px rgba(16,185,129,.25); }

  .alert{
    max-width:760px;
    margin: 12px auto 0;
    border-radius: 10px;
    padding:12px 14px;
    font-size:14px;
  }
  .alert-success{ background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; }
  .alert-danger{ background:#fef2f2; color:#7f1d1d; border:1px solid #fecaca; }

  .welcome{
    text-align:center;
    font-size:13px;
    color: var(--muted);
    margin-top: 2px;
    margin-bottom: 16px;
  }
  .welcome .name{ color: var(--green-600); font-weight:700; }
</style>

<div class="query-shell">
  <h2 class="title">Query <span class="accent">Details</span></h2>
  <div class="welcome">
    Welcome, <span class="name"><?php echo htmlspecialchars($userfname . " " . $userlname); ?></span>
  </div>

  <?php if ($successMsg): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($successMsg); ?></div>
  <?php endif; ?>
  <?php if ($errorMsg): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($errorMsg); ?></div>
  <?php endif; ?>

  <div class="card">
    <form method="POST" action="">
      <div class="field">
        <span class="label">Query</span>
        <textarea
          class="textarea"
          name="squeryx"
          required
          placeholder="Subject: Clarification on the Upcoming Biology Quiz

Message:
Good day, Ma’am/Sir!
I would like to ask if the quiz on Friday will include topics from Chapter 6 (Cell Division) or just up to Chapter 5 (DNA and RNA)?
Also, will diagrams be included in the identification part?
Thank you very much!

From: <?php echo htmlspecialchars($userfname . ' ' . $userlname); ?> — Grade 10 – Section 7
Date: June 17, 2025"></textarea>
      </div>

      <!-- Optional small meta (email id) like your original file -->
      <?php if (!empty($eid)): ?>
        <div class="meta">Sending as: <strong><?php echo htmlspecialchars($eid); ?></strong></div>
      <?php endif; ?>

      <div class="actions">
        <button type="submit" class="btn" name="addq">Submit Query &rarr;</button>
      </div>

      <input type="hidden" name="eid_hidden" value="<?php echo htmlspecialchars($eid); ?>">
    </form>
  </div>
</div>

<?php include('allfoot.php'); ?>
