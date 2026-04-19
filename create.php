<?php
require_once 'dbconfig.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic validation to ensure fields aren't empty
    if (!empty($_POST['first_name']) && !empty($_POST['last_name'])) {

        // Prepare the SQL statement using placeholders to prevent SQL injection
        $sql = "INSERT INTO network_admin_applications 
                (first_name, last_name, email, certifications, years_experience, preferred_vendor)
                VALUES (:first_name, :last_name, :email, :certifications, :years_experience, :preferred_vendor)";

        $stmt = $pdo->prepare($sql);

        // Execute the statement by passing an array of the POST variables
        try {
            $stmt->execute([
                ':first_name' => $_POST['first_name'],
                ':last_name' => $_POST['last_name'],
                ':email' => $_POST['email'],
                ':certifications' => $_POST['certifications'],
                ':years_experience' => $_POST['years_experience'],
                ':preferred_vendor' => $_POST['preferred_vendor']
            ]);
            echo "<h3 style='color:green;'>Record created successfully!</h3>";
        } catch (PDOException $e) {
            echo "<h3 style='color:red;'>Insertion Failed: " . $e->getMessage() . "</h3>";
        }
    } else {
        echo "<h3 style='color:red;'>First and Last name are required.</h3>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Apply - Network Administrator</title>
</head>

<body>
    <h2>Network Administrator Application Form</h2>
    <form method="POST" action="create.php">
        <label>First Name:</label><input type="text" name="first_name" required><br><br>
        <label>Last Name:</label><input type="text" name="last_name" required><br><br>
        <label>Email:</label><input type="email" name="email" required><br><br>
        <label>Certifications (e.g., CCNA):</label><input type="text" name="certifications" required><br><br>
        <label>Years of Experience:</label><input type="number" name="years_experience" required><br><br>
        <label>Preferred Vendor:</label>
        <select name="preferred_vendor">
            <option value="Cisco">Cisco</option>
            <option value="Juniper">Juniper</option>
            <option value="Fortinet">Fortinet</option>
            <option value="Other">Other</option>
        </select><br><br>
        <button type="submit">Submit Application</button>
    </form>
    <br>
    <a href="index.php">View All Applicants</a>
</body>

</html>