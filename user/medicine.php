<?php
session_start();
include("../db/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ================= ADD MEDICINE ================= */
if (isset($_POST['add_medicine'])) {

    $medicine_name = $_POST['medicine_name'];
    $hour = $_POST['hour'];
    $minute = $_POST['minute'];
    $am_pm = $_POST['am_pm'];
    $food = $_POST['food']; // form name

    $insert = mysqli_query($conn,
        "INSERT INTO medicines 
        (user_id, medicine_name, hour, minute, am_pm, food_type)
        VALUES 
        ('$user_id','$medicine_name','$hour','$minute','$am_pm','$food')"
    );

    if ($insert) {
        header("Location: medicine.php"); // refresh & show list
        exit;
    } else {
        $message = mysqli_error($conn);
    }
}

/* ================= DELETE MEDICINE ================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM medicines WHERE id='$id' AND user_id='$user_id'");
    header("Location: medicine.php");
    exit;
}

/* ================= FETCH MEDICINES ================= */
$medicines = mysqli_query(
    $conn,
    "SELECT * FROM medicines WHERE user_id='$user_id' ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medicine Scheduler</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>Medicine Scheduler</h1>
    <div class="header-right">
        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</div>

<div class="container">

<?php if ($message != "") { ?>
    <div class="message error"><?= $message ?></div>
<?php } ?>

<!-- ADD MEDICINE -->
<div class="form-section">
    <h2>Add Medicine</h2>

    <form method="post">
        <div class="form-row">

            <div class="form-group">
                <label>Medicine Name</label>
                <input type="text" name="medicine_name" required>
            </div>

            <div class="form-group">
                <label>Hour</label>
                <input type="number" name="hour" min="1" max="12" required>
            </div>

            <div class="form-group">
                <label>Minute</label>
                <input type="number" name="minute" min="0" max="59" required>
            </div>

            <div class="form-group">
                <label>AM / PM</label>
                <select name="am_pm">
                    <option>AM</option>
                    <option>PM</option>
                </select>
            </div>

            <div class="form-group">
                <label>Before / After Food</label>
                <select name="food">
                    <option>Before Food</option>
                    <option>After Food</option>
                </select>
            </div>

        </div>
        

        <button type="submit" name="add_medicine" class="submit-btn">
            Add Medicine
        </button>
    </form>
</div>

<!-- MEDICINE LIST -->
<?php if (mysqli_num_rows($medicines) > 0) { ?>

<table class="medicines-table">
    <thead>
        <tr>
            <th>Medicine</th>
            <th>Time</th>
            <th>Food</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

    <?php while ($row = mysqli_fetch_assoc($medicines)) { ?>
        <tr>
            <td><?= $row['medicine_name'] ?></td>
            <td>
                <span class="time-badge">
                    <?= $row['hour'] ?>:<?= str_pad($row['minute'], 2, "0", STR_PAD_LEFT) ?>
                    <?= $row['am_pm'] ?>
                </span>
            </td>
            <td>
                <span class="food-badge">
                    <?= $row['food_type'] ?>
                </span>
            </td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" class="remove-btn">
                    Remove
                </a>
            </td>
        </tr>
    <?php } ?>

    </tbody>
</table>

<?php } else { ?>
    <div class="no-tips">No medicines added yet</div>
<?php } ?>

</div>
<script>
let firedMed = {};

setInterval(() => {

    const now = new Date();

    <?php
    // medicines already fetched mela
    mysqli_data_seek($medicines, 0); // important reset
    while ($m = mysqli_fetch_assoc($medicines)) {
    ?>
    (function () {

        const id = "<?= $m['id'] ?>";
        let h = <?= $m['hour'] ?>;
        let mnt = <?= $m['minute'] ?>;
        let ap = "<?= $m['am_pm'] ?>";

        let h24 = h % 12;
        if (ap === "PM") h24 += 12;

        if (
            now.getHours() === h24 &&
            now.getMinutes() === mnt &&
            !firedMed[id]
        ) {
            firedMed[id] = true;
            alert("💊 Time to take medicine: <?= $m['medicine_name'] ?>");
        }

    })();
    <?php } ?>

}, 30000); // every 30 seconds
</script>
</body>
</html>