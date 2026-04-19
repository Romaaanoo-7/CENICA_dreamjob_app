<?php
require_once 'dbconfig.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM network_admin_applications WHERE app_id = :id";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([':id' => $id]);
        // Redirect back to the table after successful deletion
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        die("Deletion failed: " . $e->getMessage());
    }
} else {
    die("No ID provided for deletion.");
}
?>