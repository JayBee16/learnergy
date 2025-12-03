<?php
session_start();

if (empty($_SESSION["sidx"])) {
    header('Location:studentlogin');
    exit();
}

$userid = $_SESSION["sidx"];
include('studenthead.php');
include('database.php');
?>

<style>
  :root{
    --green:#1fb85c;
    --green-700:#15803d;
    --mint:#e9f7ee;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --card:#ffffff;
  }

  .ann-shell{
    max-width: 960px;
    margin: 28px auto 56px;
    padding: 0 16px;
  }

  .ann-title{
    text-align:center;
    font-weight:800;
    color: var(--green);
    letter-spacing:.3px;
    margin-bottom: 18px;
  }

  .ann-card{
    background: var(--mint);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 18px 18px 10px;
    margin-bottom: 22px;
  }

  .ann-headline{
    margin: 0 0 8px 0;
    font-weight: 800;
    font-size: 22px;
    letter-spacing:.4px;
    color: #0b1f14;
  }

  .ann-meta{
    font-size:12px;
    color: var(--muted);
    margin-bottom: 12px;
  }

  .ann-body{
    color: #2b3a31;
    font-size:15px;
    line-height:1.75;
    letter-spacing:.15px;
    margin-bottom: 12px;
    white-space: pre-wrap; /* keep author’s line breaks */
  }

  .ann-files{
    text-align:center;
    margin: 12px 0 4px;
  }

  .ann-img{
    max-width: 100%;
    width: 680px; /* large like screenshot */
    height: auto;
    margin: 10px auto;
    display:block;
    border-radius: 10px;
    box-shadow: 0 1px 6px rgba(0,0,0,.08);
    background:#fff;
  }

  .file-btn{
    display:inline-block;
    margin: 6px;
    padding: 6px 10px;
    border-radius: 8px;
    border:1px solid var(--border);
    background:#f9fafb;
    color: var(--text);
    font-size:13px;
    text-decoration:none;
  }
  .file-btn:hover{ background:#eef2f7; }

  .no-anns{
    text-align:center;
    border:1px dashed var(--border);
    border-radius:12px;
    padding: 18px;
    color: var(--muted);
    background:#fff;
  }

  @media (max-width: 720px){
    .ann-img{ width:100%; }
  }
</style>

<div class="ann-shell">
  <h2 class="ann-title">Announcements</h2>

  <?php
  $query  = "SELECT * FROM announcements ORDER BY created_at DESC";
  $result = mysqli_query($connect, $query);

  if ($result && mysqli_num_rows($result) > 0):
    while ($row = mysqli_fetch_assoc($result)):
      $files = json_decode($row['file_path'] ?? '[]', true);
  ?>
    <article class="ann-card">
      <h3 class="ann-headline"><?php echo strtoupper(htmlspecialchars($row['title'])); ?></h3>

      <div class="ann-meta">
        Posted on: <?php echo date('F j, Y, g:i a', strtotime($row['created_at'])); ?>
        &nbsp;&nbsp; Posted by: <?php echo htmlspecialchars($row['posted_by']); ?>
      </div>

      <div class="ann-body">
        <?php echo htmlspecialchars($row['description']); ?>
      </div>

      <div class="ann-files">
        <?php
        if ($files && is_array($files) && count($files) > 0) {
          foreach ($files as $file) {
            $safe = basename($file);
            $path = 'uploads/' . $safe;
            $ext  = strtolower(pathinfo($safe, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
              echo '<img class="ann-img" src="'.htmlspecialchars($path).'" alt="'.htmlspecialchars($safe).'">';
            } else {
              echo '<a class="file-btn" target="_blank" href="'.htmlspecialchars($path).'">'.htmlspecialchars($safe).'</a>';
            }
          }
        } else {
          echo '<span class="ann-meta">No files uploaded.</span>';
        }
        ?>
      </div>
    </article>
  <?php
    endwhile;
  else:
    echo '<div class="no-anns">No announcements available.</div>';
  endif;
  ?>
</div>

<?php include('allfoot.php'); ?>
