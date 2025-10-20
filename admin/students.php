<?php
session_start();
include("config.php");
$user_id = $_SESSION['id'];

// Fetch user's full name
$stmt = $mysqli->prepare("SELECT fullName FROM admin WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $fullName = htmlspecialchars($row['fullName']); // Sanitize output
    }
}
$sn = 1; 
$sql = " SELECT id, fullName,  email, role, matricNumber, phoneNumber, dateJoined  FROM student";

$result = $mysqli->query($sql);   

?>
   <?php include ("sidebar.php"); ?>

<!-- Manage Users Section -->
            <section id="manage-users" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Manage Students</h2>
                <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                    <div class="flex justify-end mb-4">
                       <!-- <button class="btn-primary">Add New User</button> -->
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="table-header">ID</th>
                                    <th class="table-header">Name</th>
                                    <th class="table-header">Matric Number</th>
                                    <th class="table-header">Email</th>
                                    <th class="table-header">Role</th>
                                    <th class="table-header">Date Joined</th>
                                </tr>
                            </thead>
                           <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $sn++; ?></td>
                                    <td><?= htmlspecialchars($row['fullName'])?></td>
                                    <td><?= htmlspecialchars($row['matricNumber']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['role']) ?></td>
                                    <td><?= htmlspecialchars($row['dateJoined'] ?? 'Never') ?></td>
                                <!--<td>
                                        <a href="admin_edit_user.php?id=<?= htmlspecialchars($row['id']) ?>&role=<?= $row['user_type'] ?>" class="btn btn-sm btn-primary me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="admin_delete_user.php?id=<?= htmlspecialchars($row['id']) ?>&role=<?= $row['user_type'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td> -->
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No users found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                        </table>
                    </div>
                </div>
            </section>
