<?php
session_start();

if (empty($_SESSION["sidx"])) {
    header('Location:studentlogin');
    exit();
}

$userid = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$userlname = $_SESSION["lname"];
?>
<?php include('studenthead.php'); ?>

<style>
  :root {
    --green: #1fb85c;
    --green-600: #16a34a;
    --text: #1f2937;
    --muted: #6b7280;
    --border: #e5e7eb;
    --bg: #ffffff;
    --table-bg: #f9fafb;
  }

  body {
    font-family: 'Inter', sans-serif;
  }

  .view-shell {
    max-width: 1100px;
    margin: 32px auto 56px;
    padding: 0 16px;
  }

  .header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
  }

  .welcome {
    font-size: 16px;
    color: var(--text);
    font-weight: 500;
  }

  .welcome .name {
    color: var(--green-600);
    font-weight: 700;
  }

  .title {
    text-align: center;
    flex: 1;
    font-size: 20px;
    font-weight: 700;
    color: var(--text);
  }

  .title .accent {
    color: var(--green-600);
  }

  .search-box {
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .search-input {
    height: 32px;
    border-radius: 8px;
    border: 1px solid var(--border);
    padding: 0 10px;
    font-size: 13px;
  }

  .search-btn {
    background: var(--green);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 6px 14px;
    font-weight: 600;
    cursor: pointer;
  }

  .search-btn:hover {
    background: #17a24f;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    background: var(--bg);
  }

  th {
    background: var(--table-bg);
    font-weight: 600;
    padding: 10px;
    border-bottom: 1px solid var(--border);
    text-align: left;
    color: var(--text);
  }

  td {
    vertical-align: top;
    padding: 12px 10px;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
    line-height: 1.5;
    color: var(--text);
  }

  td p {
    margin: 0 0 4px;
  }

  .answer strong {
    color: var(--text);
  }

  .btn {
    display: inline-block;
    margin-top: 20px;
    padding: 8px 16px;
    border-radius: 8px;
    border: none;
    background: var(--green);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
  }

  .btn:hover {
    background: #17a24f;
  }

  @media (max-width: 760px) {
    table {
      font-size: 13px;
    }
    .header-bar {
      flex-direction: column;
      gap: 6px;
    }
    .title {
      font-size: 18px;
    }
  }
</style>

<div class="view-shell">
  <div class="header-bar">
    <div class="welcome">
      Welcome: <span class="name"><?php echo htmlspecialchars($userfname . " " . $userlname); ?></span>
    </div>

    <div class="title">Query <span class="accent">View</span></div>

    <form class="search-box" method="GET" action="">
      <input type="hidden" name="eid" value="<?php echo htmlspecialchars($_GET['eid'] ?? ''); ?>">
      <input class="search-input" type="text" name="search" placeholder="Search Query">
      <button class="search-btn" type="submit">🔍</button>
    </form>
  </div>

  <?php
  include('database.php');
  $seid = $_GET['eid'] ?? '';
  $search = isset($_GET['search']) ? mysqli_real_escape_string($connect, $_GET['search']) : '';

  if ($seid) {
      $sql = "SELECT * FROM query WHERE Eid='$seid'";
      if (!empty($search)) {
          $sql .= " AND Query LIKE '%$search%'";
      }
      $rs = mysqli_query($connect, $sql);

      echo "<table>";
      echo "<tr>
              <th style='width:40px;'>#</th>
              <th style='width:55%;'>Query</th>
              <th>Answer</th>
            </tr>";

      $count = 1;
      while ($row = mysqli_fetch_assoc($rs)) {
          echo "<tr>";
          echo "<td>{$count}</td>";
          echo "<td><div class='query'>" . nl2br(htmlspecialchars($row['Query'])) . "</div></td>";
          echo "<td class='answer'>" . (!empty($row['Ans']) ? nl2br(htmlspecialchars($row['Ans'])) : "<i>No answer yet</i>") . "</td>";
          echo "</tr>";
          $count++;
      }

      echo "</table>";

      echo '<a href="askquery.php?eid=' . urlencode($seid) . '" class="btn">Ask New Query</a>';
  } else {
      echo "<p>No query data found.</p>";
  }
  ?>
</div>

<?php include('allfoot.php'); ?>
