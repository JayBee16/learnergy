<?php
session_start();
include("database.php");

// Redirect if not logged in as faculty
if (empty($_SESSION["fidx"])) {
    header("Location: facultylogin");
    exit();
}

$userid = $_SESSION["fidx"];
$fname  = $_SESSION["fname"];
?>
<?php include('fhead.php'); ?>

<style>
    :root {
        --green-light: #a8e6cf;
        --green-dark: #0f7b34;
        --green-accent: #22a047;
        --text-dark: #1e2a22;
    }

    body {
        font-family: 'Poppins', system-ui, sans-serif;
        background-color: #ffffff;
    }

    .page-wrap {
        max-width: 960px;
        margin: 40px auto;
        text-align: center;
    }

    h3 {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
    }

    h3 span {
        color: var(--green-accent);
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        justify-items: center;
    }

    .card {
        position: relative;
        background: linear-gradient(to bottom, #d5f2e3, #ffffff);
        border-radius: 16px;
        width: 230px;
        height: 120px;
        padding: 20px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-align: left;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
    }

    .card-icon {
        position: absolute;
        top: 0;
        right: 0;
        background-color: var(--green-dark);
        color: white;
        padding: 8px 10px;
        border-radius: 0 16px 0 50%;
        font-size: 14px;
    }

    .card h4 {
        font-size: 15px;
        margin-top: 10px;
        font-weight: 600;
        color: #111;
    }

    .card p {
        font-size: 13px;
        color: #555;
        margin-top: 4px;
    }

    a {
        text-decoration: none;
    }

    .card:hover h4 {
        color: var(--green-accent);
    }
</style>

<div class="page-wrap">
    <h3>Cerebral <span>Showdown</span></h3>

    <div class="grid">
        <a href="postproblem.php">
            <div class="card">
                <div class="card-icon"><i class="fa fa-plus"></i></div>
                <h4>Post a</h4>
                <p>Problem</p>
            </div>
        </a>

        <a href="viewsubmission.php">
            <div class="card">
                <div class="card-icon"><i class="fa fa-eye"></i></div>
                <h4>View</h4>
                <p>Submission</p>
            </div>
        </a>

        <a href="manageproblem.php">
            <div class="card">
                <div class="card-icon"><i class="fa fa-cog"></i></div>
                <h4>Manage</h4>
                <p>Problem</p>
            </div>
        </a>

        <a href="leaderboards.php">
            <div class="card">
                <div class="card-icon"><i class="fa fa-trophy"></i></div>
                <h4>Leaderboard</h4>
                <p>&nbsp;</p>
            </div>
        </a>
    </div>
</div>

<?php include('allfoot.php'); ?>
