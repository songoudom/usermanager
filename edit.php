<?php
include "db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p class='text-red-600'>Invalid request</p>";
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE users_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "<p class='text-red-600'>User not found</p>";
    exit;
}
?>

<form action="update.php" method="POST" class="space-y-3">
    <input type="hidden" name="id" value="<?= htmlspecialchars($row['users_id']) ?>">

    <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" placeholder="Name" 
           class="w-full border p-2 rounded" required pattern="[A-Za-z\s]+" 
           oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')">

    <input type="text" name="school" value="<?= htmlspecialchars($row['school']) ?>" placeholder="School" 
           class="w-full border p-2 rounded" required pattern="[A-Za-z\s]+" 
           oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')">

    <input type="text" name="major" value="<?= htmlspecialchars($row['major']) ?>" placeholder="Major" 
           class="w-full border p-2 rounded" required pattern="[A-Za-z\s]+" 
           oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')">

    <input type="tel" name="phone" value="<?= htmlspecialchars($row['phone_number']) ?>" placeholder="Phone Number"
           class="w-full border p-2 rounded" required pattern="[0-9]{10,11}" 
           oninput="this.value=this.value.replace(/[^0-9]/g,'')">

    <textarea name="address" placeholder="Address" class="w-full border p-2 rounded" required><?= htmlspecialchars($row['address']) ?></textarea>

    <button type="submit" class="bg-yellow-500 text-white w-full py-2 rounded hover:bg-yellow-600">
        Update User
    </button>
</form>