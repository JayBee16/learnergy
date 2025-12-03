<?php
session_start();

// Ensure that the student is logged in
if (empty($_SESSION["sidx"])) {
    header('Location: studentlogin');
    exit();
}

$eid      = $_SESSION["sidx"];
$fname    = $_SESSION["fname"];
$lname    = $_SESSION["lname"];
$studentName = $fname . ' ' . $lname;

// ENo galing session (seno)
$eno = isset($_SESSION["seno"]) ? $_SESSION["seno"] : '';

require 'database.php';

$message = "";

/* ==========================================================
   SAFETY: Kung sakaling walang seno sa session, kunin via DB
   ========================================================== */
if ($eno === '' || $eno === null) {
    $eidEsc = mysqli_real_escape_string($connect, $eid);
    $qEno = mysqli_query(
        $connect,
        "SELECT ENo FROM studenttable WHERE Eid = '$eidEsc' LIMIT 1"
    );
    if ($rEno = mysqli_fetch_assoc($qEno)) {
        $eno = $rEno['ENo'];
        $_SESSION["seno"] = $eno; // i-sync na rin sa session
    }
}

/* ==========================================================
   FETCH CURRENT POINTS + RANK (from cerebral_points)
   ========================================================== */
$points = 0;
$rank   = "Unranked";
$rankIcon = "";

if (!empty($eno)) {
    $enoEsc = mysqli_real_escape_string($connect, $eno);
    $qPts = mysqli_query(
        $connect,
        "SELECT points, rank FROM cerebral_points WHERE eno = '$enoEsc' LIMIT 1"
    );
    if ($rPts = mysqli_fetch_assoc($qPts)) {
        $points = (int)$rPts['points'];
        $rank   = $rPts['rank'];

        $badgeFile = strtolower(str_replace(' ', '_', $rank));
        $rankIcon  = "rank_badges/{$badgeFile}.png";
        if (!file_exists($rankIcon)) {
            $rankIcon = "rank_badges/default.png";
        }
    }
}

/* ==========================================================
   HANDLE CLAIM REWARD
   - REQUIRE lang points >= cost
   - HINDI NA BINABAWAS ANG POINTS
   ========================================================== */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['claim_reward_id']) && !empty($eno)) {
    $claimId = (int) $_POST['claim_reward_id'];

    // Kunin reward info
    $sqlReward = "SELECT id, name, cost, type FROM cerebral_rewards WHERE id = $claimId LIMIT 1";
    $resR = mysqli_query($connect, $sqlReward);

    if ($reward = mysqli_fetch_assoc($resR)) {
        $cost  = (int)$reward['cost'];
        $rName = $reward['name'];

        // Reload latest points
        $enoEsc = mysqli_real_escape_string($connect, $eno);
        $qPts2 = mysqli_query(
            $connect,
            "SELECT points FROM cerebral_points WHERE eno = '$enoEsc' LIMIT 1"
        );
        $curPts = 0;
        if ($rPts2 = mysqli_fetch_assoc($qPts2)) {
            $curPts = (int)$rPts2['points'];
        }

        // Kulang pa points → hindi pa pwede i-claim
        if ($curPts < $cost) {
            $message = "You need at least $cost points to unlock \"$rName\".";
        } else {
            // Check kung owned na
            $qOwned = mysqli_query(
                $connect,
                "SELECT id FROM cerebral_student_rewards 
                 WHERE eno = '$enoEsc' AND reward_id = $claimId LIMIT 1"
            );
            if (mysqli_fetch_assoc($qOwned)) {
                $message = "You already own \"$rName\".";
            } else {
                // Insert owned reward (NO POINT DEDUCTION, NO acquired_at column)
                $sqlInsert = "
                    INSERT INTO cerebral_student_rewards (eno, reward_id, status)
                    VALUES ('$enoEsc', $claimId, 'owned')
                ";
                if (mysqli_query($connect, $sqlInsert)) {
                    $message = "You successfully unlocked \"$rName\".";
                    // $points hindi binabago; reward lang, hindi consumption
                } else {
                    $message = "Failed to claim reward: " . mysqli_error($connect);
                }
            }
        }
    } else {
        $message = "Reward not found.";
    }
}

/* ==========================================================
   HANDLE EQUIP REWARD (borders, etc.)
   ========================================================== */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['equip_reward_id']) && !empty($eno)) {
    $equipId = (int) $_POST['equip_reward_id'];
    $enoEsc  = mysqli_real_escape_string($connect, $eno);

    // Kuhanin type ng reward
    $qType = mysqli_query(
        $connect,
        "SELECT id, name, type FROM cerebral_rewards WHERE id = $equipId LIMIT 1"
    );
    if ($rType = mysqli_fetch_assoc($qType)) {
        $type  = $rType['type'];
        $rName = $rType['name'];

        // Kung border, unequip muna lahat ng border ng STUDENT na ito
        if ($type === 'border') {
            $sqlClear = "
                UPDATE cerebral_student_rewards sr
                JOIN cerebral_rewards r ON r.id = sr.reward_id
                SET sr.status = 'owned'
                WHERE sr.eno = '$enoEsc' AND r.type = 'border'
            ";
            mysqli_query($connect, $sqlClear);
        }

        // Equip this one (dapat owned na)
        $sqlEquip = "
            UPDATE cerebral_student_rewards
            SET status = 'equipped'
            WHERE eno = '$enoEsc' AND reward_id = $equipId
            LIMIT 1
        ";
        if (mysqli_query($connect, $sqlEquip)) {
            $message = "\"$rName\" is now equipped.";
        } else {
            $message = "Failed to equip reward: " . mysqli_error($connect);
        }
    } else {
        $message = "Reward not found.";
    }
}

/* ==========================================================
   FETCH ALL REWARDS + OWN/ EQUIPPED STATUS
   ========================================================== */
$rewards = [];
if (!empty($eno)) {
    $enoEsc = mysqli_real_escape_string($connect, $eno);
    $sqlAll = "
        SELECT 
            r.id,
            r.name,
            r.cost,
            r.type,
            r.css_class,
            sr.status AS sr_status
        FROM cerebral_rewards r
        LEFT JOIN cerebral_student_rewards sr
          ON sr.reward_id = r.id AND sr.eno = '$enoEsc'
        ORDER BY r.type, r.cost ASC, r.id ASC
    ";
    $resAll = mysqli_query($connect, $sqlAll);
    while ($row = mysqli_fetch_assoc($resAll)) {
        $rewards[] = $row;
    }
}

include('studenthead.php');
?>

<style>
:root{
    --green:#22c55e;
    --green-700:#15803d;
    --muted:#6b7280;
    --border:#e5e7eb;
    --bg:#0b1020;
}
body{
    background:#020617;
    font-family:'Poppins',sans-serif;
}
.wrap{
    max-width:980px;
    margin:24px auto 56px;
    padding:0 16px;
}

/* Rank header */
.rank-card{
    display:flex;
    align-items:center;
    gap:16px;
    padding:14px 18px;
    border-radius:14px;
    background:radial-gradient(circle at top,#0f172a,#020617);
    border:1px solid rgba(148,163,184,.4);
    margin-bottom:20px;
    color:#e5e7eb;
}
.rank-badge{
    width:70px; height:70px; object-fit:contain; flex:0 0 70px;
}
.rank-info{ flex:1; }
.rank-info .name{ font-weight:700; font-size:18px; }
.rank-info .points{ font-weight:600; color:#bbf7d0; }
.rank-info .rank{ font-weight:600; color:#facc15; }

/* message */
.alert{
    border-radius:10px;
    padding:10px 12px;
    margin-bottom:16px;
    font-size:14px;
}
.alert-info{
    background:#0f172a;
    color:#e5e7eb;
    border:1px solid rgba(148,163,184,.5);
}

/* rewards grid */
.section-title{
    color:#e5e7eb;
    font-weight:700;
    margin:8px 0 10px;
}
.rewards-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:16px;
}

/* single card */
.reward-card{
    position:relative;
    border-radius:18px;
    padding:14px 14px 12px;
    background:linear-gradient(145deg,#020617,#020617);
    border:1px solid rgba(148,163,184,.35);
    color:#e5e7eb;
    display:flex;
    flex-direction:column;
    gap:6px;
    overflow:hidden;
}
.reward-card.border-type{
    background:radial-gradient(circle at top,#0b1120,#020617);
}
.reward-name{
    font-weight:700;
    font-size:15px;
}
.reward-meta{
    font-size:12px;
    color:#9ca3af;
}
.cost-badge{
    align-self:flex-start;
    padding:3px 8px;
    border-radius:999px;
    background:rgba(34,197,94,.1);
    border:1px solid rgba(34,197,94,.4);
    font-size:11px;
    color:#bbf7d0;
}
.reward-actions{
    display:flex;
    gap:8px;
    margin-top:8px;
}
.btn{
    flex:1;
    height:32px;
    border-radius:999px;
    border:none;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
}
.btn-claim{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#04110a;
}
.btn-claim:disabled{
    opacity:.4;
    cursor:default;
}
.btn-equip{
    background:rgba(15,23,42,0.9);
    border:1px solid rgba(148,163,184,.6);
    color:#e5e7eb;
}
.btn-equip:disabled{
    opacity:.4;
    cursor:default;
}
.status-pill{
    padding:4px 9px;
    border-radius:999px;
    font-size:11px;
    border:1px solid rgba(148,163,184,.6);
    color:#e5e7eb;
}
.status-owned{
    border-color:#22c55e;
    color:#bbf7d0;
}
.status-equipped{
    border-color:#facc15;
    color:#facc15;
}

/* small preview for border frames (optional) */
.border-preview{
    margin-top:4px;
    height:36px;
    border-radius:10px;
    position:relative;
    background:#020617;
}
.border-preview-inner{
    position:absolute;
    inset:4px;
    border-radius:8px;
    background:#020617;
}

/* existing previews */
.preview-gold::before,
.preview-emerald::before,
.preview-sapphire::before,
.preview-phoenix::before{
    content:"";
    position:absolute;
    inset:0;
    background-position:center;
    background-repeat:no-repeat;
    background-size:100% 100%;
    opacity:.9;
}

/* per-border images */
.preview-gold::before{
    background-image:url('images/goldframe2.gif');
}
.preview-emerald::before{
    background-image:url('images/emeraldframe2.gif');
}
.preview-sapphire::before{
    background-image:url('images/sapphireframe2.gif');
}
.preview-phoenix::before{
    background-image:url('images/phoenixframe2.gif');
}

/* responsive */
@media(max-width:600px){
    .rank-card{
        flex-direction:row;
    }
}
</style>

<div class="wrap">
    <!-- Rank Header -->
    <div class="rank-card">
        <img class="rank-badge" src="<?php echo htmlspecialchars($rankIcon ?: 'rank_badges/default.png'); ?>" alt="Rank badge">
        <div class="rank-info">
            <div class="name"><?php echo htmlspecialchars($studentName); ?></div>
            <div class="points">Cerebral Points: <?php echo (int)$points; ?></div>
            <div class="rank">Rank: <?php echo htmlspecialchars($rank); ?></div>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <h4 class="section-title">🎁 Rewards</h4>

    <?php if (empty($rewards)): ?>
        <div class="alert alert-info">No rewards configured yet.</div>
    <?php else: ?>
        <div class="rewards-grid">
            <?php foreach ($rewards as $rw): 
                $rid      = (int)$rw['id'];
                $rName    = $rw['name'];
                $rCost    = (int)$rw['cost'];
                $rType    = $rw['type'];      // e.g. 'border'
                $rStatus  = $rw['sr_status']; // null / owned / equipped
                $cssClass = $rw['css_class'];

                $isOwned    = ($rStatus === 'owned' || $rStatus === 'equipped');
                $isEquipped = ($rStatus === 'equipped');

                $isBorder   = ($rType === 'border');

                // choose preview class
                $previewClass = '';
                if ($cssClass === 'border-gold') {
                    $previewClass = 'preview-gold';
                } elseif ($cssClass === 'border-emerald') {
                    $previewClass = 'preview-emerald';
                } elseif ($cssClass === 'border-sapphire') {
                    $previewClass = 'preview-sapphire';
                } elseif ($cssClass === 'border-phoenix') {
                    $previewClass = 'preview-phoenix';
                }
            ?>
                <div class="reward-card <?php echo $isBorder ? 'border-type' : ''; ?>">
                    <div class="reward-name">
                        <?php echo htmlspecialchars($rName); ?>
                    </div>
                    <div class="reward-meta">
                        Type: <?php echo htmlspecialchars(ucfirst($rType)); ?>
                    </div>

                    <span class="cost-badge">
                        Cost: <?php echo $rCost; ?> pts
                    </span>

                    <?php if ($isBorder): ?>
                        <div class="border-preview">
                            <div class="border-preview-inner <?php echo $previewClass; ?>"></div>
                        </div>
                    <?php endif; ?>

                    <div class="reward-actions">
                        <?php if (!$isOwned): ?>
                            <!-- CLAIM button -->
                            <form method="post" style="flex:1;">
                                <input type="hidden" name="claim_reward_id" value="<?php echo $rid; ?>">
                                <button 
                                    type="submit" 
                                    class="btn btn-claim"
                                    <?php echo ($points < $rCost) ? 'disabled' : ''; ?>
                                >
                                    Claim
                                </button>
                            </form>
                        <?php else: ?>
                            <!-- OWNED / EQUIPPED status -->
                            <div class="status-pill <?php echo $isEquipped ? 'status-equipped' : 'status-owned'; ?>">
                                <?php echo $isEquipped ? 'Equipped' : 'Owned'; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($isOwned): ?>
                            <!-- EQUIP button -->
                            <form method="post" style="flex:1;">
                                <input type="hidden" name="equip_reward_id" value="<?php echo $rid; ?>">
                                <button 
                                    type="submit" 
                                    class="btn btn-equip"
                                    <?php echo $isEquipped ? 'disabled' : ''; ?>
                                >
                                    <?php echo $isEquipped ? 'Equipped' : 'Equip'; ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include('allfoot.php'); ?>
