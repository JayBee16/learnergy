<?php
session_start();

// Ensure that the student is logged in
if (empty($_SESSION["sidx"])) {
    header('Location:studentlogin');
    exit();
}

$userid    = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$sEno      = $_SESSION["seno"];
$userlname = $_SESSION["lname"];

include('database.php');

/* ================================
   LOAD EQUIPPED BORDER (CSS CLASS)
   AND MAP TO FRAME IMAGE
   ================================ */
$equippedBorderClass = "";
$frameImage = "";

if (!empty($sEno)) {
    $sEnoEsc = mysqli_real_escape_string($connect, $sEno);

    $sqlBorder = "
        SELECT r.css_class
        FROM cerebral_student_rewards sr
        JOIN cerebral_rewards r ON r.id = sr.reward_id
        WHERE sr.eno = '$sEnoEsc'
          AND sr.status = 'equipped'
          AND r.type = 'border'
        ORDER BY sr.id DESC
        LIMIT 1
    ";

    $res = mysqli_query($connect, $sqlBorder);
    if ($row = mysqli_fetch_assoc($res)) {
        $equippedBorderClass = $row['css_class']; // ex: border-gold, border-emerald, etc.

        // Piliin kung anong frame image gagamitin
        if ($equippedBorderClass === 'border-sapphire') {
            $frameImage = 'images/sapphireframe2.gif';
        } elseif ($equippedBorderClass === 'border-emerald') {
            $frameImage = 'images/emeraldframe2.gif';
        } elseif ($equippedBorderClass === 'border-gold') {
            $frameImage = 'images/goldframe2.gif';
        } elseif ($equippedBorderClass === 'border-phoenix') {
            $frameImage = 'images/phoenixframe2.gif';
        }
    }
}
?>
<?php include('studenthead.php'); ?>

<style>
body {
    background-color: #ffffff;
    font-family: 'Poppins', sans-serif;
    position: relative;
    min-height: 100vh;
    overflow-x: hidden;
}

/* =======================================================
   IMAGE-BASED FULL FRAME BORDER (CERTIFICATE STYLE)
   ======================================================= */
.full-frame-border {
    position: fixed;
    top: 80px;      /* baba ng header */
    bottom: 50px;   /* taas ng footer */
    left: 0;
    right: 0;
    pointer-events: none;   /* para di ma-block ang clicks sa loob */
    z-index: 1;             /* nasa likod ng content pero nasa ibabaw ng background */
    background-repeat: no-repeat;
    background-position: center;
    background-size: 100% 100%;   /* sakop buong area */
}

/* =====================================
   DASHBOARD CONTENT
   ===================================== */
.dashboard-outer {
    position: relative;
    z-index: 2; /* nasa ibabaw ng frame */
}

.dashboard-container {
    text-align: center;
    margin-top: 50px;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
    padding: 24px 16px 40px;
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
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 30px;
    justify-items: center;
    max-width: 1100px;
    margin: 0 auto;
}

/* CARD STYLE */
.card {
    position: relative;
    background: linear-gradient(135deg, #d7f9d0, #a1e09a);
    border-radius: 12px;
    text-align: center;
    padding: 25px 15px;
    width: 100%;
    max-width: 220px;
    height: 120px;
    color: #0b3d0b;
    font-weight: 500;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    overflow: hidden;
}

/* DARK GREEN CORNER ACCENT */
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

/* Hover effects */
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

/* Logout card with red accent */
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

a {
    text-decoration: none;
}

/* Responsive tweaks */
@media (max-width: 992px) {
    .card-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
@media (max-width: 768px) {
    .card-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 480px) {
    .card-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php if (!empty($frameImage)): ?>
    <!-- IMAGE FRAME SA BABA NG HEADER, TAAS NG FOOTER, SAGAD LEFT/RIGHT -->
    <div class="full-frame-border"
         style="background-image:url('<?php echo htmlspecialchars($frameImage); ?>');">
    </div>
<?php endif; ?>

<div class="dashboard-outer">
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h3 style="color:white;">Welcome Student: <span><?php echo htmlspecialchars($userfname . " " . $userlname); ?></span></h3>
        </div>

        <div class="card-grid">
            <a href="mydetailsstudent.php?myds=<?php echo $userid; ?>" class="card">
                <i class="fa fa-user"></i>
                <h5>My Profile</h5>
            </a>

            <a href="takeassessment.php?seno=<?php echo $sEno; ?>" class="card">
                <i class="fa fa-pencil-square"></i>
                <h5>Take Assessment</h5>
            </a>

            <a href="viewresult.php?seno=<?php echo $sEno; ?>" class="card">
                <i class="fa fa-file"></i>
                <h5>View Results</h5>
            </a>

            <a href="askquery.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-question"></i>
                <h5>Ask Query</h5>
            </a>

            <a href="viewquery.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-question-circle"></i>
                <h5>My Queries</h5>
            </a>

            <a href="announcement.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-bullhorn"></i>
                <h5>Announcements</h5>
            </a>

            <a href="viewvideos.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-video-camera"></i>
                <h5>E-Learn Videos</h5>
            </a>

            <a href="cerebralshowdown_student.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-trophy"></i>
                <h5>Cerebral Showdown</h5>
            </a>

            <a href="studentnotes.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-sticky-note"></i>
                <h5>My Notes</h5>
            </a>

            <a href="games_elem.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-gamepad"></i>
                <h5>Games — Elementary</h5>
            </a>

            <a href="games_jhs.php?eid=<?php echo $userid; ?>" class="card">
                <i class="fa fa-gamepad"></i>
                <h5>Games — JHS</h5>
            </a>

            <a href="logoutstudent" class="card logout">
                <i class="fa fa-power-off"></i>
                <h5>Logout</h5>
            </a>
        </div>
    </div>
</div>

<?php include('allfoot.php'); ?>
