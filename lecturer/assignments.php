<?php
include("config.php");

$course_code = $title = $due_date  = $description = "";
$course_codeErr = $titleErr = $due_dateErr = $descriptionErr = "";

$sn = 1; 
$sql = " SELECT course_code, title,  due_date, description  FROM assignments";

$result = $mysqli->query($sql);   

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_code = test_input($_POST["course_code"]);
    $title = test_input($_POST["title"]);
    $due_date = test_input($_POST["due_date"]);
    $description = test_input($_POST["description"]);
    
    if (!empty($course_code) && !empty($title) && !empty($due_date) && !empty($description)) {
        $stmt = $mysqli->prepare("INSERT INTO assignments (course_code, title, due_date, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $course_code, $title, $due_date, $description);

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

 <!-- Manage Assignments Section -->
            <section id="manage-assignments" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Manage Assignments</h2>
                <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                    <h3 class="text-xl font-semibold text-blue-700 mb-4">Create New Assignment</h3>
                    <form method="POST">
                        <div class="mb-4">
                            <label for="assign-course" class="block text-gray-700 text-sm font-bold mb-2">Course:</label>
                            <select id="assign-course" name="course_code" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="">Select Course</option>
                                <option value="csc401">CSC 401: Software Engineering</option>
                                <option value="csc305">CSC 305: Data Structures</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="assign-title" class="block text-gray-700 text-sm font-bold mb-2">Assignment Title:</label>
                            <input type="text" id="assign-title" name="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="e.g., Project Proposal">
                        </div>
                        <div class="mb-4">
                            <label for="assign-due-date" class="block text-gray-700 text-sm font-bold mb-2">Due Date:</label>
                            <input type="date" id="assign-due-date" name="due_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        <div class="mb-4">
                            <label for="assign-description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
                            <textarea id="assign-description" rows="4" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Assignment details and requirements"></textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="btn-primary">Create Assignment</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white shadow-md rounded-lg overflow-hidden mt-8">
                    <h3 class="text-xl font-semibold text-blue-700 p-6 pb-4">Existing Assignments</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="table-header">ID</th>
                                    <th class="table-header">Course Code</th>
                                    <th class="table-header">Assignment Title</th>
                                    <th class="table-header">Due Date</th>
                                    <th class="table-header">Description</th>
                                </tr>
                            </thead>
                           <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $sn++; ?></td>
                                    <td><?= htmlspecialchars($row['course_code'])?></td>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['due_date']) ?></td>
                                    <td><?= htmlspecialchars($row['description']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No existing assignments.</td></tr>
                        <?php endif; ?>
                        </tbody>
                        </table>
                </div>
            </section>
