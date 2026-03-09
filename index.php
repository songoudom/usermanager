<?php
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="flex justify-center pt-10 bg-gradient-to-br from-purple-600 to-blue-500 min-h-screen">

    <!-- Notification container -->
    <div id="notify-container" class="fixed top-5 right-5 z-50 space-y-2"></div>

    <div class="container max-w-6xl glass bg-white/20 backdrop-blur-md rounded-lg p-6 shadow-2xl">
        <h2 class="text-center text-white text-3xl font-bold mb-6">USER MANAGEMENT</h2>

        <!-- Search -->
        <div class="flex flex-col md:flex-row md:items-end md:space-x-3 mb-6 space-y-3 md:space-y-0">
            <input type="text" id="searchQuick" placeholder="Quick Search..." class="border p-2.5 rounded-lg w-full md:w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <input type="text" id="searchName" placeholder="Name" class="border p-2.5 rounded-lg w-full md:w-1/5 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <input type="text" id="searchSchool" placeholder="School" class="border p-2.5 rounded-lg w-full md:w-1/5 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <input type="text" id="searchMajor" placeholder="Major" class="border p-2.5 rounded-lg w-full md:w-1/5 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button id="searchBtn" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">Search</button>
        </div>

        <!-- Add User Button -->
        <button onclick="openAddModal()" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg mb-6 hover:bg-blue-700 transition flex items-center gap-2">
            <span>➕</span> Add User
        </button>

        <!-- Users Table -->
        <div id="userTableContainer" class="overflow-x-auto bg-white/90 rounded-lg shadow-lg">
            <table class="w-full text-center min-w-[900px]" id="userTable">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">School</th>
                        <th class="p-4">Major</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Address</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY users_id ASC");
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-3"><?= htmlspecialchars($row['users_id']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['name']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['school']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['major']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['phone_number']) ?></td>
                            <td class="p-3 text-left"><?= htmlspecialchars($row['address']) ?></td>
                            <td class="p-3 space-x-2">
                                <button class="bg-yellow-500 text-white px-4 py-1.5 rounded hover:bg-yellow-600 transition editBtn"
                                    data-id="<?= htmlspecialchars($row['users_id']) ?>">Edit</button>
                                <button class="bg-red-500 text-white px-4 py-1.5 rounded hover:bg-red-600 transition deleteBtn"
                                    data-id="<?= htmlspecialchars($row['users_id']) ?>"
                                    data-phone="<?= htmlspecialchars($row['phone_number']) ?>">Delete</button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md h-[560px] p-6 flex flex-col">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-2xl font-bold text-gray-800">Add New User</h2>
                <button onclick="closeAddModal()" class="text-red-600 hover:text-red-800 text-2xl">✖</button>
            </div>
            <form id="addForm" action="add.php" method="POST" class="space-y-4 flex-1 overflow-y-auto">
                <input type="text" name="name" placeholder="Name" required pattern="[A-Za-z\s]+"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')">

                <input type="text" name="school" placeholder="School" required pattern="[A-Za-z\s]+"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')">

                <input type="text" name="major" placeholder="Major" required pattern="[A-Za-z\s]+"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')">

                <input type="tel" name="phone" placeholder="Phone Number (10-11 digits)" required pattern="[0-9]{10,11}"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')">

                <textarea name="address" id="addAddress" placeholder="Address" required rows="4"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                    oninput="validateAddress(this)"></textarea>

                <button type="submit" class="bg-green-600 text-white w-full py-3 rounded-lg hover:bg-green-700 transition font-medium">
                    Save User
                </button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md h-[560px] p-6 flex flex-col">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-2xl font-bold text-yellow-700">Edit User</h2>
                <button onclick="closeEditModal()" class="text-red-600 hover:text-red-800 text-2xl">✖</button>
            </div>
            <div id="editForm" class="flex-1 overflow-y-auto">Loading...</div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md h-[420px] p-6 flex flex-col">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-2xl font-bold text-red-700">Confirm Delete</h2>
                <button onclick="closeDeleteModal()" class="text-gray-600 hover:text-gray-800 text-2xl">✖</button>
            </div>
            <p class="mb-6 text-gray-700">
                Enter <strong>User ID</strong> and <strong>Phone Number</strong> to confirm deletion.
            </p>
            <form id="deleteForm" method="POST" action="delete.php" class="space-y-4">
                <input type="hidden" name="users_id" id="deleteUserId">
                <input type="tel" name="input_id" placeholder="User ID" required
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                <input type="tel" name="input_phone" placeholder="Phone Number (10-11 digits)" required pattern="[0-9]{10,11}"
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                <div class="flex justify-between mt-6">
                    <button type="button" onclick="closeDeleteModal()"
                        class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition">
                        Delete User
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notification & Animation Styles + Scripts -->
    <script>
        function notify(message, type = "success", duration = 3200) {
            const container = document.getElementById("notify-container");
            const notif = document.createElement("div");
            notif.className = `px-5 py-3 rounded-lg shadow-xl text-white font-medium ${
                type === "success" ? "bg-green-600" : "bg-red-600"
            } animate-slideIn`;
            notif.textContent = message;
            container.appendChild(notif);

            setTimeout(() => {
                notif.classList.add("opacity-0", "translate-x-8");
                setTimeout(() => notif.remove(), 600);
            }, duration);
        }

        function validateAddress(input) {
            const val = input.value.trim();
            const letters = (val.match(/[A-Za-z]/g) || []).length;
            const numbers = (val.match(/[0-9]/g) || []).length;
            if (letters < 10 || letters > 100 || numbers < 2 || numbers > 10) {
                input.setCustomValidity("Address: 10-100 letters and 2-10 digits required");
            } else {
                input.setCustomValidity("");
            }
        }

        // Prevent invalid form submit (add modal)
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', e => {
                const addr = form.querySelector('#addAddress');
                if (addr && !addr.validity.valid) {
                    e.preventDefault();
                    alert(addr.validationMessage);
                    addr.focus();
                }
            });
        });
    </script>

    <style>
        @keyframes slideIn {
            from {
                transform: translateX(120%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-slideIn {
            animation: slideIn 0.5s ease-out forwards;
        }
    </style>

    <?php if (isset($_GET['success'])): ?>
        <script>
            notify(<?= json_encode($_GET['success']) ?>, "success");
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <script>
            notify(<?= json_encode($_GET['error']) ?>, "error");
        </script>
    <?php endif; ?>

    <script>
        function openAddModal() {
            document.getElementById("addModal").classList.remove("hidden");
            document.getElementById("addModal").classList.add("flex");
        }

        function closeAddModal() {
            document.getElementById("addModal").classList.add("hidden");
        }

        function openEditModal() {
            document.getElementById("editModal").classList.remove("hidden");
            document.getElementById("editModal").classList.add("flex");
        }

        function closeEditModal() {
            document.getElementById("editModal").classList.add("hidden");
        }

        function openDeleteModal() {
            document.getElementById("deleteModal").classList.remove("hidden");
            document.getElementById("deleteModal").classList.add("flex");
        }

        function closeDeleteModal() {
            document.getElementById("deleteModal").classList.add("hidden");
        }

        function attachTableEvents() {
            $(".editBtn").off("click").on("click", function() {
                const id = $(this).data("id");
                openEditModal();
                $("#editForm").html("Loading...");
                $.ajax({
                    url: "edit.php",
                    type: "GET",
                    data: {
                        id: id
                    },
                    success: function(data) {
                        $("#editForm").html(data);
                    },
                    error: function() {
                        $("#editForm").html("<p class='text-red-600 p-4'>Failed to load edit form</p>");
                    }
                });
            });

            $(".deleteBtn").off("click").on("click", function() {
                const id = $(this).data("id");
                openDeleteModal();
                document.getElementById("deleteUserId").value = id;
                document.querySelector('#deleteModal input[name="input_id"]').value = '';
                document.querySelector('#deleteModal input[name="input_phone"]').value = '';
            });
        }

        function loadTable(query = {}, callback) {
            $.ajax({
                url: "search.php",
                type: "GET",
                data: query,
                success: function(data) {
                    $("#userTableContainer").html(data);
                    if (callback) callback();
                },
                error: function() {
                    $("#userTableContainer").html("<p class='text-red-600 p-6 text-center'>Failed to load table</p>");
                }
            });
        }

        $(document).ready(function() {
            attachTableEvents();

            $("#searchQuick").on("input", function() {
                loadTable({
                    quick: $(this).val()
                }, attachTableEvents);
            });

            $("#searchBtn").click(function() {
                loadTable({
                    name: $("#searchName").val(),
                    school: $("#searchSchool").val(),
                    major: $("#searchMajor").val()
                }, attachTableEvents);
            });
        });
    </script>
</body>

</html>