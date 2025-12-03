<?php
include("database.php");
session_start();

if (empty($_SESSION["fidx"])) {
  header('Location:facultylogin');
  exit();
}

$facultyFID  = $_SESSION["fidx"];
$facultyName = $_SESSION["fname"];

// latest posted problem
$problemQuery  = "SELECT * FROM cerebral_problem ORDER BY posted_on DESC LIMIT 1";
$problemResult = mysqli_query($connect, $problemQuery);
$problem       = $problemResult ? mysqli_fetch_assoc($problemResult) : null;

$submissions = [];
if ($problem) {
  $pid = (int)$problem['id'];
  $submissionQuery  = "SELECT * FROM cerebral_submission WHERE problem_id = $pid ORDER BY submitted_on ASC";
  $submissionResult = mysqli_query($connect, $submissionQuery);
  while ($submissionRow = mysqli_fetch_assoc($submissionResult)) {
    $submissions[] = $submissionRow;
  }
}

include('fhead.php');
?>

<style>
  :root{
    --green:#22a047;
    --green-dark:#0f7b34;
    --ring:#cdebd9;
    --ink:#1c201d;
    --muted:#60736a;
    --table:#f8faf9;
    --line:#e8efec;
    --blue:#2a68d4;
    --red:#d5393b;
  }
  .cs-wrap{max-width:980px;margin:26px auto 56px;}
  .cs-title{font-weight:700;text-align:center;margin:6px 0 18px;color:var(--ink)}
  .cs-title span{color:var(--green)}
  .cs-card{
    border:1px solid var(--line); border-radius:14px; background:#fff;
    box-shadow:0 8px 18px rgba(0,0,0,.04);
  }
  .cs-card .hd{padding:12px 16px;border-bottom:1px solid var(--line);font-weight:700}
  .cs-card .bd{padding:14px 16px 6px;color:var(--ink)}
  .cs-meta{display:flex;gap:16px;justify-content:space-between;color:var(--muted);font-size:12.5px;margin-top:6px}
  .cs-p{white-space:pre-wrap;line-height:1.5}
  .cs-table{width:100%; border-collapse:separate; border-spacing:0; margin:14px 0 10px}
  .cs-table th, .cs-table td{border:1px solid var(--line); padding:10px 10px; vertical-align:top}
  .cs-table thead th{background:var(--table); font-weight:700; font-size:12.5px}
  .cs-actions a{display:block;font-size:12.5px}
  .cs-actions a.blue{color:var(--blue);font-weight:700}
  .cs-actions a.red{color:var(--red);font-weight:700;margin-top:4px}
  .cs-section-h4{font-weight:700;margin:14px 0 8px;color:var(--ink)}
  .cs-btn{
    display:inline-block;border:none;background:var(--green);color:#fff;
    padding:10px 20px;border-radius:999px;font-weight:700;box-shadow:0 6px 14px rgba(34,160,71,.25);
    transition:.15s ease;
  }
  .cs-btn:hover{background:var(--green-dark);transform:translateY(-1px)}
  .center{text-align:center}
</style>

<div class="container cs-wrap">
  <h4 class="cs-title">Cerebral Showdown <span>Submissions</span></h4>

  <?php if ($problem): ?>
    <div class="cs-card">
      <div class="hd">Challenge Question:</div>
      <div class="bd">
        <div class="cs-p"><?= nl2br(htmlspecialchars($problem['question'])) ?></div>
        <div class="cs-meta">
          <div><strong>Subject:</strong> <?= htmlspecialchars($problem['subject']) ?></div>
          <div><strong>Posted on:</strong> <?= htmlspecialchars($problem['posted_on']) ?></div>
        </div>
      </div>
    </div>

    <table class="cs-table">
      <thead>
      <tr>
        <th style="width:40px">#</th>
        <th style="width:120px">Enrollment No.</th>
        <th style="width:170px">Student Name</th>
        <th style="width:140px">Submitted Answer</th>
        <th style="width:120px">File</th>
        <th style="width:140px">Submitted On</th>
        <th style="width:120px">Action</th>
      </tr>
      </thead>
      <tbody id="submissionTable">
      <?php
        $i=1;
        $problemId = (int)$problem['id'];
        $verifiedKey = "verifiedSubmissions_".$problemId;
        $verifiedCookie = isset($_COOKIE[$verifiedKey]) ? json_decode($_COOKIE[$verifiedKey], true) : [];
        $verifiedENOs = is_array($verifiedCookie) ? array_column($verifiedCookie, 'eno') : [];

        if (count($submissions) === 0){
          echo "<tr><td colspan='7'>No submissions yet for this challenge.</td></tr>";
        } else {
          foreach ($submissions as $submission):
            if (in_array($submission['eno'], $verifiedENOs)) continue; // hide already verified
      ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($submission['eno']) ?></td>
          <td><?= htmlspecialchars($submission['name']) ?></td>
          <td><?= nl2br(htmlspecialchars($submission['submitted_answer'])) ?></td>
          <td>
            <?php if (!empty($submission['file_path'])): ?>
              <a href="<?= htmlspecialchars($submission['file_path']) ?>" target="_blank"><strong>solution.pdf</strong></a>
            <?php else: ?>No file<?php endif; ?>
          </td>
          <td><?= htmlspecialchars($submission['submitted_on']) ?></td>
          <td class="cs-actions">
            <a href="javascript:void(0)" class="blue" onclick="markCorrect(this)">Mark as Correct</a>
            <a href="javascript:void(0)" class="red"  onclick="markWrong(this)">Mark as Wrong</a>
          </td>
        </tr>
      <?php endforeach; } ?>
      </tbody>
    </table>

    <div class="cs-section-h4">Verified Submissions</div>
    <table class="cs-table">
      <thead>
      <tr>
        <th style="width:70px">Rank</th>
        <th style="width:140px">Enrollment No.</th>
        <th>Student Name</th>
        <th style="width:160px">Submitted On</th>
        <th style="width:160px">Tier</th>
        <th style="width:140px">Action</th>
      </tr>
      </thead>
      <tbody id="verifiedBody"></tbody>
    </table>

    <div class="center" style="margin-top:14px;">
      <button class="cs-btn" onclick="generatePDF()">Download Verified Submissions PDF</button>
    </div>

  <?php else: ?>
    <div class="alert alert-warning" style="margin-top:12px;">No challenge has been posted yet.</div>
  <?php endif; ?>
</div>

<?php include('allfoot.php'); ?>

<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
const problemId   = <?= json_encode($problem['id'] ?? 0) ?>;
const verifiedKey = "verifiedSubmissions_" + problemId;
let verifiedSubmissions = JSON.parse(localStorage.getItem(verifiedKey) || "[]");

/* Actions (links) */
function markCorrect(el){
  const row   = el.closest('tr');
  const cells = row.querySelectorAll('td');
  const entry = {
    eno: cells[1].innerText.trim(),
    name: cells[2].innerText.trim(),
    answer: cells[3].innerHTML,
    file: cells[4].innerHTML,
    submitted_on: cells[5].innerText.trim(),
    awarded: false
  };
  verifiedSubmissions.push(entry);
  persistVerify();
  row.remove();
  updateVerifiedTable();
}
function markWrong(el){
  // simply remove the row (not verified)
  el.closest('tr').remove();
}

function persistVerify(){
  localStorage.setItem(verifiedKey, JSON.stringify(verifiedSubmissions));
  document.cookie = verifiedKey + '=' + JSON.stringify(verifiedSubmissions) + '; path=/';
}

/* Build verified table + tiers */
function updateVerifiedTable(){
  verifiedSubmissions.sort((a,b)=> new Date(a.submitted_on) - new Date(b.submitted_on));
  const tb = document.getElementById('verifiedBody');
  tb.innerHTML = '';
  verifiedSubmissions.forEach((s, idx)=>{
    const rank = idx + 1;
    let tier='', pts=0;
    if (rank<=5){ tier="Cerebral Champion 🏆"; pts=50; }
    else if (rank<=10){ tier="Whiz Kid Supreme ⭐"; pts=40; }
    else if (rank<=15){ tier="Savvy Scholar 🎓"; pts=30; }
    else if (rank<=20){ tier="Clever Contender 💡"; pts=10; }
    else { tier="Knowledge Sprout 🌱"; pts=5; }
    s.points = pts;

    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${rank}</td>
      <td>${s.eno}</td>
      <td>${s.name}</td>
      <td>${s.submitted_on}</td>
      <td>${tier}</td>
      <td>
        <button class="btn btn-primary btn-sm" onclick="givePoints(${idx}, this)" ${s.awarded?'disabled':''}>
          ${s.awarded ? 'Given ('+pts+')' : 'Give Pts ('+pts+')'}
        </button>
      </td>`;
    tb.appendChild(tr);
  });
}

/* Points award (server call preserved) */
function givePoints(index, btn){
  const s = verifiedSubmissions[index];
  fetch('award.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`eno=${encodeURIComponent(s.eno)}&name=${encodeURIComponent(s.name)}&points=${s.points}`
  })
  .then(r=>r.text())
  .then(t=>{
    if (t.trim()==='success'){
      alert(`✅ ${s.points} points awarded to ${s.name}`);
      verifiedSubmissions[index].awarded = true;
      persistVerify();
      btn.disabled = true;
      btn.textContent = `Given (${s.points})`;
    } else {
      alert('❌ Error: ' + t);
    }
  })
  .catch(()=>alert('❌ Network error.'));
}

/* PDF mirrors the layout */
function generatePDF(){
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  const facultyName = <?= json_encode($facultyName) ?>;
  const facultyFID  = <?= json_encode($facultyFID) ?>;
  const now         = new Date().toLocaleString();
  const question    = <?= json_encode($problem['question'] ?? '') ?>;
  const subject     = <?= json_encode($problem['subject'] ?? '') ?>;
  const postedOn    = <?= json_encode($problem['posted_on'] ?? '') ?>;

  doc.setFontSize(16); doc.text("Verified Submissions - Cerebral Showdown", 14, 15);
  doc.setFontSize(10);
  doc.text("Generated by: " + facultyName + " (FID: " + facultyFID + ")", 14, 22);
  doc.text("Date & Time: " + now, 14, 28);

  doc.setFontSize(12); doc.text("Challenge Details:", 14, 38);
  doc.setFontSize(10);
  doc.text("Subject: " + subject, 14, 44);
  doc.text("Posted On: " + postedOn, 14, 50);

  const q = doc.splitTextToSize("Question: " + question, 180);
  doc.text(q, 14, 56);
  let y = 56 + q.length * 6 + 6;

  const rows = [];
  const table = document.getElementById('verifiedBody');
  for (let i=0;i<table.rows.length;i++){
    const c = table.rows[i].cells;
    rows.push([c[0].innerText,c[1].innerText,c[2].innerText,c[3].innerText,c[4].innerText]);
  }

  doc.autoTable({
    head:[['Rank','Enrollment No.','Student Name','Submitted On','Tier']],
    body:rows, startY:y
  });
  doc.save("Verified_Submissions_Report.pdf");
}

updateVerifiedTable();
</script>
