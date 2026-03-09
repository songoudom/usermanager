<?php
$conn = mysqli_connect("localhost", "root", "", "user_crud_management");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}