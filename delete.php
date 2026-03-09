<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['users_id'], $_POST['input_id'], $_POST['input_phone'])) {
    $id           = (int)$_POST['users_id'];
    $input_id     = trim($_POST['input_id']);
    $input_phone  = trim($_POST['input_phone']);

    // Verify user exists and matches confirmation
    $stmt = $conn->prepare("SELECT users_id, phone_number FROM users WHERE users_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if (!$row || $input_id != $row['users_id'] || $input_phone != $row['phone_number']) {
        header("Location: index.php?error=ID or phone number did not match");
        exit;
    }

    // Delete
    $stmt = $conn->prepare("DELETE FROM users WHERE users_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php?success=User deleted successfully");
    } else {
        header("Location: index.php?error=Delete failed: " . urlencode($stmt->error));
    }
    $stmt->close();
} else {
    header("Location: index.php");
}
exit;