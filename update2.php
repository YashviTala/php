<?php
// 1. ડેટાબેઝ કનેક્શન
$con = mysqli_connect("localhost", "root", "", "university");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

$row = [
    'id'   => '',
    'name' => '',
    'dept' => '',
    'mob'  => '',
    'dob'  => ''
];

// 2. ડેટા ફેચ કરવાની પ્રોસેસ
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $qry = "SELECT * FROM info WHERE id = '$id'";
    $result = mysqli_query($con, $qry);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    }
} else {
    // જો URL માં ID ન હોય, તો ટેબલનો પહેલો રેકોર્ડ ઓટોમેટિક લઈ લેશે
    $qry = "SELECT * FROM info ORDER BY id ASC LIMIT 1";
    $result = mysqli_query($con, $qry);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Info</title>
</head>
<body>

    <h2>Manage Student Info</h2>
    
    <!-- જો આઈડી મળ્યો હોય તો અપડેટ મોડ, નહીંતર નવો ડેટા એડ કરવાનો મોડ -->
    <p><b>Current Mode:</b> <?php echo !empty($row['id']) ? "Updating Record ID: " . $row['id'] : "Table is Empty! Enter details below to add your first record."; ?></p>

    <!-- HTML ફોર્મ -->
    <form method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
        
        <table border="0" cellpadding="5">
            <tr>
                <td>Name:</td>
                <td><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required></td>
            </tr>
            <tr>
                <td>Department:</td>
                <td><input type="text" name="dept" value="<?php echo htmlspecialchars($row['dept']); ?>" required></td>
            </tr>
            <tr>
                <td>Mobile:</td>
                <td><input type="text" name="mob" value="<?php echo htmlspecialchars($row['mob']); ?>" required></td>
            </tr>
            <tr>
                <td>DOB:</td>
                <td><input type="date" name="dob" value="<?php echo htmlspecialchars($row['dob']); ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <?php if (!empty($row['id'])): ?>
                        <input type="submit" name="submit_action" value="Update Record">
                    <?php else: ?>
                        <input type="submit" name="submit_action" value="Add New Record">
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </form>

<?php
// 3. સબમિટ હેન્ડલર (Insert અથવા Update)
if (isset($_POST['submit_action'])) {
    $action = $_POST['submit_action'];
    $id     = mysqli_real_escape_string($con, $_POST['id']);
    $name   = mysqli_real_escape_string($con, $_POST['name']);
    $dept   = mysqli_real_escape_string($con, $_POST['dept']);
    $mob    = mysqli_real_escape_string($con, $_POST['mob']);
    $dob    = mysqli_real_escape_string($con, $_POST['dob']);

    if ($action == "Update Record" && !empty($id)) {
        // અપડેટ ક્વેરી
        $qry = "UPDATE info SET name='$name', dept='$dept', mob='$mob', dob='$dob' WHERE id='$id'";
        if (mysqli_query($con, $qry)) {
            echo "<br><b style='color:green;'>Record updated successfully!</b>";
            echo "<meta http-equiv='refresh' content='1'>";
        } else {
            echo "<br><b style='color:red;'>Error updating: " . mysqli_error($con) . "</b>";
        }
    } else {
        // ઇન્સર્ટ ક્વેરી (જો ટેબલ ખાલી હોય ત્યારે નવો રેકોર્ડ ઉમેરવા માટે)
        $qry = "INSERT INTO info (name, dept, mob, dob) VALUES ('$name', '$dept', '$mob', '$dob')";
        if (mysqli_query($con, $qry)) {
            echo "<br><b style='color:green;'>First record added successfully! Reloading...</b>";
            echo "<meta http-equiv='refresh' content='1'>";
        } else {
            echo "<br><b style='color:red;'>Error adding record: " . mysqli_error($con) . "</b>";
        }
    }
}
?>

</body>
</html>

