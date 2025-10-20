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

// Use $_SESSION['id'] for fetching user details, as it's typically the numeric ID
$student_id = $_SESSION['id']; // Student's numeric ID
$fullName = ''; // Initialize student's full name

// Fetch student's full name from the 'student' table
// Bind parameter type should be 'i' for integer ID
$stmt_student_name = $mysqli->prepare("SELECT fullName FROM student WHERE id = ?");
if ($stmt_student_name) {
    $stmt_student_name->bind_param("i", $student_id); // "i" for integer ID
    $stmt_student_name->execute();
    $result_student_name = $stmt_student_name->get_result();
    if ($row_student_name = $result_student_name->fetch_assoc()) {
        $fullName = htmlspecialchars($row_student_name['fullName']);
    }
    $stmt_student_name->close();
} else {
    // Handle error if statement preparation fails
    error_log("Error preparing statement to fetch student name: " . $mysqli->error);
    $registration_message = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative' role='alert'>Error fetching student details.</div>";
}

// --- Course Registration Logic (POST Request) ---
$registration_message = ''; // To store success or error messages

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_course'])) {
    $course_id_to_register = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

    if ($course_id_to_register) {
        // 1. Fetch full course details to ensure data integrity and get lecturer name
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
                $sql_check_duplicate = "SELECT COUNT(*) FROM enrollments WHERE studentName = ? AND course_code = ?";
                $stmt_check_duplicate = $mysqli->prepare($sql_check_duplicate);
                if ($stmt_check_duplicate) {
                    $stmt_check_duplicate->bind_param("ss", $fullName, $course_details['course_code']);
                    $stmt_check_duplicate->execute();
                    $stmt_check_duplicate->bind_result($count);
                    $stmt_check_duplicate->fetch();
                    $stmt_check_duplicate->close();

                    if ($count > 0) {
                        $registration_message = "<script>" . "alert('You are already enrolled in this course (" . htmlspecialchars($course_details['course_code']) . ")')" ." </script>";
                    } else {
                        // 3. Insert into enrollment table
                        // Assuming 'enrollments' table has columns: studentName, course_code, course_title, course_units, lecturerName
                        $sql_insert_enrollment = "INSERT INTO enrollments (studentName, course_code, course_title, course_units, lecturerName) VALUES (?, ?, ?, ?, ?)";
                        $stmt_insert_enrollment = $mysqli->prepare($sql_insert_enrollment);

                        if ($stmt_insert_enrollment) {
                            $stmt_insert_enrollment->bind_param(
                                "sssss", // 5 string parameters
                                $fullName,
                                $course_details['course_code'],
                                $course_details['title'],
                                $course_details['units'],
                                $course_details['lecturerName']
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

// --- Fetch Enrolled Courses for Current User ---
$enrolled_courses = []; // Initialize an empty array to hold enrolled courses

// Ensure $fullName is available before querying for enrolled courses
if (!empty($fullName)) {
    // Assuming 'enrollments' table has 'studentName', 'course_code', 'course_title', 'course_units', 'lecturerName', and 'course_id'
    // Also assuming a 'progress' column for the progress bar, if not, you might need to add it or default it.
    $sql_enrolled_courses = "SELECT  course_code, course_title, course_units, lecturerName AS lecturer_name, 0 AS progress FROM enrollments WHERE studentName = ?";
    $stmt_enrolled_courses = $mysqli->prepare($sql_enrolled_courses);

    if ($stmt_enrolled_courses) {
        $stmt_enrolled_courses->bind_param("s", $fullName);
        $stmt_enrolled_courses->execute();
        $result_enrolled_courses = $stmt_enrolled_courses->get_result();

        if ($result_enrolled_courses) {
            while ($row_enrolled = $result_enrolled_courses->fetch_assoc()) {
                // Add a default progress if no actual progress tracking exists in the DB
                // You might need to adjust this if your 'enrollments' table has a 'progress' column.
                // For now, it defaults to 0 (0%) as indicated by `0 AS progress` in the SQL query.
                $enrolled_courses[] = $row_enrolled;
            }
        } else {
            error_log("Error getting result for enrolled courses: " . $stmt_enrolled_courses->error);
        }
        $stmt_enrolled_courses->close();
    } else {
        error_log("Error preparing statement for enrolled courses: " . $mysqli->error);
    }
}

?>

<?php include("sidebar.php"); ?>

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
                        <th>Lecturer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sn = 1;
                    if ($result_courses_display->num_rows > 0) {
                        while ($row_course = $result_courses_display->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $sn++ . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['course_code']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['title']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['units']) . "</td>";
                            echo "<td>" . htmlspecialchars($row_course['lecturerName']) . "</td>";
                            echo "<td>";
                            echo "<form method='POST' action=''>";
                            echo "<input type='hidden' name='course_id' value='" . htmlspecialchars($row_course['id']) . "'>";
                            echo "<button type='submit' name='register_course' class='bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full shadow-md transition duration-300 ease-in-out transform hover:scale-105'>";
                            echo "Register";
                            echo "</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No courses available for registration.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- My Enrolled Courses Section -->
<section id="my-courses" class="dashboard-section">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">My Enrolled Courses</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (empty($enrolled_courses)): ?>
            <p class="text-gray-600 col-span-full">You are not currently enrolled in any courses.</p>
        <?php else: ?>
            <?php foreach ($enrolled_courses as $course): ?>
                <div class="dashboard-card">
                    <h3 class="text-xl font-semibold text-blue-700 mb-2"><?php echo htmlspecialchars($course['course_code']) . ': ' . htmlspecialchars($course['course_title']); ?></h3>
                    <p class="text-gray-600 text-sm mb-3">Lecturer: <?php echo htmlspecialchars($course['lecturer_name']); ?></p>
                    <div class="progress-bar-container">
                        <!-- Assuming 'progress' is a decimal (e.g., 0.5 for 50%) -->
                        <div class="progress-bar-fill" style="width: <?php echo htmlspecialchars($course['progress'] * 100); ?>%;"></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($course['progress'] * 100); ?>% Completed</p>
                    <button class="btn-primary mt-4 block text-center view-course-content">Go to Course</button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<section id="course-content" class="dashboard-section hidden">
    <h2 id="course-content-title" class="text-2xl font-semibold mb-6 text-gray-800">Course Content: Select a Course</h2>
    <div id="course-content-details" class="bg-white p-6 rounded-lg shadow-md">
        <p class="text-gray-600">Please select a course from "My Courses" to view its content.</p>
    </div>
</section>

<?php
// Close the database connection at the very end of your main file,
// after all data fetching is complete.
$stmt_courses_display->close();
// Only close $mysqli if it's not already closed by other statements, or if this is the last script using it.
// For simplicity here, we'll close it.
$mysqli->close();
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const courseButtons = document.querySelectorAll('.view-course-content');
        const courseContentSection = document.getElementById('course-content');
        const courseContentTitle = document.getElementById('course-content-title');
        const courseContentDetails = document.getElementById('course-content-details');

        courseButtons.forEach(button => {
            button.addEventListener('click', function() {
                const courseId = this.dataset.courseId; // Get the course ID from data-course-id attribute

                // Show the course content section
                courseContentSection.classList.remove('hidden');

                // Update the title immediately
                courseContentTitle.textContent = 'Loading Course Content...';
                courseContentDetails.innerHTML = '<p class="text-gray-600">Fetching content, please wait...</p>';

                // Scroll to the course content section (optional, for better UX)
                courseContentSection.scrollIntoView({ behavior: 'smooth' });

                // Fetch course content using AJAX
                fetch(`get_course_content.php?course_id=${courseId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) {
                            courseContentTitle.textContent = 'Error Loading Course';
                            courseContentDetails.innerHTML = `<p class="text-red-600">${data.error}</p>`;
                        } else {
                            // Update the main title with course name
                            const courseTitle = data.course_details.course_code + ': ' + data.course_details.title;
                            const lecturerName = data.course_details.lecturer_name;
                            courseContentTitle.textContent = `Course Content: ${courseTitle}`;

                            let contentHtml = `<p class="text-gray-600 text-md mb-4">Lecturer: ${lecturerName}</p>`;

                            if (data.content.length > 0) {
                                contentHtml += '<ul class="list-disc pl-5 space-y-2">';
                                data.content.forEach(item => {
                                    contentHtml += `
                                        <li>
                                            <h4 class="font-semibold text-lg text-gray-900">${item.title}</h4>
                                            <div class="text-gray-700 mt-1 prose">${item.content}</div>
                                        </li>
                                    `;
                                });
                                contentHtml += '</ul>';
                            } else {
                                contentHtml += '<p class="text-gray-600">No content available for this course yet.</p>';
                            }
                            courseContentDetails.innerHTML = contentHtml;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching course content:', error);
                        courseContentTitle.textContent = 'Error';
                        courseContentDetails.innerHTML = '<p class="text-red-600">Failed to load course content. Please try again.</p>';
                    });
            });
        });
    });
</script>