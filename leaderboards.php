<?php
session_start();
include("database.php");

if (empty($_SESSION["fidx"])) {
  header("Location: facultylogin");
  exit();
}

$fname = $_SESSION["fname"];

// Pull leaderboard rows (highest points first, earlier award time wins ties)
$sql = "
  SELECT cp.eno, cp.name, cp.points, cp.rank
  FROM cerebral_points cp
  ORDER BY cp.points DESC, cp.awarded_on ASC
";
$res = mysqli_query($connect, $sql);

include('fhead.php');
?>
<style>
  :root{
    --green:#22a047;
    --ink:#111418;
    --line:#e7ece9;
  }
  .wrap {max-width: 980px; margin: 24px auto 56px;}
  .title {text-align:center; font-weight:700; color:var(--ink); margin: 0 0 18px;}
  .title span{color:var(--green)}
  .tbl {
    width:100%; border-collapse:collapse; table-layout:fixed;
    border:1px solid var(--line);
  }
  .tbl thead th{
    font-size:12px; letter-spacing:.02em; color:#4b5b53;
    border-bottom:1px solid var(--line);
    padding:10px 12px; background:#fafcfb;
  }
  .tbl td{
    border-bottom:1px solid var(--line);
    padding:12px 12px; font-size:12.5px; vertical-align:middle;
  }
  .tbl tr:last-child td{border-bottom:none}
  .col-idx{width:70px; text-align:center; font-weight:800;}
  .col-no{width:160px; text-align:center;}
  .col-name{padding-left:16px;}
  .col-pts{width:140px; text-align:right; font-variant-numeric:tabular-nums; font-weight:700;}
  .col-rank{width:180px; text-align:center; font-weight:800;}
  .welcome {position:relative; top:-6px; left:4px; color:var(--green); font-weight:700;}
  .name {display:block; margin-top:-4px; margin-left:4px; color:var(--green)}
  @media (max-width: 640px){
    .col-no{width:120px}
    .col-pts{width:110px}
    .col-rank{width:150px}
  }
</style>

<div class="container wrap">
  <h3 class="title">Cerebral Showdown <span>Leaderboards</span></h3>

  <?php if ($res && mysqli_num_rows($res) > 0): ?>
    <table class="tbl">
      <thead>
        <tr>
          <th class="col-idx">#</th>
          <th class="col-no">Student No.</th>
          <th class="col-name">Student Name.</th>
          <th class="col-pts">Points</th>
          <th class="col-rank">Rank</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($row=mysqli_fetch_assoc($res)): ?>
          <tr>
            <td class="col-idx"><?= $i++; ?></td>
            <td class="col-no"><?= htmlspecialchars($row['eno']); ?></td>
            <td class="col-name"><?= htmlspecialchars($row['name']); ?></td>
            <td class="col-pts"><?= (int)$row['points']; ?></td>
            <td class="col-rank"><?= htmlspecialchars($row['rank']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info text-center">No leaderboard data yet.</div>
  <?php endif; ?>
</div>

<?php include('allfoot.php'); ?>
