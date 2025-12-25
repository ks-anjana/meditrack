<?php
session_start();
require '../db/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

/* ================= HEALTH TIPS (sent by admin) ================= */
$tips = [];
$sqlTips = "
    SELECT ht.tip, ut.created_at
    FROM user_tips ut
    INNER JOIN health_tips ht ON ut.tip_id = ht.id
    ORDER BY ut.created_at DESC
";
$stmt = $conn->prepare($sqlTips);
$stmt->execute();
$resTips = $stmt->get_result();
while ($row = $resTips->fetch_assoc()) {
    $tips[] = $row;
}
$stmt->close();

/* ================= PROMOTIONS (sent by admin) ================= */
$promoSql = "
    SELECT a.title, a.description, a.website_link
    FROM user_ads ua
    INNER JOIN ads a ON ua.ad_id = a.id
    ORDER BY ua.sent_at DESC
";
$promo = $conn->query($promoSql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - MediTrack</title>

    <!-- Styles -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>🏥 MediTrack</h1>
    <div>
        <strong><?php echo htmlspecialchars($user_name); ?></strong>
        <a href="../auth/logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">

    <!-- WELCOME -->
    <div class="welcome-section">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
        <p>Your health companion dashboard</p>
    </div>

    <!-- MAIN CARDS -->
    <div class="cards-container">
        <div class="card">
            <h3>💊 Medicine Scheduler</h3>
            <a href="medicine.php" class="card-btn">Open</a>
        </div>

        <div class="card">
            <h3>📅 Appointment Tracker</h3>
            <a href="appointment.php" class="card-btn">Open</a>
        </div>

        <div class="card">
            <h3>📄 Prescription Upload</h3>
            <a href="prescription.php" class="card-btn">Open</a>
        </div>
    </div>

    <!-- HEALTH TIPS -->
    <div class="health-tips-section">
        <h3>💡 Health Tips from Admin</h3>

        <?php if (!empty($tips)): ?>
            <div class="tips-grid">
                <?php foreach ($tips as $tip): ?>
                    <div class="tip-card">
                        <p><?php echo htmlspecialchars($tip['tip']); ?></p>
                        <div class="tip-date">
                            <?php echo date("d M Y", strtotime($tip['created_at'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-tips">No health tips available right now.</div>
        <?php endif; ?>
    </div>

    <!-- PROMOTIONS -->
    <div class="health-tips-section">
        <h3>📢 Promotions</h3>

        <?php if ($promo && $promo->num_rows > 0): ?>
            <div class="tips-grid">
                <?php while ($p = $promo->fetch_assoc()): ?>
                    <a href="<?php echo htmlspecialchars($p['website_link']); ?>" target="_blank"
                       style="text-decoration:none;color:inherit;">
                        <div class="tip-card">
                            <h4>🏥 Official Promotion</h4>
                            <strong><?php echo htmlspecialchars($p['title']); ?></strong>
                            <p><?php echo htmlspecialchars($p['description']); ?></p>
                            <span style="color:#667eea;font-weight:600;">Visit Website →</span>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-tips">No promotions available.</div>
        <?php endif; ?>
    </div>
    <form action="delete_account.php" method="post"
      onsubmit="return confirm('Are you sure? Your account and all data will be permanently deleted!');">
    <button type="submit" class="delete-btn" style="margin-top:20px;">
        ❌ Delete My Account
    </button>
</form>

</div>
</body>
</html>