<?php
include("config.php"); // Make sure this file contains your database connection ($mysqli)

$message = ""; // Initialize message variable

// Fetch all matriculation numbers from the student table
$students = [];
// It's good practice to use prepared statements even for simple selects if there's any dynamic part or to prevent unexpected errors.
// But for a simple SELECT * FROM table, a direct query is often used.
$result = $mysqli->query("SELECT matricNumber FROM student");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row['matricNumber'];
    }
} else {
    // Handle error if query fails
    $message = "<div class='alert alert-danger'>Error fetching student data: " . $mysqli->error . "</div>";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check if the necessary POST data exists
    if (isset($_POST['matricNumber']) && isset($_POST['course']) && isset($_POST['score']) && isset($_POST['grade_type'])) {
        $matricNumber = $_POST['matricNumber'];
        $course = $_POST['course'];
        $score = $_POST['score'];
        $grade_type = $_POST['grade_type'];

        // Validate inputs (add more robust validation as needed)
        if (empty($matricNumber) || empty($course) || $score === '' || empty($grade_type) ) {
            $message = "<div class='alert alert-danger'>Please fill in all fields for grade submission.</div>";
        } elseif (!is_numeric($score)) {
            $message = "<div class='alert alert-danger'>Score must be a numeric value.</div>";
        } else {
            // Prepare the INSERT statement
            $stmt = $mysqli->prepare("INSERT INTO grade (matricNumber, course, score, grade_type) VALUES (?, ?, ?, ?)");

            if ($stmt) {
                // Bind parameters
                // "s" for string, "i" for integer, "d" for double
                $stmt->bind_param("ssis", $matricNumber, $course,  $score, $grade_type); // Assuming score is an integer

                // Execute the statement
                if ($stmt->execute()) {
                    $message = "<div class='alert alert-success'>Grade submitted successfully for " . htmlspecialchars($matricNumber) . ".</div>";
                } else {
                    $message = "<div class='alert alert-danger'>Error submitting grade: " . $stmt->error . "</div>";
                }
                $stmt->close();
            } else {
                $message = "<div class='alert alert-danger'>Error preparing statement: " . $mysqli->error . "</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-danger'>Invalid form submission. Please provide matric number, course, and score.</div>";
    }
}
?>

<?php include("sidebar.php"); ?>

<section id="grade-submissions" class="dashboard-section">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Grade Student Submissions</h2>

    <?php echo $message; // Display messages here ?>

    <form method="POST">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="">
                    <tr>
                        <th>Matric Number</th>
                        <th>Course</th>
                        <th>Score</th>
                        <th>Grade Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="matricNumber" id="matricNumberSelect" class="form-control" required>
                                <option value="">Select Matric Number</option>
                                <?php foreach ($students as $matricNumberOption) : ?>
                                    <option value="<?= htmlspecialchars($matricNumberOption) ?>"><?= htmlspecialchars($matricNumberOption) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="course" id="courseSelect" class="form-control" required>
                                <option value="">Select Course</option>
                                <option value="COS 409">COS 409</option>
                                <option value="CSC 402">CSC 402</option>
                                <option value="SEN 410">SEN 410</option>
                                <option value="INS 401">INS 401</option>
                                <option value="ENT 404">ENT 404</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="score" class="form-control" placeholder="Enter Score" required>
                        </td>

                        <td>
                            <select id="" required name="grade_type">
                                <option value="Assignment">Assignment</option>
                                <option value="Test">Test</option>
                                <option value="Exam">Exam</option>
                            </select>
                        </td>

                    </tr>
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-success">Submit Grade</button>
    </form>
</section>