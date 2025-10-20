<?php
session_start();
include ("config.php");
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php"); // Redirect to your login page
    exit();
}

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
$total_student = $total_lecturer = $total_courses= 0;


$result = $mysqli->query("SELECT COUNT(*) as count FROM student");
if ($row = $result->fetch_assoc()) $total_student = $row['count'];

$result = $mysqli->query("SELECT COUNT(*) as count FROM lecturer");
if ($row = $result->fetch_assoc()) $total_lecturer = $row['count'];

$result = $mysqli->query("SELECT COUNT(*) as count FROM courses");
if ($row = $result->fetch_assoc()) $total_courses = $row['count'];

?> 
 <?php include ("sidebar.php"); ?>
       <!-- Dashboard Content -->
        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-8 text-blue-800">Welcome, Administrator! (<?php echo $fullName;?>)</h1>

            <!-- Overview Section -->
            <section id="overview" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">System Overview</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Total Students</h3>
                        <p class="text-3xl font-bold text-gray-900"><?= $total_student ?></p>
                        <p class="text-gray-500">Registered on platform</p>
                    </div>
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Total Lecturers</h3>
                        <p class="text-3xl font-bold text-green-600"><?= $total_lecturer ?></p>
                        <p class="text-gray-500">Active instructors</p>
                    </div>
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Active Courses</h3>
                        <p class="text-3xl font-bold text-purple-600"><?= $total_courses ?></p>
                        <p class="text-gray-500">Currently available</p>
                    </div>
                </div>
            </section>