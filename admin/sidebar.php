<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - APU Distant Learning</title>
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
            background-color: purple;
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
            <span class="text-2xl font-bold text-white">Admin Portal</span>
        </div>

        <!-- User Info -->
        <div class="text-center mb-8">
            <img src="https://placehold.co/60x60/FFB74D/FFFFFF?text=AD" alt="Admin Avatar" class="rounded-full mx-auto mb-2 border-2 border-blue-300">
            <p class="text-lg font-semibold text-blue-100">Chief Admin</p>
            <p class="text-sm text-blue-200"><?php echo $fullName;?></p>
        </div>

        <!-- Navigation Menu -->
        <nav>
            <a href="dashboard.php" class="sidebar-item active">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m0 0l-7 7m7-7v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Overview</span>
            </a>
            <a href="students.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H2v-2a3 3 0 015.356-1.857M17 20v-2c0-.653-.19-1.268-.521-1.785M12 14.586V13a3 3 0 10-2.828 0v1.586m-3 .414h6.586A3 3 0 0012 18.586V20M7.5 10a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zm6 0a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"></path></svg>
                <span>Manage Students</span>
            </a>
            <a href="lecturers.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H2v-2a3 3 0 015.356-1.857M17 20v-2c0-.653-.19-1.268-.521-1.785M12 14.586V13a3 3 0 10-2.828 0v1.586m-3 .414h6.586A3 3 0 0012 18.586V20M7.5 10a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zm6 0a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"></path></svg>
                <span>Manage Lecturers</span>
            </a>
            <a href="courses.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.747 0-3.332.477-4.5 1.253"></path></svg>
                <span>Manage Courses</span>
            </a>
           <!-- <a href="settings.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>System Settings</span>
            </a>
            <a href="reports.php" class="sidebar-item">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Reports & Analytics</span>
            </a> -->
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
            <span class="text-xl font-semibold text-blue-800">Admin Dashboard</span>
            <div class="flex items-center space-x-2">
                <img src="https://placehold.co/30x30/FFB74D/FFFFFF?text=AD" alt="Admin Avatar" class="rounded-full border border-gray-300">
                <span class="text-sm font-medium text-gray-700">Admin</span>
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