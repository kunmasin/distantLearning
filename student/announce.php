<?php
// session_start() must be at the very top of your script
/*if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
*/
// Include database connection
include("config.php"); // Make sure this path is correct and it initializes $mysqli

// --- Authentication and User Data Retrieval ---
// Check if the user is logged in (student)
if (!isset($_SESSION['id'])) {
    // If not logged in, redirect to the login page
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['id'];
$fullName = ''; // Initialize student's full name

// Fetch user's full name (though not strictly needed for announcements, good practice to keep user context)
$stmt_user_name = $mysqli->prepare("SELECT fullName FROM student WHERE id = ?");
if ($stmt_user_name) {
    $stmt_user_name->bind_param("i", $user_id);
    $stmt_user_name->execute();
    $result_user_name = $stmt_user_name->get_result();
    if ($row_user_name = $result_user_name->fetch_assoc()) {
        $fullName = htmlspecialchars($row_user_name['fullName']); // Sanitize output
    }
    $stmt_user_name->close();
} else {
    error_log("Error preparing statement to fetch user name: " . $mysqli->error);
    // Optionally set a user-facing message here
}

// --- Fetch Announcements Logic ---
$announcements = []; // Initialize an empty array to hold the fetched announcements
$announcement_fetch_message = ''; // Message for fetch status

// Prepare the SQL statement to fetch all announcements
// IMPORTANT: Adjust column names to match your 'announcements' table.
// Assuming 'announcements' table has columns like: id, title, content, datePosted
// Ordering by datePosted DESC to show newest first.
$sql_announcements = "SELECT id, title, content, datePosted FROM announcements ORDER BY datePosted DESC";
$stmt_announcements = $mysqli->prepare($sql_announcements);

if ($stmt_announcements) {
    $stmt_announcements->execute();
    $result_announcements = $stmt_announcements->get_result();

    if ($result_announcements) {
        while ($row_announcement = $result_announcements->fetch_assoc()) {
            $announcements[] = $row_announcement;
        }
    } else {
        error_log("Error getting result for announcements: " . $stmt_announcements->error);
        $announcement_fetch_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Error retrieving announcements.</div>";
    }
    $stmt_announcements->close();
} else {
    error_log("Error preparing statement for announcements: " . $mysqli->error);
    $announcement_fetch_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Failed to prepare announcement fetching statement.</div>";
}

?>

<?php include ("sidebar.php"); ?>

<!-- Announcements Section -->
<section id="announcements" class="dashboard-section">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800"> Announcements</h2>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <?php
        // Display announcement fetch message if set
        if (!empty($announcement_fetch_message)) {
            echo $announcement_fetch_message;
        }
        ?>
        <ul class="space-y-4">
            <?php if (empty($announcements)): ?>
                <p class="text-gray-600">No announcements found at this time.</p>
            <?php else: ?>
                <?php foreach ($announcements as $announcement): ?>
                    <li class="border-b pb-3 last:border-b-0 last:pb-0">
                        <h3 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                        <p class="text-gray-700 text-sm mt-1"><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
                        <span class="text-xs text-gray-500"><?php echo htmlspecialchars(date('F d, Y', strtotime($announcement['datePosted']))); ?></span>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</section>

<?php
// Close the database connection at the very end of your main file,
// after all data fetching is complete.
// Ensure $mysqli is still open before trying to close it.
if ($mysqli && !$mysqli->connect_error) {
    $mysqli->close();
}
?>
