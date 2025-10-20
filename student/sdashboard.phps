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

// Fetch user's full name
$stmt = $mysqli->prepare("SELECT fullName FROM student WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $fullName = htmlspecialchars($row['fullName']); // Sanitize output
    }
    $stmt->close();
}

// --- Fetch Dashboard Data ---

// 1. Enrolled Courses
$enrolled_courses_count = 0;
$stmt = $mysqli->prepare("SELECT COUNT(*) AS total_courses FROM enrollments WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $enrolled_courses_count = $row['total_courses'];
    }
    $stmt->close();
}

// 2. Upcoming Assignments (e.g., due in the next 7 days for the user's enrolled courses)
$upcoming_assignments_count = 0;
$stmt = $mysqli->prepare("
    SELECT COUNT(DISTINCT a.id) AS total_assignments
    FROM assignments a
    JOIN enrollments e ON a.course_code = e.course_id
    WHERE e.user_id = ?
    AND a.due_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)
");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $upcoming_assignments_count = $row['total_assignments'];
    }
    $stmt->close();
}

// 3. Overall Progress (average progress across enrolled courses)
$overall_progress = 0;
$stmt = $mysqli->prepare("
    SELECT AVG(progress) AS avg_progress
    FROM enrollments
    WHERE user_id = ?
");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $overall_progress = round($row['avg_progress'] * 100); // Convert to percentage and round
    }
    $stmt->close();
}

// 4. Recent Announcements (e.g., last 2 announcements)
$recent_announcements = [];
$stmt = $mysqli->prepare("SELECT title, content, datePosted FROM announcements ORDER BY datePosted DESC LIMIT 2");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $recent_announcements[] = $row;
    }
    $stmt->close();
}

// Close the database connection at the end of the script
$mysqli->close();

// --- HTML Output ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .dashboard-card {
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .progress-bar-container {
            width: 100%;
            background-color: #e0e0e0;
            border-radius: 0.25rem;
            overflow: hidden;
            height: 10px;
        }
        .progress-bar-fill {
            height: 100%;
            background-color: #3b82f6; /* Blue-500 */
            border-radius: 0.25rem;
            transition: width 0.5s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex h-screen">
        <?php include ("sidebar.php"); ?>
        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            <h1 id="main-content-title" class="text-3xl font-bold mb-8 text-blue-800">Welcome, <?php echo $fullName; ?>!</h1>

            <section id="overview" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Dashboard Overview</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Enrolled Courses</h3>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $enrolled_courses_count; ?></p>
                        <p class="text-gray-500">Currently taking</p>
                    </div>
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Upcoming Assignments</h3>
                        <p class="text-3xl font-bold text-red-600"><?php echo $upcoming_assignments_count; ?></p>
                        <p class="text-gray-500">Due next week</p>
                    </div>
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Overall Progress</h3>
                        <div class="progress-bar-container mt-4">
                            <div class="progress-bar-fill" style="width: <?php echo $overall_progress; ?>%;"></div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2"><?php echo $overall_progress; ?>% Completion</p>
                    </div>
                </div>

                <div class="mt-10">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">Recent Announcements</h3>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <ul class="space-y-3">
                            <?php if (empty($recent_announcements)): ?>
                                <li class="text-gray-600">No recent announcements.</li>
                            <?php else: ?>
                                <?php foreach ($recent_announcements as $announcement): ?>
                                    <li class="border-b pb-2 last:border-b-0 last:pb-0">
                                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($announcement['title']); ?></p>
                                        <p class="text-sm text-gray-600">
                                            <?php echo htmlspecialchars($announcement['content']); ?>
                                            <span class="text-xs text-gray-500">
                                                <?php
                                                // Basic time difference calculation (for display)
                                                $time_ago = strtotime($announcement['datePosted']);
                                                $diff = time() - $time_ago;
                                                if ($diff < 60) echo $diff . " seconds ago";
                                                else if ($diff < 3600) echo round($diff / 60) . " minutes ago";
                                                else if ($diff < 86400) echo round($diff / 3600) . " hours ago";
                                                else echo round($diff / 86400) . " days ago";
                                                ?>
                                            </span>
                                        </p>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>