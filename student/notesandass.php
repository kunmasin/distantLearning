<?php
// session_start() must be at the very top of your script
session_start();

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
?>
<?php include ("sidebar.php"); ?>

 <!-- Notes & Assignments Section -->
                <section id="notes-assignments" class="dashboard-section">
                    <h2 class="text-2xl font-semibold mb-6 text-gray-800">My Notes & Assignments</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Notes Section -->
                        <div class="bg-white shadow-md rounded-lg p-6">
                            <h3 class="text-xl font-semibold text-blue-700 mb-4">Course Notes</h3>
                            <ul class="space-y-3">
                                <li class="border-b pb-2 last:border-b-0 last:pb-0">
                                    <p class="font-medium text-gray-900">CSC 401: Lecture 1 - Introduction to SE <span class="text-xs text-gray-500 ml-2">(PDF)</span></p>
                                    <a href="#" class="text-blue-600 hover:underline text-sm">Download</a>
                                </li>
                                <li class="border-b pb-2 last:border-b-0 last:pb-0">
                                    <p class="font-medium text-gray-900">MTH 402: Chapter 3 - Optimization Techniques <span class="text-xs text-gray-500 ml-2">(Video)</span></p>
                                    <a href="#" class="text-blue-600 hover:underline text-sm">Watch Video</a>
                                </li>
                                <li class="border-b pb-2 last:border-b-0 last:pb-0">
                                    <p class="font-medium text-gray-900">BUS 403: Case Study Guidelines <span class="text-xs text-gray-500 ml-2">(Doc)</span></p>
                                    <a href="#" class="text-blue-600 hover:underline text-sm">Download</a>
                                </li>
                            </ul>
                        </div>

                        <!-- Assignments Table -->
                        <div class="bg-white shadow-md rounded-lg overflow-hidden">
                            <h3 class="text-xl font-semibold text-blue-700 p-6 pb-4">Upcoming Assignments</h3>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="table-header">Course</th>
                                        <th class="table-header">Assignment</th>
                                        <th class="table-header">Due Date</th>
                                        <th class="table-header">Status</th>
                                        <th class="table-header">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="table-data">CSC 401</td>
                                        <td class="table-data">Project Proposal</td>
                                        <td class="table-data">2025-08-05</td>
                                        <td class="table-data"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span></td>
                                        <td class="table-data">
                                            <button class="text-blue-600 hover:text-blue-900 upload-assignment-btn" data-assignment-id="csc401-proj">Submit</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="table-data">MTH 402</td>
                                        <td class="table-data">Problem Set 3</td>
                                        <td class="table-data">2025-07-30</td>
                                        <td class="table-data"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Overdue</span></td>
                                        <td class="table-data">
                                            <button class="text-blue-600 hover:text-blue-900 upload-assignment-btn" data-assignment-id="mth402-ps3">Submit</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="table-data">BUS 403</td>
                                        <td class="table-data">Case Study Analysis</td>
                                        <td class="table-data">2025-07-20</td>
                                        <td class="table-data"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Graded</span></td>
                                        <td class="table-data">
                                            <button class="text-blue-600 hover:text-blue-900">View Feedback</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
