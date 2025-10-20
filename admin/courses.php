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

$lecturer = [];
// It's good practice to use prepared statements even for simple selects if there's any dynamic part or to prevent unexpected errors.
// But for a simple SELECT * FROM table, a direct query is often used.
$result = $mysqli->query("SELECT fullName FROM lecturer");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $lecturer[] = $row['fullName'];
    }
} else {
    // Handle error if query fails
    $message = "<div class='alert alert-danger'>Error fetching lecturer data: " . $mysqli->error . "</div>";
}


$course_code = $title = $lecturerName  = $units = "";
$course_codeErr = $titleErr = $lecturerNameErr = $unitsErr = "";

$sn = 1; 
$sql = " SELECT course_code, title,  lecturerName, units  FROM courses";

$result = $mysqli->query($sql);   

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_code = test_input($_POST["course_code"]);
    $title = test_input($_POST["title"]);
    $lecturerName = test_input($_POST["lecturerName"]);
    $units = test_input($_POST["course_units"]);
    
    if (!empty($course_code) && !empty($title) && !empty($lecturerName)) {
        $stmt = $mysqli->prepare("INSERT INTO courses (course_code, title, lecturerName, units) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $course_code, $title, $lecturerName, $units);

        if ($stmt->execute()) {
            echo "<script>alert('Record inserted successfully.');</script>";
        } else {
            echo "<script>alert('Insert failed: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill all fields');</script>";
    }
}
?>

<?php include ("sidebar.php"); ?>

   <!-- Manage Courses Section -->
            <section id="manage-courses" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Manage Courses</h2>
                <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                    <h3 class="text-xl font-semibold text-blue-700 mb-4">Add New Course</h3>
                    <form method="POST">
                        <div class="mb-4">
                            <label for="course-code" class="block text-gray-700 text-sm font-bold mb-2">Course Code:</label>
                            <input type="text" id="course-code" name="course_code" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="e.g., CSC 401">
                        </div>
                        <div class="mb-4">
                            <label for="course-title" class="block text-gray-700 text-sm font-bold mb-2">Course Title:</label>
                            <input type="text" id="course-title" name="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="e.g., Software Engineering">
                        </div>
                        <div class="mb-4">
                            <label for="course-units" class="block text-gray-700 text-sm font-bold mb-2">Course Unit:</label>
                            <input type="text" id="course_units" name="course_units" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="e.g., 1, 2, 3 ...">
                        </div>
                        <div class="mb-4">
                            <label for="course-lecturer" class="block text-gray-700 text-sm font-bold mb-2">Assigned Lecturer:</label>
                            <select id="course-lecturer" name="lecturerName" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="">Select Lecturer</option>
                                <?php foreach ($lecturer as $fullNameOption) : ?>
                                    <option value="<?= htmlspecialchars($fullNameOption) ?>"><?= htmlspecialchars($fullNameOption) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="btn btn-primary">Add Course</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white shadow-md rounded-lg overflow-hidden mt-8">
                    <h3 class="text-xl font-semibold text-blue-700 p-6 pb-4">Existing Courses</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="table-header">ID</th>
                                    <th class="table-header">Course Code</th>
                                    <th class="table-header">Course Title</th>
                                    <th class="table-header">Lecturer Name</th>
                                    <th class="table-header">Units</th>
                                </tr>
                            </thead>
                           <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $sn++; ?></td>
                                    <td><?= htmlspecialchars($row['course_code'])?></td>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['lecturerName']) ?></td>
                                    <td><?= htmlspecialchars($row['units']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No existing course.</td></tr>
                        <?php endif; ?>
                        </tbody>
                        </table>
                </div>
            </section>
