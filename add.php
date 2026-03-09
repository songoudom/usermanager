<?php
include "db.php";

function validateAddressServer($address)
{
    $address = trim($address);
    $letters = preg_match_all("/[A-Za-z]/", $address);
    $numbers = preg_match_all("/[0-9]/", $address);
    return $letters >= 10 && $letters <= 100 && $numbers >= 2 && $numbers <= 10;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name'], $_POST['school'], $_POST['major'], $_POST['phone'], $_POST['address'])) {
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

        $stmt = $conn->prepare("INSERT INTO users (name, school, major, phone_number, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $school, $major, $phone, $address);

        if ($stmt->execute()) {
            header("Location: index.php?success=User added successfully");
        } else {
            header("Location: index.php?error=Database error: " . urlencode($stmt->error));
        }
        $stmt->close();
    } else {
        header("Location: index.php?error=Please fill all fields");
    }
} else {
    header("Location: index.php");
}
exit;
