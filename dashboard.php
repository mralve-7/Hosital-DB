<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// CREATE: Add new patient record
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_patient'])) {
    $name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $blood = $_POST['blood_group'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $emergency = $_POST['emergency_contact'];

    $stmt = $conn->prepare("INSERT INTO Patient (Full_Name, Gender, Date_Of_Birth, Blood_Group, Address, Phone, Emergency_Contact, Registration_Date) VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())");
    $stmt->bind_param("sssssss", $name, $gender, $dob, $blood, $address, $phone, $emergency);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

// READ: Fetch all patients
$patients = $conn->query("SELECT * FROM Patient ORDER BY Patient_ID ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Patient Management - Hospital System</title></head>
<body style="font-family: Arial; margin: 30px;">
    <h2>Hospital Patient Management</h2>
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a href="logout.php">Logout</a></p>

    <h3>Add New Patient (Create)</h3>
    <form method="POST" style="margin-bottom: 25px;">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <input type="date" name="dob" required>
        <select name="blood_group">
            <option value="A+">A+</option><option value="A-">A-</option>
            <option value="B+">B+</option><option value="B-">B-</option>
            <option value="AB+">AB+</option><option value="AB-">AB-</option>
            <option value="O+">O+</option><option value="O-">O-</option>
        </select>
        <input type="text" name="address" placeholder="Address">
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="text" name="emergency_contact" placeholder="Emergency Contact">
        <button type="submit" name="add_patient">Add Patient</button>
    </form>

    <h3>Registered Patients (Read, Update, Delete)</h3>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <tr style="background: #f2f2f2;">
            <th>ID</th><th>Full Name</th><th>Gender</th><th>DOB</th>
            <th>Blood</th><th>Address</th><th>Phone</th><th>Emergency</th><th>Reg. Date</th><th>Actions</th>
        </tr>
        <?php while ($row = $patients->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['Patient_ID']; ?></td>
            <td><?php echo htmlspecialchars($row['Full_Name']); ?></td>
            <td><?php echo $row['Gender']; ?></td>
            <td><?php echo $row['Date_Of_Birth']; ?></td>
            <td><?php echo $row['Blood_Group']; ?></td>
            <td><?php echo htmlspecialchars($row['Address']); ?></td>
            <td><?php echo htmlspecialchars($row['Phone']); ?></td>
            <td><?php echo htmlspecialchars($row['Emergency_Contact']); ?></td>
            <td><?php echo $row['Registration_Date']; ?></td>
            <td>
                <a href="edit_patient.php?id=<?php echo $row['Patient_ID']; ?>">Edit</a> |
                <a href="delete_patient.php?id=<?php echo $row['Patient_ID']; ?>" onclick="return confirm('Delete this patient?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>