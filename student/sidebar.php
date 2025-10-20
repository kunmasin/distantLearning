<?php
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
    }
    $stmt->close();
} else {
    // Handle prepare statement error
    echo "Error preparing statement: " . $mysqli->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - APU Distant Learning</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Light blue-gray background */
            color: #334155; /* Darker text color */
        }
        .sidebar {
            @apply bg-blue-800 text-white w-64 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out;
            background-color: #1e3a8a; /* A darker blue for sidebar */
            color: white;
            padding: 10px;
        }
        .sidebar-item {
            @apply flex items-center space-x-2 py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-200;
        }
        .dashboard-card {
            @apply bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300;
        }
        .btn-primary {
            @apply bg-blue-700 text-white px-4 py-2 rounded-md shadow-sm hover:bg-blue-800 transition duration-300 ease-in-out;
        }
        .btn-secondary {
            @apply bg-gray-200 text-gray-800 px-4 py-2 rounded-md shadow-sm hover:bg-gray-300 transition duration-300 ease-in-out;
        }
        .progress-bar-container {
            @apply w-full bg-gray-200 rounded-full h-2.5;
        }
        .progress-bar-fill {
            @apply h-2.5 rounded-full bg-green-500;
        }
        .table-header {
            @apply px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider;
        }
        .table-data {
            @apply px-6 py-4 whitespace-nowrap text-sm text-gray-900;
        }
        .login-container {
            @apply min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-blue-700;
        }
        .login-card {
            @apply bg-white p-8 rounded-lg shadow-2xl w-full max-w-md;
        }
    </style>
</head>
<body class="flex min-h-screen">

    <div id="sidebar" class="sidebar z-40">
        <div class="flex items-center justify-center mb-6">
            <img src="https://placehold.co/40x40/60A5FA/FFFFFF?text=APU" alt="APU Logo" class="mr-2 rounded-full">
            <span class="text-2xl font-bold text-white">Student Portal</span>
        </div>

        <div class="text-center mb-8">
            <img src="https://placehold.co/60x60/81C784/FFFFFF?text=ST" alt="Student Avatar" class="rounded-full mx-auto mb-2 border-2 border-blue-300">
            <p class="text-lg font-semibold text-blue-100"><?php echo $fullName;?></p>
            <p class="text-sm text-blue-200">Student, Computer Science</p>
        </div>

        <nav>
            <a href="dashboard.php" class="sidebar-item active">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m0 0l-7 7m7-7v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Overview</span>
            </a>
            <!--<a href="profile.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>My Profile</span>
            </a>-->
           
            <a href="courses.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.747 0-3.332.477-4.5 1.253"></path></svg>
                <span>Register Courses</span>
            </a>
            <!--<a href="course-content" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span>Course Content</span>
            </a>-->
            
            <a href="test_ass.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                <span>Upload Assignments</span>
            </a>
            <a href="grade.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Grades</span>
            </a>
            <a href="announce.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a1.76 1.76 0 00-3.417.592l-2.147 6.15M16 11V8a6 6 0 00-12 0v3"></path></svg>
                <span>Announcements</span>
            </a>
            <a href="../logout.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <div class="flex-1 flex flex-col">
        <header class="bg-white shadow-sm py-4 px-6 md:hidden flex justify-between items-center">
            <button id="sidebar-toggle" class="text-gray-700 focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <span class="text-xl font-semibold text-blue-800">Student Dashboard</span>
            <div class="flex items-center space-x-2">
                <img src="https://placehold.co/30x30/81C784/FFFFFF?text=ST" alt="Student Avatar" class="rounded-full border border-gray-300">
                <span class="text-sm font-medium text-gray-700">Aisha</span>
            </div>
        </header>
 <script>
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        
        document.addEventListener('click', (event) => {
            if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target) && window.innerWidth < 768) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>