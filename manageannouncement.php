<?php
session_start();

// Allow access if either admin or faculty is logged in
if (
  (empty($_SESSION["umail"])) &&
  (empty($_SESSION["fidx"]))
) {
  header('Location: AdminLogin.php');
  exit();
}

$userid = isset($_SESSION["umail"]) ? $_SESSION["umail"] : $_SESSION["fidx"];

// Include the correct header
if (!empty($_SESSION["umail"])) { include('adminhead.php'); }
else { include('fhead.php'); }

include('database.php');

/* -------- Delete -------- */
if (isset($_GET['delete'])) {
  $announcement_id = mysqli_real_escape_string($connect, $_GET['delete']);
  $delete_query = "DELETE FROM announcements WHERE id = '$announcement_id'";
  if (mysqli_query($connect, $delete_query)) {
    header("Location: manageannouncement.php?success=delete");
    exit();
  } else {
    echo "<div class='alert alert-danger text-center'>Error: ".htmlspecialchars(mysqli_error($connect))."</div>";
  }
}

/* -------- Fetch -------- */
$q = "SELECT id, title, description, file_path, created_at FROM announcements ORDER BY created_at DESC";
$rs = mysqli_query($connect, $q);
?>
<style>
  :root{
    --green:#1fa73b; --green-dark:#0f6d2a;
    --border:#e5ece7; --text:#122018; --muted:#667e72;
    --bg:#ffffff;
  }
  body{ font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; }
  .wrap { max-width:1060px; margin:28px auto 72px; }
  .title { text-align:center; font-weight:600; margin:0 0 20px; }
  .title span { color:var(--green); }

  .card {
    background:var(--bg);
    border:1px solid var(--border);
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
    padding:18px 18px 6px;
  }

  /* Table */
  .tbl { width:100%; border-collapse:separate; border-spacing:0; }
  .tbl thead th{
    background:#f7fbf8; color:#102417;
    font-weight:600; font-size:13px; text-transform:none;
    padding:10px 12px; border-bottom:1px solid var(--border);
  }
  .tbl tbody td{
    padding:12px; vertical-align:top; font-size:14px; color:var(--text);
    border-bottom:1px solid var(--border);
  }

  /* Rounded table container */
  .tbl-wrap{
    border:1px solid var(--border);
    border-radius:14px;
    overflow:hidden;  /* keeps rounded corners */
  }

  /* Column sizing */
  .col-title{ width:20%; font-weight:700; }
  .col-desc{ width:46%; }
  .col-files{ width:22%; }
  .col-actions{ width:12%; white-space:nowrap; }

  /* Description – show all but keep page neat */
  .desc-box{
    max-height:170px; overflow:auto; line-height:1.35;
  }

  /* Files list */
  .file-link{ display:block; margin-bottom:6px; color:#0b5b2a; text-decoration:none; }
  .file-link:hover{ text-decoration:underline; }

  /* Action links (text-like) */
  .action-edit, .action-del{
    font-weight:700; text-decoration:none; margin-right:14px;
  }
  .action-edit{ color:#1fa73b; }
  .action-edit:hover{ color:var(--green-dark); text-decoration:underline; }
  .action-del{ color:#e01d24; }
  .action-del:hover{ text-decoration:underline; }

  /* Flash */
  .flash{ margin:0 0 14px; border-radius:10px; }
</style>

<div class="wrap">
  <h3 class="title">Manage <span>Announcement</span></h3>

  <?php if (isset($_GET['success']) && $_GET['success']==='delete'): ?>
    <div class="alert alert-success text-center flash">Announcement deleted successfully!</div>
  <?php endif; ?>

  <div class="card">
    <div class="tbl-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th class="col-title">Title</th>
            <th class="col-desc">Description</th>
            <th class="col-files">Files</th>
            <th class="col-actions">Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($rs && mysqli_num_rows($rs)>0): ?>
          <?php while($row = mysqli_fetch_assoc($rs)): ?>
            <tr>
              <td class="col-title"><?= htmlspecialchars($row['title']) ?></td>
              <td class="col-desc">
                <div class="desc-box"><?= nl2br(htmlspecialchars($row['description'])) ?></div>
              </td>
              <td class="col-files">
                <?php
                  $files = json_decode($row['file_path'], true);
                  if (is_array($files) && count($files)>0){
                    foreach($files as $f){
                      $safe = htmlspecialchars($f);
                      $href = "uploads/".$safe; // stored as filename only
                      echo "<a class='file-link' href='{$href}' target='_blank'>{$safe}</a>";
                    }
                  } else {
                    echo "<span class='text-muted'>No files</span>";
                  }
                ?>
              </td>
              <td class="col-actions">
                <a class="action-edit" href="editannouncement.php?id=<?= (int)$row['id'] ?>">EDIT</a>
                <a class="action-del"  href="manageannouncement.php?delete=<?= (int)$row['id'] ?>"
                   onclick="return confirm('Delete this announcement?');">DELETE</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align:center;color:#6c7a72;">No announcements found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include('allfoot.php'); ?>
