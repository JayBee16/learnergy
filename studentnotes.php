<?php
session_start();
if (!isset($_SESSION["sidx"])) {
    header("Location: studentlogin");
    exit();
}

$userid    = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$userlname = $_SESSION["lname"];

include('database.php');

/* --- CRUD Actions --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_note'])) {
    $title   = mysqli_real_escape_string($connect, $_POST['title']);
    $content = mysqli_real_escape_string($connect, $_POST['content']); // content is HTML
    mysqli_query($connect, "INSERT INTO student_notes (student_id, title, content) VALUES ('$userid', '$title', '$content')");
    header("Location: studentnotes.php?saved=1");
    exit();
}

if (isset($_GET['delete'])) {
    $noteId = (int)$_GET['delete'];
    mysqli_query($connect, "DELETE FROM student_notes WHERE id = $noteId AND student_id = '$userid'");
    header("Location: studentnotes.php?deleted=1");
    exit();
}

if (isset($_GET['pin'])) {
    $noteId = (int)$_GET['pin'];
    mysqli_query($connect, "UPDATE student_notes SET pinned = 1 WHERE id = $noteId AND student_id = '$userid'");
    // FIX: use different query param so hindi na mag-loop
    header("Location: studentnotes.php?pinned=1");
    exit();
}

if (isset($_GET['unpin'])) {
    $noteId = (int)$_GET['unpin'];
    mysqli_query($connect, "UPDATE student_notes SET pinned = 0 WHERE id = $noteId AND student_id = '$userid'");
    // FIX: use different query param so hindi na mag-loop
    header("Location: studentnotes.php?unpinned=1");
    exit();
}
?>
<?php include('studenthead.php'); ?>

<style>
  :root{
    --mint:#cfead5;
    --blue:#3388ff;
    --blue-600:#2563eb;
    --green:#1fb85c;
    --green-700:#15803d;
    --text:#0f172a;
    --muted:#6b7280;
    --border:#d1d5db;
    --pill:#eef2f7;
    --card:#ffffff;
  }

  body{ background: var(--mint); }

  .wrap{ max-width: 840px; margin: 22px auto 60px; padding: 0 14px; }

  /* Header */
  .page-title{
    text-align:center; font-weight:800; color: var(--text); margin-bottom: 10px;
  }
  .page-title .accent{ color: var(--blue-600); text-decoration: underline; cursor: default; }

  .flash{
    width: 240px; text-align:center; margin: 0 auto 8px;
    background:#e8fff1; border:1px solid #bdf6d2; color:#0e7a44;
    padding:6px 8px; border-radius: 8px; font-size:12px;
  }

  /* Editor Panel (like screenshot with blue outline) */
  .note-panel{
    background: #fefefe;
    border: 2px solid var(--blue);
    border-radius: 6px;
    overflow: hidden;
  }

  .panel-head{
    padding: 8px 10px; border-bottom: 1px solid var(--border);
  }
  .title-input{
    width:100%; border: none; outline:none; font-weight:600; color: var(--text);
  }

  .toolbar{
    display:flex; gap:8px; flex-wrap:wrap;
    padding: 8px 10px; border-bottom: 1px solid var(--border);
  }
  .tb-btn{
    border:1px solid var(--border); background:#f2f4f7; color:#111827;
    height:28px; padding:0 10px; border-radius:999px; font-weight:700;
    font-size:13px; cursor:pointer;
  }
  .tb-btn:hover{ background:#e6e9ef; }
  .tb-btn.dark{ background:#111827; color:#fff; border-color:#111827; }
  .color-dot{
    width:28px; height:28px; border-radius:999px; border:1px solid var(--border);
    background:#ffe066; display:inline-flex; align-items:center; justify-content:center; cursor:pointer;
  }
  .color-dot input{ display:none; }

  .editor{
    min-height: 190px; padding: 10px 12px; outline:none; background:#fff;
  }
  .panel-foot{
    border-top:1px solid var(--border); padding: 8px 10px; display:flex; justify-content:center;
  }
  .save-btn{
    border:none; height:36px; border-radius:8px; padding:0 16px; color:#fff;
    background: var(--green); font-weight:800; cursor:pointer;
  }
  .save-btn:hover{ background: var(--green-700); }

  /* Notes List */
  .section-sub{ margin: 14px 0 8px; font-weight:700; color:#1f2937; }
  .note-card{
    background: var(--card); border:1px solid var(--border); border-radius: 10px;
    padding: 12px 12px 10px; margin-bottom: 14px; box-shadow:0 1px 4px rgba(0,0,0,.05);
  }
  .note-head{
    display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom: 6px;
  }
  .note-title{ font-weight:800; color:#111827; }
  .controls{ display:flex; gap:8px; align-items:center; }

  .delete-pill{
    background:#f87171; color:#fff; border:none; border-radius: 999px; height:28px; padding:0 10px;
    font-weight:800; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center;
  }
  .delete-pill:hover{ background:#ef4444; }

  /* Pin toggle */
  .pin-toggle{
    --w: 44px; --h:22px;
    position:relative; width:var(--w); height:var(--h); background:#d1d5db;
    border-radius:999px; cursor:pointer; display:inline-block; vertical-align:middle;
  }
  .pin-toggle:after{
    content:""; position:absolute; top:2px; left:2px; width:18px; height:18px; background:#fff; border-radius:999px; transition:all .2s;
    box-shadow:0 1px 2px rgba(0,0,0,.2);
  }
  .pin-toggle.active{ background:#60a5fa; }
  .pin-toggle.active:after{ left: calc(100% - 20px); }

  .note-content{ white-space: pre-wrap; color:#111827; line-height:1.6; }
  .note-meta{ font-size:12px; color:#6b7280; margin-top:8px; }
</style>

<div class="wrap">
  <h3 class="page-title">My Notes / <span class="accent">Planner</span></h3>
  <?php if (!empty($_GET['saved'])): ?><div class="flash">Successfully Added</div><?php endif; ?>

  <!-- Editor Panel -->
  <form method="POST" onsubmit="syncEditor()">
    <div class="note-panel">
      <div class="panel-head">
        <input class="title-input" type="text" name="title" placeholder="Note Title" required>
      </div>

      <div class="toolbar">
        <button class="tb-btn" type="button" onclick="format('bold')">B</button>
        <button class="tb-btn" type="button" onclick="format('italic')"><i>I</i></button>
        <button class="tb-btn" type="button" onclick="format('underline')"><u>U</u></button>

        <button class="tb-btn" type="button" onclick="format('justifyLeft')">Left</button>
        <button class="tb-btn" type="button" onclick="format('justifyCenter')">Center</button>
        <button class="tb-btn" type="button" onclick="format('justifyRight')">Right</button>

        <button class="tb-btn" type="button" onclick="format('insertUnorderedList')">•List</button>

        <button class="tb-btn dark" type="button" onclick="toggleHighlight()">✎ Highlight</button>

        <label class="color-dot" title="Pick highlight color">
          <input id="colorPicker" type="color" value="#ffe066">
        </label>
      </div>

      <div id="editor" class="editor" contenteditable="true"></div>

      <div class="panel-foot">
        <button class="save-btn" type="submit" name="save_note">+ Save Note</button>
      </div>
    </div>
    <textarea id="content" name="content" hidden></textarea>
  </form>

  <!-- Notes List -->
  <div class="section-sub">Your Notes</div>
  <?php
    $result = mysqli_query($connect,
      "SELECT * FROM student_notes WHERE student_id = '$userid' ORDER BY pinned DESC, created_at DESC");
    if (mysqli_num_rows($result) === 0){
      echo "<div class='note-card'><em>No notes yet. Create your first note above.</em></div>";
    }
    while ($row = mysqli_fetch_assoc($result)):
      $isPinned = (int)$row['pinned'] === 1;
  ?>
    <div class="note-card">
      <div class="note-head">
        <div class="note-title"><?php echo htmlspecialchars($row['title']); ?></div>
        <div class="controls">
          <a class="delete-pill" href="?delete=<?php echo (int)$row['id']; ?>"
             onclick="return confirm('Delete this note?');">🗑</a>

          <?php if ($isPinned): ?>
            <a class="pin-toggle active" href="?unpin=<?php echo (int)$row['id']; ?>" title="Unpin"></a>
          <?php else: ?>
            <a class="pin-toggle" href="?pin=<?php echo (int)$row['id']; ?>" title="Pin"></a>
          <?php endif; ?>
        </div>
      </div>

      <div class="note-content"><?php echo $row['content']; /* content is HTML */ ?></div>
      <div class="note-meta">Created: <?php echo htmlspecialchars($row['created_at']); ?></div>
    </div>
  <?php endwhile; ?>
</div>

<script>
  function format(cmd){ document.execCommand(cmd, false, null); }
  function syncEditor(){
    document.getElementById('content').value =
      document.getElementById('editor').innerHTML;
  }
  function toggleHighlight(){
    const color = document.getElementById('colorPicker').value || '#ffe066';
    document.execCommand('backColor', false, color);
  }
</script>

<?php include('allfoot.php'); ?>
