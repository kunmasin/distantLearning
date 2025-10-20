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

// Corrected: Use $_SESSION['id'] for fetching user details, as it's typically the numeric ID
$student_id = $_SESSION['id']; // Student's numeric ID
$fullName = ''; // Initialize student's full name

// Fetch student's full name from the 'student' table
// Bind parameter type should be 'i' for integer ID
$stmt_student_name = $mysqli->prepare("SELECT fullName FROM student WHERE id = ?");
if ($stmt_student_name) {
    $stmt_student_name->bind_param("i", $student_id); // Corrected: "i" for integer ID
    $stmt_student_name->execute();
    $result_student_name = $stmt_student_name->get_result();
    if ($row_student_name = $result_student_name->fetch_assoc()) {
        $fullName = htmlspecialchars($row_student_name['fullName']); // Corrected: $row_student_name, not $row_studentName
    }
    $stmt_student_name->close();
} else {
    // Handle error if statement preparation fails
    error_log("Error preparing statement to fetch student name: " . $mysqli->error);
    // You might want to display a user-friendly error or redirect
    $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Error fetching student details.</div>";
}

// --- Course Registration Logic (POST Request) ---
$registration_message = ''; // To store success or error messages

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_course'])) {
    $course_id_to_register = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

    if ($course_id_to_register) {
        // 1. Fetch full course details to ensure data integrity and get lecturer name
        // IMPORTANT: Ensure 'id', 'course_code', 'title', 'units', and 'lecturerName' are the correct column names in your 'courses' table.
        $sql_fetch_course = "SELECT id, course_code, title, units, lecturerName FROM courses WHERE id = ?";
        $stmt_fetch_course = $mysqli->prepare($sql_fetch_course);

        if ($stmt_fetch_course) {
            $stmt_fetch_course->bind_param("i", $course_id_to_register);
            $stmt_fetch_course->execute();
            $result_fetch_course = $stmt_fetch_course->get_result();
            $course_details = $result_fetch_course->fetch_assoc();
            $stmt_fetch_course->close();

            if ($course_details) {
                // 2. Check for duplicate enrollment using studentName and course_code
                // Corrected: bind_param types and variables for duplicate check
                $sql_check_duplicate = "SELECT COUNT(*) FROM enrollments WHERE studentName = ? AND course_code = ?";
                $stmt_check_duplicate = $mysqli->prepare($sql_check_duplicate);
                if ($stmt_check_duplicate) {
                    $stmt_check_duplicate->bind_param("ss", $fullName, $course_details['course_code']); // Corrected: "ss" for two strings
                    $stmt_check_duplicate->execute();
                    $stmt_check_duplicate->bind_result($count);
                    $stmt_check_duplicate->fetch();
                    $stmt_check_duplicate->close();

                    if ($count > 0) {
                        $registration_message = "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative' role='alert'>You are already enrolled in this course (" . htmlspecialchars($course_details['course_code']) . ").</div>";
                    } else {
                        // 3. Insert into enrollment table
                        // Corrected: The INSERT statement should match the variables being bound.
                        // Based on the user's previous INSERT statement, it expects 5 values.
                        $sql_insert_enrollment = "INSERT INTO enrollments (studentName, course_code, course_title, course_units, lecturerName) VALUES (?, ?, ?, ?, ?)";
                        $stmt_insert_enrollment = $mysqli->prepare($sql_insert_enrollment);

                        if ($stmt_insert_enrollment) {
                            // Corrected: bind_param types and variables to match the 5 placeholders in INSERT statement
                            // All are strings based on the column names provided in the INSERT.
                            $stmt_insert_enrollment->bind_param(
                                "sssss", // 5 string parameters
                                $fullName, // 1st: studentName
                                $course_details['course_code'], // 2nd: course_code
                                $course_details['title'], // 3rd: course_title
                                $course_details['units'], // 4th: course_units (bound as string)
                                $course_details['lecturerName'] // 5th: lecturerName
                            );

                            if ($stmt_insert_enrollment->execute()) {
                                $registration_message = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative' role='alert'>Course '" . htmlspecialchars($course_details['title']) . "' registered successfully!</div>";
                            } else {
                                $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Error registering course: " . $stmt_insert_enrollment->error . "</div>";
                                error_log("Error inserting into enrollment: " . $stmt_insert_enrollment->error);
                            }
                            $stmt_insert_enrollment->close();
                        } else {
                            $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Failed to prepare enrollment statement.</div>";
                            error_log("Error preparing enrollment statement: " . $mysqli->error);
                        }
                    }
                } else {
                    $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Failed to check for duplicate enrollment.</div>";
                    error_log("Error preparing duplicate check statement: " . $mysqli->error);
                }
            } else {
                $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Course not found.</div>";
            }
        } else {
            $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Failed to prepare course fetch statement.</div>";
            error_log("Error preparing course fetch statement: " . $mysqli->error);
        }
    } else {
        $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Invalid course ID provided.</div>";
    }
}


// --- Fetch Available Courses for Display ---
// Prepare the SQL statement to fetch all available courses for registration
// IMPORTANT: Ensure 'id', 'course_code', 'title', 'units', and 'lecturerName' are the correct column names in your 'courses' table.
$sql_courses_display = "SELECT id, course_code, title, units, lecturerName FROM courses";
$stmt_courses_display = $mysqli->prepare($sql_courses_display);

if ($stmt_courses_display === false) {
    die("Error preparing statement for course display: " . $mysqli->error);
}

$stmt_courses_display->execute();
$result_courses_display = $stmt_courses_display->get_result();

if ($result_courses_display === false) {
    die("Error executing statement or getting result for course display: " . $stmt_courses_display->error);
}

?>

<?php include ("sidebar.php"); ?>

<!-- Register Course Section -->
<section id="register-course" class="dashboard-section">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Register for New Courses</h2>

    <?php
    // Display registration message if set
    if (!empty($registration_message)) {
        echo $registration_message;
    }
    ?>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-blue-700 mb-4">Available Courses for Registration</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Course Code</th>
                        <th>Course Title</th>
                        <th>Units</th>
                        <th>Lecturer</th> <!-- Added Lecturer column -->
                        <th>Action</th> <!-- Changed to Action for the button -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sn = 1; // Reset S/N for the table
                    if ($result_courses_display->num_rows > 0) {
                        while ($row_course = $result_courses_display->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $sn++ . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['course_code']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['title']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['units']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['lecturerName']) . "</td>"; // Display lecturer
                            echo "<td>";
                            // Each register button is now part of a form
                            echo "<form method='POST' action=''>"; // Action can be empty to post to self
                            echo "<input type='hidden' name='course_id' value='" . htmlspecialchars($row_course['id']) . "'>";
                            echo "<button type='submit' name='register_course' class='bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full shadow-md transition duration-300 ease-in-out transform hover:scale-105'>";
                            echo "Register";
                            echo "</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No courses available for registration.</td></tr>"; // Adjusted colspan
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php
// Close the statement and connection after use
$stmt_courses_display->close();
$mysqli->close();
?>
