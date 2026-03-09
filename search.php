<?php
include "db.php";

$where = [];

if (!empty($_GET['quick'])) {
    $q = mysqli_real_escape_string($conn, $_GET['quick']);
    $where[] = "(name LIKE '%$q%' OR school LIKE '%$q%' OR major LIKE '%$q%' OR phone_number LIKE '%$q%' OR address LIKE '%$q%')";
}

if (!empty($_GET['name'])) {
    $name = mysqli_real_escape_string($conn, $_GET['name']);
    $where[] = "name LIKE '%$name%'";
}
if (!empty($_GET['school'])) {
    $school = mysqli_real_escape_string($conn, $_GET['school']);
    $where[] = "school LIKE '%$school%'";
}
if (!empty($_GET['major'])) {
    $major = mysqli_real_escape_string($conn, $_GET['major']);
    $where[] = "major LIKE '%$major%'";
}

$sql = "SELECT * FROM users";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY users_id ASC";

$result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
?>

<table class="w-full text-center" id="userTable">
    <thead class="bg-gray-800 text-white">
        <tr>
            <th class="p-3">ID</th>
            <th>Name</th>
            <th>School</th>
            <th>Major</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr class="border-b hover:bg-gray-100">
                <td class="p-2"><?= htmlspecialchars($row['users_id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['school']) ?></td>
                <td><?= htmlspecialchars($row['major']) ?></td>
                <td><?= htmlspecialchars($row['phone_number']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td class="space-x-2">
                    <button class="bg-yellow-500 text-white px-3 py-1 rounded editBtn" data-id="<?= $row['users_id'] ?>">Edit</button>
                    <button class="bg-red-500 text-white px-3 py-1 rounded deleteBtn" data-id="<?= $row['users_id'] ?>" data-phone="<?= htmlspecialchars($row['phone_number']) ?>">Delete</button>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>