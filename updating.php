<?php
require_once 'dbconfig.php';

// 1. Fetch the existing record to populate the form
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM network_admin_applications WHERE app_id = :id");
    $stmt->execute([':id' => $id]);
    $applicant = $stmt->fetch();

    if (!$applicant) {
        die("<h3>Record not found.</h3>");
    }
} else {
    die("<h3>No ID provided.</h3>");
}

// 2. Handle the form submission to update the record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE network_admin_applications 
            SET first_name = :first_name, 
                last_name = :last_name, 
                email = :email, 
                certifications = :certifications, 
                years_experience = :years_experience, 
                preferred_vendor = :preferred_vendor
            WHERE app_id = :id";

    $updateStmt = $pdo->prepare($sql);

    try {
        $updateStmt->execute([
            ':first_name' => $_POST['first_name'],
            ':last_name' => $_POST['last_name'],
            ':email' => $_POST['email'],
            ':certifications' => $_POST['certifications'],
            ':years_experience' => $_POST['years_experience'],
            ':preferred_vendor' => $_POST['preferred_vendor'],
            ':id' => $_POST['app_id'] // Taken from the hidden input field
        ]);

        // Redirect back to index after successful update
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        echo "<h3 style='color:red;'>Update Failed: " . $e->getMessage() . "</h3>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Applicant</title>
</head>

<body>
    <h2>Update Application:
        <?= htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']) ?>
    </h2>

    <form method="POST" action="updating.php?id=<?= $applicant['app_id'] ?>">
        <input type="hidden" name="app_id" value="<?= $applicant['app_id'] ?>">

        <label>First Name:</label>
        <input type="text" name="first_name" value="<?= htmlspecialchars($applicant['first_name']) ?>" required><br><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?= htmlspecialchars($applicant['last_name']) ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($applicant['email']) ?>" required><br><br>

        <label>Certifications:</label>
        <input type="text" name="certifications" value="<?= htmlspecialchars($applicant['certifications']) ?>"
            required><br><br>

        <label>Years of Experience:</label>
        <input type="number" name="years_experience" value="<?= htmlspecialchars($applicant['years_experience']) ?>"
            required><br><br>

        <label>Preferred Vendor:</label>
        <select name="preferred_vendor">
            <option value="Cisco" <?= $applicant['preferred_vendor'] == 'Cisco' ? 'selected' : '' ?>>Cisco</option>
            <option value="Juniper" <?= $applicant['preferred_vendor'] == 'Juniper' ? 'selected' : '' ?>>Juniper</option>
            <option value="Fortinet" <?= $applicant['preferred_vendor'] == 'Fortinet' ? 'selected' : '' ?>>Fortinet
            </option>
            <option value="Other" <?= $applicant['preferred_vendor'] == 'Other' ? 'selected' : '' ?>>Other</option>
        </select><br><br>

        <button type="submit">Save Changes</button>
    </form>
    <br>
    <a href="index.php">Cancel / Back to Dashboard</a>
</body>

</html>