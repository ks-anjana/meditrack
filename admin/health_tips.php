<?php
session_start();
require '../db/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit;
}

$message = "";
$message_type = "";

/* ================= DEFAULT TIPS ================= */
$default_tips = [
    "Drink at least 8 glasses of water daily.",
    "Exercise for at least 30 minutes every day.",
    "Eat fruits and vegetables regularly.",
    "Get 7–8 hours of sleep daily.",
    "Reduce stress through meditation or yoga."
];

/* Insert default tips ONLY if table empty */
$check = $conn->query("SELECT COUNT(*) AS c FROM health_tips");
$count = $check->fetch_assoc()['c'];

if ($count == 0) {
    $stmt = $conn->prepare("INSERT INTO health_tips (tip) VALUES (?)");
    foreach ($default_tips as $tip) {
        $stmt->bind_param("s", $tip);
        $stmt->execute();
    }
    $stmt->close();
}

/* ================= SEND TIPS (OVERWRITE LOGIC) ================= */
if (isset($_POST['send_selected']) && !empty($_POST['tip_ids'])) {

    // 1️⃣ Remove previously sent tips
    $conn->query("DELETE FROM user_tips");

    // 2️⃣ Insert newly selected tips
    $stmt = $conn->prepare("INSERT INTO user_tips (tip_id) VALUES (?)");

    foreach ($_POST['tip_ids'] as $tip_id) {
        $stmt->bind_param("i", $tip_id);
        $stmt->execute();
    }
    $stmt->close();

    $message = "New health tips sent to users successfully!";
    $message_type = "success";
}

/* ================= ADD MANUAL TIP + SEND ================= */
if (isset($_POST['add_tip'])) {
    $tip = trim($_POST['new_tip']);

    if ($tip !== "") {

        // Clear old tips
        $conn->query("DELETE FROM user_tips");

        // Insert into health_tips
        $stmt = $conn->prepare("INSERT INTO health_tips (tip) VALUES (?)");
        $stmt->bind_param("s", $tip);
        $stmt->execute();
        $tip_id = $stmt->insert_id;
        $stmt->close();

        // Send to users
        $stmt2 = $conn->prepare("INSERT INTO user_tips (tip_id) VALUES (?)");
        $stmt2->bind_param("i", $tip_id);
        $stmt2->execute();
        $stmt2->close();

        $message = "New health tip added and sent to users!";
        $message_type = "success";
    }
}

/* ================= FETCH ALL TIPS ================= */
$tips = $conn->query("SELECT * FROM health_tips ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin – Health Tips</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="header">
    <h1>Health Tips – Admin</h1>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

<div class="container">

<?php if ($message): ?>
    <div class="message <?php echo $message_type; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- ================= SELECT & SEND TIPS ================= -->
<div class="form-section">
    <h2>Select Health Tips to Send</h2>

    <form method="POST">
        <?php while ($row = $tips->fetch_assoc()): ?>
            <div class="tip-card">
                <label>
                    <input type="checkbox" name="tip_ids[]" value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['tip']); ?>
                </label>
            </div>
        <?php endwhile; ?>

        <br>
        <button type="submit" name="send_selected" class="submit-btn">
            Send Selected Tips
        </button>
    </form>
</div>

<hr style="margin:40px 0">

<!-- ================= ADD NEW TIP ================= -->
<div class="form-section">
    <h2>Add New Tip & Send</h2>

    <form method="POST">
        <textarea name="new_tip" placeholder="Type new health tip here..." required></textarea>
        <br><br>
        <button type="submit" name="add_tip" class="submit-btn">
            Add & Send 
        </button>
    </form>
</div>

</div>

</body>
</html>