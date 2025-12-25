<?php
session_start();
require '../db/db.php';

/* ===== AUTH CHECK ===== */
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit;
}

$admin_name = $_SESSION['admin_name'];

/* ===== STATS ===== */
$total_users = 0;
$total_tips  = 0;
$total_ads   = 0;

/* USERS COUNT */
$q1 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='user'");
if ($r = mysqli_fetch_assoc($q1)) {
    $total_users = $r['c'];
}

/* TIPS COUNT */
$q2 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM health_tips");
if ($r = mysqli_fetch_assoc($q2)) {
    $total_tips = $r['c'];
}

/* ADS COUNT */
$q3 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM ads");
if ($r = mysqli_fetch_assoc($q3)) {
    $total_ads = $r['c'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - MediTrack</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f8}
.header{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:#fff;padding:20px 30px;
    display:flex;justify-content:space-between;align-items:center
}
.logout-btn{
    background:#ff5c5c;color:#fff;padding:10px 18px;
    text-decoration:none;border-radius:4px;font-weight:600
}
.container{max-width:1200px;margin:30px auto;padding:0 20px}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;margin-bottom:30px
}
.card{
    background:#fff;padding:25px;border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,.1);
    text-align:center;border-top:4px solid #667eea
}
.card h3{margin:0;color:#555}
.card p{font-size:36px;margin:10px 0;color:#667eea;font-weight:700}

.manage{
    background:#fff;padding:30px;border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,.1)
}
.manage-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px
}
.manage-card{
    background:#f9f9f9;padding:25px;border-left:4px solid #667eea;
    border-radius:6px;text-align:center
}
.manage-card a{
    display:inline-block;margin-top:15px;
    padding:12px 25px;background:#667eea;
    color:#fff;text-decoration:none;border-radius:4px
}
</style>
</head>

<body>

<div class="header">
    <h1>🏥 MediTrack Admin Dashboard</h1>
    <div>
        Welcome <strong><?= htmlspecialchars($admin_name) ?></strong> |
        <a href="../auth/logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">

    <!-- STATS -->
    <div class="cards">
        <div class="card">
            <h3>Total Users</h3>
            <p><?= $total_users ?></p>
        </div>
        <div class="card">
            <h3>Health Tips</h3>
            <p><?= $total_tips ?></p>
        </div>
        <div class="card">
            <h3>Promotions</h3>
            <p><?= $total_ads ?></p>
        </div>
    </div>

    <!-- MANAGEMENT -->
    <div class="manage">
        <h2>Administration Tools</h2>

        <div class="manage-grid">

            <div class="manage-card">
                <h3>💡 Health Tips</h3>
                <p>Add & send health tips to users</p>
                <a href="health_tips.php">Manage Tips</a>
            </div>

            <div class="manage-card">
                <h3>📢 Promotions</h3>
                <p>Send hospital / pharmacy ads</p>
                <a href="ads.php">Manage Ads</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>