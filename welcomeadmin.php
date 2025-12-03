<?php
session_start();

if ($_SESSION["umail"] == "" || $_SESSION["umail"] == NULL) {
    header('Location:AdminLogin.php');
    exit();
}
$userid = $_SESSION["umail"];
?>
<?php include('adminhead.php'); ?>

<style>
    body {
        background-color: #ffffff;
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-container {
        text-align: center;
        margin-top: 50px;
    }

    .dashboard-header {
        margin-bottom: 40px;
    }

    .dashboard-header h3 {
        font-weight: 600;
        color: #222;
    }

    .dashboard-header span {
        color: #2e7d32;
        font-weight: 600;
    }

    /* GRID CONTAINER */
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
        justify-items: center;
        max-width: 900px;
        margin: 0 auto;
    }

    /* CARD STYLE */
    .card {
        position: relative;
        background: linear-gradient(135deg, #d7f9d0, #a1e09a);
        border-radius: 12px;
        text-align: center;
        padding: 25px 15px;
        width: 220px;
        height: 120px;
        color: #0b3d0b;
        font-weight: 500;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }

    .card::before {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 60px;
        height: 60px;
        background: #004d25;
        border-bottom-left-radius: 80%;
        transition: 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .card:hover::before {
        background: #006b3c;
    }

    .card i {
        font-size: 28px;
        margin-bottom: 10px;
        color: #0b3d0b;
    }

    .card h5 {
        font-size: 16px;
        margin: 0;
        color: #0b3d0b;
    }

    .card.logout {
        background: linear-gradient(135deg, #ffb3b3, #ff6666);
        color: white;
    }

    .card.logout::before {
        background: #b71c1c;
    }

    .card.logout h5, .card.logout i {
        color: white;
    }

    .ground-bar {
        background-image: url('ground-texture.png');
        height: 40px;
        margin-top: 50px;
    }

    a {
        text-decoration: none;
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h3>Welcome Admin: <span><?php echo $userid; ?></span></h3>
    </div>

    <div class="card-grid">
        <a href="studentdetails" class="card">
            <i class="fa fa-graduation-cap"></i>
            <h5>Student Details</h5>
        </a>

        <a href="facultydetails" class="card">
            <i class="fa fa-users"></i>
            <h5>Faculty Details</h5>
        </a>

        <a href="makeannouncement" class="card">
            <i class="fa fa-bullhorn"></i>
            <h5>Make Announcement</h5>
        </a>

        <a href="logoutadmin" class="card logout">
            <i class="fa fa-power-off"></i>
            <h5>Logout</h5>
        </a>
    </div>

    <div class="ground-bar"></div>
</div>

<?php include('allfoot.php'); ?>
