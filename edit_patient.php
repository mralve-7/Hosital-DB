<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $blood = $_POST['blood_group'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $emergency = $_POST['emergency_contact'];

    $stmt = $conn->prepare("UPDATE Patient SET Full_Name=?, Gender=?, Date_Of_Birth=?, Blood_Group=?, Address=?, Phone=?, Emergency_Contact=? WHERE Patient_ID=?");
    $stmt->bind_param("sssssssi", $name, $gender, $dob, $blood, $address, $phone, $emergency, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM Patient WHERE Patient_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Patient</title></head>
<body style="font-family: Arial; max-width: 450px; margin: 40px auto;">
    <h2>Update Patient #<?php echo $id; ?></h2>
    <form method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($patient['Full_Name']); ?>" required style="width:100%; margin-bottom:8px;"><br>
        <label>Gender:</label><br>
        <select name="gender" style="width:100%; margin-bottom:8px;">
            <option value="Male" <?php if($patient['Gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($patient['Gender']=='Female') echo 'selected'; ?>>Female</option>
            <option value="Other" <?php if($patient['Gender']=='Other') echo 'selected'; ?>>Other</option>
        </select><br>
        <label>Date of Birth:</label><br>
        <input type="date" name="dob" value="<?php echo $patient['Date_Of_Birth']; ?>" required style="width:100%; margin-bottom:8px;"><br>
        <label>Blood Group:</label><br>
        <select name="blood_group" style="width:100%; margin-bottom:8px;">
            <?php
            $groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
            foreach ($groups as $bg) {
                $sel = ($patient['Blood_Group'] == $bg) ? 'selected' : '';
                echo "<option value='$bg' $sel>$bg</option>";
            }
            ?>
        </select><br>
        <label>Address:</label><br>
        <input type="text" name="address" value="<?php echo htmlspecialchars($patient['Address']); ?>" style="width:100%; margin-bottom:8px;"><br>
        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($patient['Phone']); ?>" required style="width:100%; margin-bottom:8px;"><br>
        <label>Emergency Contact:</label><br>
        <input type="text" name="emergency_contact" value="<?php echo htmlspecialchars($patient['Emergency_Contact']); ?>" style="width:100%; margin-bottom:12px;"><br>
        <button type="submit">Save Changes</button>
        <a href="dashboard.php">Cancel</a>
    </form>
</body>
</html>