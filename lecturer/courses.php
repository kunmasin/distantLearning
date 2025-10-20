<?php
// Ensure session is started at the very beginning of the script if not already done in config.php
// session_start(); 

include("config.php"); // Make sure this file contains your database connection ($mysqli)

// Check if the session variable 'fullName' is set
if (!isset($_SESSION['fullName'])) {
    // Redirect or display an error if the lecturer's name is not in the session
    // For now, we'll just exit and display a message. In a real app, you might redirect to a login page.
    echo "Lecturer's full name not found in session. Please log in.";
    exit();
}

$sn = 1;
// Prepare the SQL statement to fetch courses assigned to the lecturer
// Ensure 'lecturerName', 'course_code', 'title', and 'units' are the correct column names in your 'courses' table.
$sql_courses = "SELECT course_code, title, units FROM courses WHERE lecturerName = ?";
$stmt_courses = $mysqli->prepare($sql_courses);

// Check if the prepare statement was successful
if ($stmt_courses === false) {
    die("Error preparing statement: " . $mysqli->error);
}

// Bind the lecturer's full name from the session to the prepared statement
$stmt_courses->bind_param("s", $_SESSION['fullName']);

// Execute the statement
$stmt_courses->execute();

// Get the result set
$result_courses = $stmt_courses->get_result();

// Check for execution errors
if ($result_courses === false) {
    die("Error executing statement or getting result: " . $stmt_courses->error);
}

?>

<?php include ("sidebar.php"); // Include sidebar after PHP logic for better flow ?>

<!-- My Courses Section -->
<section id="my-courses" class="dashboard-section m-4">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">My Assigned Courses</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Course Card 1 -->
        <div class="dashboard-card">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Course Code</th>
                        <th>Course Title</th>
                        <th>Units</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sn = 1; // Reset S/N for the table
                    if ($result_courses->num_rows > 0) {
                        // Loop through each row fetched from the database
                        while ($row_courses = $result_courses->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $sn++ . "</td>";
                            // Access data using $row_courses array, with correct column names
                            echo "<td>" . htmlspecialchars($row_courses['course_code']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_courses['title']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_courses['units']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        // Display message if no courses are found, with correct colspan
                        echo "<tr><td colspan='4'>No courses assigned to you.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- Add more course cards as needed -->
    </div>
</section>

<?php
// Close the statement and connection after use
$stmt_courses->close();
$mysqli->close();
?>
