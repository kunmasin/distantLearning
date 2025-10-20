<?php


// Include database connection
include("config.php"); // Make sure this path is correct and it initializes $mysqli

// --- Authentication and User Data Retrieval ---
// Check if the user is logged in (student)
if (!isset($_SESSION['id'])) {
    // If not logged in, redirect to the login page
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['id']; // Student's numeric ID
$fullName = ''; // Initialize student's full name
$matricNumber = ''; // Initialize matric number

// Fetch student's full name AND matric number from the 'student' table
$stmt_student_details = $mysqli->prepare("SELECT fullName, matricNumber FROM student WHERE id = ?");
if ($stmt_student_details) {
    $stmt_student_details->bind_param("i", $student_id); // "i" for integer ID
    $stmt_student_details->execute();
    $result_student_details = $stmt_student_details->get_result();
    if ($row_student_details = $result_student_details->fetch_assoc()) {
        $fullName = htmlspecialchars($row_student_details['fullName']);
        $matricNumber = htmlspecialchars($row_student_details['matricNumber']); // Fetch matric number
    }
    $stmt_student_details->close();
} else {
    // Handle error if statement preparation fails
    error_log("Error preparing statement to fetch student details: " . $mysqli->error);
    $grade_fetch_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Error fetching student details.</div>";
}

// --- Function to calculate Grade Letter ---
function calculateGradeLetter($score) {
    if ($score >= 70 && $score <= 100) {
        return 'A';
    } elseif ($score >= 60 && $score <= 69) {
        return 'B';
    } elseif ($score >= 50 && $score <= 59) {
        return 'C';
    } elseif ($score >= 45 && $score <= 49) {
        return 'D';
    } elseif ($score >= 0 && $score <= 44) {
        return 'F';
    } else {
        return 'N/A'; // Not Applicable for scores outside 0-100 range
    }
}

// --- Fetch Grades Logic ---
$student_grades = []; // Initialize an empty array to hold the fetched grade data
$grade_fetch_message = ''; // Message for grade fetching status

// Only attempt to fetch grades if the student's matric number is successfully retrieved
if (!empty($matricNumber)) {
    // Prepare the SQL statement to fetch grades for the current student using matricNumber
    // Assuming 'grade' table has columns: matricNumber, course, score
    $sql_grades = "SELECT course, score, grade_type FROM grade WHERE matricNumber = ?";
    $stmt_grades = $mysqli->prepare($sql_grades);

    if ($stmt_grades) {
        $stmt_grades->bind_param("s", $matricNumber); // Bind student's matric number (string)
        $stmt_grades->execute();
        $result_grades = $stmt_grades->get_result();

        if ($result_grades) {
            while ($row_grade = $result_grades->fetch_assoc()) {
                // Calculate the grade letter based on the 'score'
                $row_grade['grade_letter'] = calculateGradeLetter($row_grade['score']);
                $student_grades[] = $row_grade;
            }
        } else {
            error_log("Error getting result for student grades: " . $stmt_grades->error);
            $grade_fetch_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Error retrieving your grades.</div>";
        }
        $stmt_grades->close();
    } else {
        error_log("Error preparing statement for student grades: " . $mysqli->error);
        $grade_fetch_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Failed to prepare grade fetching statement.</div>";
    }
} else {
    $grade_fetch_message = "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative' role='alert'>Could not retrieve your matric number to fetch grades. Please ensure you are logged in correctly.</div>";
}

?>

<?php include ("sidebar.php"); ?>

<!-- Grades Section -->
<section id="grades" class="dashboard-section">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">My Grades</h2>
    <?php
    // Display grade fetch message if set
    if (!empty($grade_fetch_message)) {
        echo $grade_fetch_message;
    }
    ?>
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade Type</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($student_grades)): ?>
                    <tr>
                        <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center">No grades found for you at this time.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($student_grades as $grade): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($grade['course']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($grade['score']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($grade['grade_letter']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($grade['grade_type']); ?></td>

                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
// Close the database connection at the very end of your main file,
// after all data fetching is complete.
// Ensure $mysqli is still open before trying to close it.
if ($mysqli && !$mysqli->connect_error) {
    $mysqli->close();
}
?>
