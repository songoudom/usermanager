<?php
include "db.php";

function validateAddressServer($address) {
    $address = trim($address);
    $letters = preg_match_all("/[A-Za-z]/", $address);
    $numbers = preg_match_all("/[0-9]/", $address);
    return $letters >= 10 && $letters <= 100 && $numbers >= 2 && $numbers <= 10;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id      = (int)$_POST['id'];
    $name    = trim($_POST['name']);
    $school  = trim($_POST['school']);
    $major   = trim($_POST['major']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $errors = [];

    if (!preg_match("/^[A-Za-z\s]+$/", $name))    $errors[] = "Name must contain letters only";
    if (!preg_match("/^[A-Za-z\s]+$/", $school))  $errors[] = "School must contain letters only";
    if (!preg_match("/^[A-Za-z\s]+$/", $major))   $errors[] = "Major must contain letters only";
    if (!preg_match("/^[0-9]{10,11}$/", $phone))  $errors[] = "Phone must be 10 or 11 digits";
    if (!validateAddressServer($address))         $errors[] = "Address must contain 10-100 letters AND 2-10 numbers";

    if (!empty($errors)) {
        header("Location: index.php?error=" . urlencode($errors[0]));
        exit;
    }

    $stmt = $conn->prepare("
        UPDATE users 
        SET name = ?, school = ?, major = ?, phone_number = ?, address = ? 
        WHERE users_id = ?
    ");
    $stmt->bind_param("sssssi", $name, $school, $major, $phone, $address, $id);

    if ($stmt->execute()) {
        header("Location: index.php?success=User updated successfully");
    } else {
        header("Location: index.php?error=Update failed: " . urlencode($stmt->error));
    }
    $stmt->close();
} else {
    header("Location: index.php?error=Invalid request");
}
exit;