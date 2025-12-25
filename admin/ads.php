<?php
session_start();
require '../db/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit;
}

$message = "";

/* SEND PROMOTION (overwrite old) */
if (isset($_POST['send_promo'])) {

    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $link  = $_POST['link'];

    // Clear previous promotions
    $conn->query("DELETE FROM user_ads");

    // Insert into ads
    $stmt = $conn->prepare(
        "INSERT INTO ads (title, description, website_link)
         VALUES (?,?,?)"
    );
    $stmt->bind_param("sss", $title, $desc, $link);
    $stmt->execute();
    $ad_id = $stmt->insert_id;
    $stmt->close();

    // Send to users
    $stmt2 = $conn->prepare(
        "INSERT INTO user_ads (ad_id) VALUES (?)"
    );
    $stmt2->bind_param("i", $ad_id);
    $stmt2->execute();
    $stmt2->close();

    $message = "Promotion sent to users successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Promotion</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="header">
    <h1>Send Promotion</h1>
    <a href="dashboard.php" class="back-btn">← Back</a>
</div>

<div class="container">

<?php if ($message): ?>
    <div class="message success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="form-section">
    <h2>Hospital / Pharmacy Advertisement</h2>

    <form method="POST">
        <label>Title</label>
        <input type="text" name="title" required
               placeholder="ABC Hospital / XYZ Pharmacy">

        <label>Description</label>
        <textarea name="description" required
                  placeholder="Offer details / services"></textarea>

        <label>Official Website Link</label>
        <input type="url" name="link" required
               placeholder="https://hospitalwebsite.com">

        <br><br>
        <button type="submit" name="send_promo" class="submit-btn">
            Send Promotion to Users
        </button>
    </form>
</div>

</div>
</body>
</html>