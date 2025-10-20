<?php
include("config.php"); // Make sure this file contains your database connection ($mysqli)

?>
<?php include ("sidebar.php"); ?>
       <!-- Dashboard Content -->
        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            <h1 class="text-3xl font-bold mb-8 text-blue-800">Welcome, Dr. Aminu!</h1>

            <!-- Overview Section -->
            <section id="overview" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Dashboard Overview</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Courses Taught</h3>
                        <p class="text-3xl font-bold text-gray-900">3</p>
                        <p class="text-gray-500">Active courses this semester</p>
                    </div>
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Pending Submissions</h3>
                        <p class="text-3xl font-bold text-red-600">15</p>
                        <p class="text-gray-500">Assignments to grade</p>
                    </div>
                    <div class="dashboard-card">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Total Students</h3>
                        <p class="text-3xl font-bold text-green-600">120</p>
                        <p class="text-gray-500">Across all your courses</p>
                    </div>
                </div>

                <div class="mt-10">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">Recent Activity</h3>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <ul class="space-y-3">
                            <li class="border-b pb-2 last:border-b-0 last:pb-0">
                                <p class="font-medium text-gray-900">New submission for CSC 401 - Project Proposal</p>
                                <p class="text-sm text-gray-600">Aisha Bello submitted her project. <span class="text-xs text-gray-500">5 minutes ago</span></p>
                            </li>
                            <li class="border-b pb-2 last:border-b-0 last:pb-0">
                                <p class="font-medium text-gray-900">Question on MTH 402 - Problem Set 3</p>
                                <p class="text-sm text-gray-600">From David Okoro. <span class="text-xs text-gray-500">1 hour ago</span></p>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>