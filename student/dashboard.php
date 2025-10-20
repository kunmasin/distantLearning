<?php
// session_start() must be at the very top of your script

// Include database connection
include("config.php"); // Make sure this path is correct

// --- Authentication and User Data Retrieval ---
// In a real application, you'd have a login system.
// For this example, let's assume a user is logged in and their ID is in the session.
// If no user is logged in, redirect them to a login page.
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php"); // Redirect to your login page
    exit();
}

$user_id = $_SESSION['id'];
$userData = null; // Initialize user data variable

// Fetch all user details from the student table
// Ensure your 'student' table has columns like: id, fullName, matricNumber, role, email, phoneNumber
$stmt = $mysqli->prepare("SELECT fullName, matricNumber, role, email, phoneNumber FROM student WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        // Sanitize all fetched data before storing
        $userData = [
            'fullName' => htmlspecialchars($row['fullName']),
            'matricNumber' => htmlspecialchars($row['matricNumber']),
            'role' => htmlspecialchars($row['role']),
            'email' => htmlspecialchars($row['email']),
            'phoneNumber' => htmlspecialchars($row['phoneNumber'])
        ];
        $fullName = $userData['fullName'];

    }
    $stmt->close();
} else {
    // Handle prepare statement error
    echo "Error preparing statement: " . $mysqli->error;
}

// Check if user data was found
if (!$userData) {
    // Optionally, redirect or display an error if user data isn't found for the session ID
    // For now, we'll just set a message
    $errorMessage = "User data not found.";
}

?>
<?php include ("sidebar.php"); ?>


    <!-- Assuming sidebar.php contains the actual sidebar HTML -->
    <!-- It's included above, so the content will appear here -->

        <!-- Profile Section -->
        <section id="profile" class="dashboard-section">
            <h2 class="text-2xl font-semibold mb-6 text-gray-800">My Profile</h2>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <?php if ($userData): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600">Full Name:</p>
                            <p class="font-semibold text-gray-900"><?php echo $userData['fullName']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Student ID:</p>
                            <p class="font-semibold text-gray-900"><?php echo $userData['matricNumber']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Role:</p>
                            <p class="font-semibold text-gray-900"><?php echo $userData['role']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Email:</p>
                            <p class="font-semibold text-gray-900"><?php echo $userData['email']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-600">Phone:</p>
                            <p class="font-semibold text-gray-900"><?php echo $userData['phoneNumber']; ?></p>
                        </div>
                    </div>
                    <div class="mt-6">
                       <!-- <button class="btn-primary">Edit Profile</button> -->
                    </div>
                <?php else: ?>
                    <p class="text-red-500"><?php echo $errorMessage ?? 'Unable to load user profile.'; ?></p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>
</html>
