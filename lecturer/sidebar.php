<?php
$fullName = $_SESSION["fullName"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard - APU Distant Learning</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts - Inter -->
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
            background-color: green;
            padding: 10px;
            color: white;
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
        .table-header {
            @apply px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider;
        }
        .table-data {
            @apply px-6 py-4 whitespace-nowrap text-sm text-gray-900;
        }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar z-40">
        <!-- Logo/Title -->
        <div class="flex items-center justify-center mb-6">
            <img src="https://placehold.co/40x40/60A5FA/FFFFFF?text=APU" alt="APU Logo" class="mr-2 rounded-full">
            <span class="text-2xl font-bold text-white">Lecturer Portal</span>
        </div>

        <!-- User Info -->
        <div class="text-center mb-8">
            <img src="https://placehold.co/60x60/64B5F6/FFFFFF?text=LC" alt="Lecturer Avatar" class="rounded-full mx-auto mb-2 border-2 border-blue-300">
            <p class="text-lg font-semibold text-blue-100"><?= $fullName; ?> </p>
            <p class="text-sm text-blue-200">Lecturer, Computer Science</p>
        </div>

        <!-- Navigation Menu -->
        <nav>
            <a href="dashboard.php" class="sidebar-item active">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m0 0l-7 7m7-7v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Overview</span>
            </a>
            <a href="courses.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.747 0-3.332.477-4.5 1.253"></path></svg>
                <span>My Courses</span>
            </a>
            <a href="assignments.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span>Manage Assignments</span>
            </a>
            <a href="grade.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Grade Submissions</span>
            </a>
            <a href="announce.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a1.76 1.76 0 00-3.417.592l-2.147 6.15M16 11V8a6 6 0 00-12 0v3"></path></svg>
                <span>Post Announcements</span>
            </a>
           
            <a href="../logout.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col">
        <!-- Top Bar (for mobile sidebar toggle and user info) -->
        <header class="bg-white shadow-sm py-4 px-6 md:hidden flex justify-between items-center">
            <button id="sidebar-toggle" class="text-gray-700 focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <span class="text-xl font-semibold text-blue-800">Lecturer Dashboard</span>
            <div class="flex items-center space-x-2">
                <img src="https://placehold.co/30x30/64B5F6/FFFFFF?text=LC" alt="Lecturer Avatar" class="rounded-full border border-gray-300">
                <span class="text-sm font-medium text-gray-700">Dr. Aminu</span>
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