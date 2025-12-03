<?php
session_start();

// Ensure that the student is logged in
if (empty($_SESSION["sidx"])) {
    header('Location: studentlogin');
    exit();
}

$userid    = $_SESSION["sidx"];
$userfname = $_SESSION["fname"];
$userlname = $_SESSION["lname"];

// Elementary games
$games = [
    "kindness_quest (elem)" => [
        "title" => "Kindness Quest",
        "desc"  => "Choose-your-own-adventure game where students earn stars for empathy, respect, and kindness.",
        "icon"  => "fa-heart"
    ],
    "sentence_sensei" => [
        "title" => "Sentence Sensei",
        "desc"  => "Drag-and-drop game to form grammatically correct sentences, enhancing sentence structure understanding.",
        "icon"  => "fa-align-left"
    ],
    "blanko_busters" => [
        "title" => "Blanko Busters",
        "desc"  => "Fill-in-the-blank vocabulary game to select the correct missing word in sentences.",
        "icon"  => "fa-pencil"
    ],
    "lakbay_kasaysayan" => [
        "title" => "Lakbay Kasaysayan",
        "desc"  => "Explore the Philippines map and answer questions about heroes, regions, and cultural symbols.",
        "icon"  => "fa-map"
    ],
    "number_ninja" => [
        "title" => "Number Ninja",
        "desc"  => "Fast-paced math slicing game. Solve 20 problems; every wrong slice costs a life.",
        "icon"  => "fa-calculator"
    ],
    "science_safari" => [
        "title" => "Science Safari",
        "desc"  => "Explore major branches of science with interactive mini-games and tasks.",
        "icon"  => "fa-flask"
    ],
];

// Resolve playable URL
function resolve_game_url($folder)
{
    $candidates = [
        "games/$folder/index.html",
        "$folder/index.html",
    ];
    foreach ($candidates as $rel) {
        if (file_exists("./" . $rel)) {
            return [$rel, true];
        }
    }
    return [$candidates[0], false];
}
?>

<?php include('studenthead.php'); ?>

<style>
    body {
        background-color: #f5f6fa;
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-container {
        max-width: 1200px;
        margin: 20px auto 50px auto;
        padding: 0 15px;
        text-align: center;
    }

    .dashboard-header h3 {
        font-weight: 600;
        color: #222;
        margin-bottom: 35px;
    }

    .dashboard-header span {
        color: #28a745;
        font-weight: 600;
    }

    /* GRID */
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 28px;
        justify-items: center;
    }

    /* GREEN CARDS STYLE */
    .card {
        position: relative;
        background: linear-gradient(135deg, #d7f9d0, #a1e09a);
        border: 1px solid #ddd;
        border-radius: 16px;
        text-align: center;
        padding: 20px;
        color: #0b3d0b;
        min-height: 250px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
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
        font-size: 1.1rem;
        margin-bottom: 8px;
        font-weight: 600;
        color: #0b3d0b;
    }

    .card p {
        font-size: 0.85rem;
        color: #0b3d0b;
        flex-grow: 1;
        line-height: 1.3;
        margin-bottom: 12px;
    }

    .card button {
        width: 100%;
        border-radius: 8px;
        font-weight: 500;
        padding: 10px 0;
        border: none;
    }

    .card .btn-primary {
        background-color: #0b3d0b;
        color: white;
    }

    .card .btn-secondary {
        background-color: #6c757d;
        color: white;
    }

    /* Logout card (red accent) */
    .card.logout {
        background: linear-gradient(135deg, #ffb3b3, #ff6666);
        color: white;
    }

    .card.logout::before {
        background: #b71c1c;
    }

    .card.logout h5,
    .card.logout i {
        color: white;
    }

    a {
        text-decoration: none;
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h3>🎮 Games — Elementary:
            <span><?php echo htmlspecialchars($userfname . " " . $userlname); ?></span>
        </h3>
    </div>

    <div class="card-grid">
        <?php foreach ($games as $folder => $meta): ?>
            <?php list($url, $exists) = resolve_game_url($folder); ?>
            <div class="card">
                <i class="fa <?php echo htmlspecialchars($meta['icon']); ?>"></i>
                <h5><?php echo htmlspecialchars($meta['title']); ?></h5>
                <p><?php echo htmlspecialchars($meta['desc']); ?></p>

                <?php if ($exists): ?>
                    <a href="<?php echo htmlspecialchars($url); ?>" target="_blank">
                        <button class="btn btn-primary">Play</button>
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary" disabled>
                        <i class="fa fa-ban"></i> Unavailable
                    </button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include('allfoot.php'); ?>
