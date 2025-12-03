<?php
session_start();
if (empty($_SESSION["fidx"])) { header('Location:facultylogin'); exit(); }

$facultyFID  = $_SESSION["fidx"];
$facultyName = $_SESSION["fname"];

include("database.php");
include('fhead.php');
?>
<style>
  :root{
    --accent:#21a04a;
    --accent-dark:#0f7b34;
    --danger:#d93025;
    --ink:#1e2d25;
    --muted:#6e8a7b;
    --line:#e8efe9;
    --bg:#f9fcfa;
  }

  body{
    font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
    background:var(--bg);
  }

  .page-wrap{
    max-width:1100px;
    margin:22px auto 70px;
    padding:0 16px;
  }

  .title{
    text-align:center;
    font-weight:600;
    color:var(--ink);
    margin-bottom:14px;
  }
  .title span{ color:var(--accent); }

  /* Filter bar */
  .search-wrap{
    display:flex;
    justify-content:center;
    margin:8px 0 18px;
  }
  .search{
    display:inline-flex;          /* sakto lang sa laman */
    align-items:center;
    gap:10px;
    border:1px solid var(--line);
    background:#fff;
    border-radius:20px;
    padding:8px 14px;
    box-shadow:0 6px 24px rgba(0,0,0,.05);
  }
  .search select{
    border:none;
    outline:none;
    background:transparent;
    font-size:14px;
    color:var(--ink);
  }

  /* Card tables */
  .card{
    background:#fff;
    border:1px solid var(--line);
    border-radius:14px;
    box-shadow:0 12px 28px rgba(0,0,0,.07);
    padding:12px 12px 6px;
    margin-bottom:18px;
    overflow-x:auto;
  }

  table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    min-width:900px;
  }
  thead th{
    font-weight:600;
    font-size:12px;
    color:#2c3a33;
    border-bottom:1px solid var(--line);
    padding:10px 8px;
    white-space:nowrap;
  }
  tbody td{
    border-bottom:1px solid var(--line);
    font-size:13px;
    padding:10px 8px;
    vertical-align:top;
  }

  .link-green{
    color:var(--accent);
    font-weight:700;
    cursor:pointer;
    text-transform:uppercase;
    font-size:12px;
    background:none;
    border:none;
    padding:0;
  }
  .link-green:hover{
    color:var(--accent-dark);
    text-decoration:underline;
  }

  .link-red{
    color:var(--danger);
    font-weight:700;
    cursor:pointer;
    text-transform:uppercase;
    font-size:12px;
    background:none;
    border:none;
    padding:0;
  }
  .link-red:hover{
    text-decoration:underline;
  }

  .cta{
    display:flex;
    justify-content:center;
    margin-top:14px;
  }
  .btn-main{
    min-width:220px;
    border:none;
    color:#fff;
    background:var(--accent);
    padding:11px 18px;
    border-radius:10px;
    font-weight:600;
    box-shadow:0 10px 18px rgba(33,160,74,.18);
  }
  .btn-main:hover{ background:var(--accent-dark); }

  .subhead{
    font-weight:600;
    color:#2c3a33;
    margin:8px 0 10px;
  }

  @media (max-width: 900px){
    .page-wrap{
      margin:18px auto 56px;
      padding:0 12px;
    }
  }

  @media (max-width: 768px){
    .title{
      font-size:18px;
    }
    .search{
      padding:8px 10px;
      box-shadow:0 4px 14px rgba(0,0,0,.04);
    }
    thead th,
    tbody td{
      font-size:12px;
      padding:8px 6px;
    }
  }

  @media (max-width: 480px){
    .title{
      font-size:16px;
    }
    .btn-main{
      width:100%;
      min-width:0;
    }
  }
</style>

<div class="page-wrap">
  <h3 class="title">Attendance</h3>

  <!-- Grade & Section filters -->
  <div class="search-wrap">
    <div class="search">
      <select id="gradeFilter" onchange="filterByCourse()">
        <option value="">Grade ▾</option>
        <?php for ($g=1; $g<=12; $g++): ?>
          <option value="<?= $g ?>">Grade <?= $g ?></option>
        <?php endfor; ?>
      </select>

      <select id="sectionFilter" onchange="filterByCourse()">
        <option value="">Section ▾</option>
        <?php for ($s=1; $s<=12; $s++): ?>
          <option value="<?= $s ?>">Section <?= $s ?></option>
        <?php endfor; ?>
      </select>
    </div>
  </div>

  <!-- Students table -->
  <div class="card">
    <table>
      <thead>
        <tr>
          <th>Enrollment No.</th>
          <th>Name</th>
          <th>Address</th>
          <th>Gender</th>
          <th>Grade and Section</th>
          <th>Date Of Birth</th>
          <th>Contact</th>
          <th>Email</th>
          <th>Guardian Name</th>
          <th>Emergency Contact</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="studentTable">
        <?php
          $result = mysqli_query($connect, "SELECT * FROM studenttable ORDER BY ENo ASC");
          while ($row = mysqli_fetch_assoc($result)):
            $full = htmlspecialchars($row['FName'].' '.$row['LName']);
        ?>
        <tr id="row<?= (int)$row['ENo'] ?>">
          <td><?= (int)$row['ENo'] ?></td>
          <td><?= $full ?></td>
          <td><?= htmlspecialchars($row['Addrs']) ?></td>
          <td><?= htmlspecialchars($row['Gender']) ?></td>
          <td><?= htmlspecialchars($row['Course']) ?></td>
          <td><?= htmlspecialchars($row['DOB']) ?></td>
          <td><?= htmlspecialchars($row['PhNo']) ?></td>
          <td><?= htmlspecialchars($row['Eid']) ?></td>
          <td><?= htmlspecialchars($row['FaName']) ?></td>
          <td><?= htmlspecialchars($row['EmergencyContact']) ?></td>
          <td><button class="link-green" onclick="markPresent(this)">Present</button></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Marked Present -->
  <div class="subhead">Marked Present</div>
  <div class="card">
    <table>
      <thead>
        <tr>
          <th>Student No.</th>
          <th>Name</th>
          <th>Grade and Section</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="presentBody"></tbody>
    </table>
  </div>

  <div class="cta">
    <button onclick="generatePDF()" class="btn-main">Generate PDF</button>
  </div>
</div>

<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
function markPresent(btn){
  const row = btn.closest('tr');
  const tds = row.querySelectorAll('td');

  const data = {
    eno: tds[0].innerText.trim(),
    name: tds[1].innerText.trim(),
    address: tds[2].innerText.trim(),
    gender: tds[3].innerText.trim(),
    course: tds[4].innerText.trim(),
    dob: tds[5].innerText.trim(),
    phone: tds[6].innerText.trim(),
    email: tds[7].innerText.trim(),
    guardian: tds[8].innerText.trim(),
    emergency: tds[9].innerText.trim()
  };

  const body = document.getElementById('presentBody');
  const tr = document.createElement('tr');
  tr.dataset.original = JSON.stringify(data);
  tr.innerHTML = `
    <td>${data.eno}</td>
    <td>${data.name}</td>
    <td>${data.course}</td>
    <td>${data.email}</td>
    <td><button class="link-red" onclick="cancelPresent(this)">Cancel</button></td>
  `;
  body.appendChild(tr);
  row.remove();
}

function cancelPresent(btn){
  const tr = btn.closest('tr');
  const d  = JSON.parse(tr.dataset.original);

  const main = document.getElementById('studentTable');
  const newRow = document.createElement('tr');
  newRow.id = 'row' + d.eno;
  newRow.innerHTML = `
    <td>${d.eno}</td>
    <td>${d.name}</td>
    <td>${d.address}</td>
    <td>${d.gender}</td>
    <td>${d.course}</td>
    <td>${d.dob}</td>
    <td>${d.phone}</td>
    <td>${d.email}</td>
    <td>${d.guardian}</td>
    <td>${d.emergency}</td>
    <td><button class="link-green" onclick="markPresent(this)">Present</button></td>
  `;
  main.appendChild(newRow);
  tr.remove();
}

function filterByCourse(){
  const grade   = document.getElementById('gradeFilter').value;
  const section = document.getElementById('sectionFilter').value;
  const rows = document.querySelectorAll('#studentTable tr');

  rows.forEach(r => {
    const courseText = (r.children[4]?.innerText || '').toLowerCase();
    let show = true;

    if (grade) {
      const gStr = 'grade ' + String(grade).toLowerCase();
      if (!courseText.includes(gStr)) show = false;
    }
    if (section) {
      const sStr = 'section ' + String(section).toLowerCase();
      if (!courseText.includes(sStr)) show = false;
    }

    r.style.display = show ? '' : 'none';
  });
}

function generatePDF(){
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  const facultyFID  = <?= json_encode($facultyFID) ?>;
  const facultyName = <?= json_encode($facultyName) ?>;
  const now = new Date().toLocaleString();

  doc.setFontSize(14);
  doc.text("Attendance Report", 14, 16);
  doc.setFontSize(10);
  doc.text(`Generated by: ${facultyName} (FID: ${facultyFID})`, 14, 23);
  doc.text(`Date & Time: ${now}`, 14, 29);

  const body = [];
  document.querySelectorAll('#presentBody tr').forEach(tr=>{
    const t = tr.querySelectorAll('td');
    body.push([t[0].innerText, t[1].innerText, t[2].innerText, t[3].innerText]);
  });

  doc.autoTable({
    head:[['ENo','Name','Course','Email']],
    body,
    startY: 36,
    styles:{ fontSize:10 },
    headStyles:{ fillColor:[33,160,74] }
  });

  doc.save('Attendance_Report.pdf');
}
</script>

<?php include('allfoot.php'); ?>
