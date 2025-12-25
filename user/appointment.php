<?php
session_start();
include("../db/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ============ ADD APPOINTMENT ============ */
if (isset($_POST['add_appointment'])) {

    $doctor = $_POST['doctor_name'];
    $hospital = $_POST['hospital_name'];
    $date = $_POST['appointment_date'];
    $hour = $_POST['hour'];
    $minute = $_POST['minute'];
    $am_pm = $_POST['am_pm'];

    $insert = mysqli_query($conn,
        "INSERT INTO appointments
        (user_id, doctor_name, hospital_name, appointment_date, hour, minute, am_pm)
        VALUES
        ('$user_id','$doctor','$hospital','$date','$hour','$minute','$am_pm')"
    );

    if ($insert) {
        header("Location: appointment.php");
        exit;
    } else {
        $message = mysqli_error($conn);
    }
}

/* ============ DELETE APPOINTMENT ============ */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM appointments WHERE id='$id' AND user_id='$user_id'");
    header("Location: appointment.php");
    exit;
}

/* ============ FETCH APPOINTMENTS ============ */
$appointments = mysqli_query(
    $conn,
    "SELECT * FROM appointments WHERE user_id='$user_id' ORDER BY appointment_date, hour, minute"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointment Tracker</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>Appointment Tracker</h1>
    <div class="header-right">
        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</div>

<div class="container">

<?php if ($message != "") { ?>
    <div class="message error"><?= $message ?></div>
<?php } ?>

<!-- ADD APPOINTMENT -->
<div class="form-section">
    <h2>Add Appointment</h2>

    <form method="post">
        <div class="form-row">

            <div class="form-group">
                <label>Doctor Name</label>
                <input type="text" name="doctor_name" required>
            </div>

            <div class="form-group">
                <label>Hospital</label>
                <input type="text" name="hospital_name">
            </div>

            <div class="form-group">
                <label>Date</label>
                <input type="date" name="appointment_date" required>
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

        </div>

        <button type="submit" name="add_appointment" class="submit-btn">
            Save Appointment
        </button>
    </form>
</div>

<!-- APPOINTMENT LIST -->
<?php if (mysqli_num_rows($appointments) > 0) { ?>

<table class="appointments-table">
    <thead>
        <tr>
            <th>Doctor</th>
            <th>Hospital</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

    <?php while ($row = mysqli_fetch_assoc($appointments)) { ?>
        <tr>
            <td><?= $row['doctor_name'] ?></td>
            <td><?= $row['hospital_name'] ?></td>
            <td>
                <span class="appointment-date-badge">
                    <?= $row['appointment_date'] ?>
                </span>
            </td>
            <td>
                <span class="appointment-time-badge">
                    <?= $row['hour'] ?>:<?= str_pad($row['minute'],2,"0",STR_PAD_LEFT) ?>
                    <?= $row['am_pm'] ?>
                </span>
            </td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" class="delete-btn">
                    Remove
                </a>
            </td>
        </tr>
    <?php } ?>

    </tbody>
</table>

<?php } else { ?>
    <div class="no-tips">No appointments added yet</div>
<?php } ?>

</div>

<!-- SIMPLE WEBSITE ALERT (PAGE OPEN IRUNDHAAL) -->
<script>
let firedAppt = {};

setInterval(() => {

    const now = new Date();
    const today = now.toISOString().split("T")[0];

    <?php
    mysqli_data_seek($appointments, 0);
    while ($a = mysqli_fetch_assoc($appointments)) {
    ?>
    (function () {

        const id = "<?= $a['id'] ?>";
        const date = "<?= $a['appointment_date'] ?>";
        let h = <?= $a['hour'] ?>;
        let m = <?= $a['minute'] ?>;
        let ap = "<?= $a['am_pm'] ?>";

        let h24 = h % 12;
        if (ap === "PM") h24 += 12;

        if (
            today === date &&
            now.getHours() === h24 &&
            now.getMinutes() === m &&
            !firedAppt[id]
        ) {
            firedAppt[id] = true;
            alert("🩺 Doctor Appointment Now!");
        }

    })();
    <?php } ?>

}, 30000);
</script>

</body>
</html>