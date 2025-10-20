<?php
// session_start() must be at the very top of your script

// Include database connection
include("config.php"); // Make sure this path is correct

// --- Authentication and User Data Retrieval ---
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php"); // Redirect to your login page
    exit();
}

$user_id = $_SESSION['id'];
$fullName = "Student"; // Default value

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

// --- Fetch Course Codes from Assignments Table ---
$courses = [];
$stmt_courses = $mysqli->prepare("SELECT DISTINCT course_code FROM assignments ORDER BY course_code ASC");
if ($stmt_courses) {
    $stmt_courses->execute();
    $result_courses = $stmt_courses->get_result();
    while ($row_course = $result_courses->fetch_assoc()) {
        $courses[] = htmlspecialchars($row_course['course_code']); // Sanitize output
    }
    $stmt_courses->close();
} else {
    error_log("Failed to prepare statement to fetch course codes: " . $mysqli->error);
}

// --- Handle Form Submission (if POST request) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get and sanitize form data
    $course_code = isset($_POST['course_code']) ? $mysqli->real_escape_string($_POST['course_code']) : '';
    $submission_type = isset($_POST['submission_type']) ? $mysqli->real_escape_string($_POST['submission_type']) : '';
    $submission_notes = isset($_POST['submission_notes']) ? $mysqli->real_escape_string($_POST['submission_notes']) : '';

    // Basic validation
    if (empty($course_code) || empty($submission_type) || !isset($_FILES['uploaded_file'])) {
        $_SESSION['message'] = "Please fill in all required fields and upload a file.";
        $_SESSION['message_type'] = "error";
    } else {
        // 2. Handle File Upload
        $target_dir = "uploads/assignments/"; // Directory where files will be stored. Make sure this directory exists and is writable!
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true); // Create directory if it doesn't exist
        }

        $uploaded_file = $_FILES['uploaded_file'];
        $file_name = basename($uploaded_file["name"]);
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION)); // Use $file_name for extension

        // Generate a unique file name to prevent overwrites and security issues
        $unique_file_name = uniqid() . '_' . preg_replace("/[^a-zA-Z0-9.\-]/", "_", $file_name);
        $target_file_unique = $target_dir . $unique_file_name;

        // Check file size (10MB limit)
        if ($uploaded_file["size"] > 10000000) {
            $_SESSION['message'] = "Sorry, your file is too large. Max 10MB allowed.";
            $_SESSION['message_type'] = "error";
            $uploadOk = 0;
        }

        // Allow certain file formats
        $allowed_types = array("pdf", "docx", "txt", "jpg", "png");
        if (!in_array($fileType, $allowed_types)) {
            $_SESSION['message'] = "Sorry, only PDF, DOCX, TXT, JPG, PNG files are allowed.";
            $_SESSION['message_type'] = "error";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            // Error already set, do nothing more here
        } else {
            // Try to upload file
            if (move_uploaded_file($uploaded_file["tmp_name"], $target_file_unique)) {
                // File successfully uploaded, now insert into database
                $file_path = $target_file_unique; // Path to be stored in DB

                // 3. Insert into student_ass table
                // Assuming your student_ass table has columns: student_id, course_code, submission_type, file_path, notes, submission_date
                $insert_stmt = $mysqli->prepare("INSERT INTO student_ass (student_id, course_code, submission_type, file_path, notes, submission_date) VALUES (?, ?, ?, ?, ?, NOW())");

                if ($insert_stmt) {
                    $insert_stmt->bind_param("issss", $user_id, $course_code, $submission_type, $file_path, $submission_notes);

                    if ($insert_stmt->execute()) {
                        $_SESSION['message'] = "Your submission has been uploaded successfully!";
                        $_SESSION['message_type'] = "success";
                    } else {
                        $_SESSION['message'] = "Error: Could not save submission to database. " . $insert_stmt->error;
                        $_SESSION['message_type'] = "error";
                        // If DB insert fails, consider deleting the uploaded file to avoid orphaned files
                        unlink($file_path);
                    }
                    $insert_stmt->close();
                } else {
                    $_SESSION['message'] = "Error preparing database statement: " . $mysqli->error;
                    $_SESSION['message_type'] = "error";
                    // If statement preparation fails, delete the uploaded file
                    unlink($file_path);
                }
            } else {
                $_SESSION['message'] = "Sorry, there was an error uploading your file.";
                $_SESSION['message_type'] = "error";
            }
        }
    }
    // Redirect to self to clear POST data and display message
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<?php include("sidebar.php"); ?>

    <?php
    // Display session messages
    if (isset($_SESSION['message'])) {
        $message_class = ($_SESSION['message_type'] == "success") ? "bg-green-100 border border-green-400 text-green-700" : "bg-red-100 border border-red-400 text-red-700";
        echo '<div class="' . $message_class . ' px-4 py-3 rounded relative mb-4" role="alert">';
        echo '<strong class="font-bold">' . ucfirst($_SESSION['message_type']) . '!</strong> ';
        echo '<span class="block sm:inline">' . htmlspecialchars($_SESSION['message']) . '</span>';
        echo '<span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.style.display=\'none\';">';
        echo '<svg class="fill-current h-6 w-6 text-' . ($_SESSION['message_type'] == "success" ? "green" : "red") . '-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.103l-2.651 2.646a1.2 1.2 0 1 1-1.697-1.697L8.303 9.406l-2.646-2.651a1.2 1.2 0 1 1 1.697-1.697L10 7.709l2.651-2.646a1.2 1.2 0 0 1 1.697 1.697L11.697 9.406l2.651 2.646a1.2 1.2 0 0 1 0 1.697z"/></svg>';
        echo '</span>';
        echo '</div>';
        unset($_SESSION['message']); // Clear the message after displaying
        unset($_SESSION['message_type']); // Clear the message type
    }
    ?>

    <section id="upload-assignments" class="dashboard-section">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Upload Assignment / Test Answer</h2>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <form id="upload-form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label for="upload-course" class="block text-gray-700 text-sm font-bold mb-2">Select Course:</label>
                    <select id="upload-course" name="course_code" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        <option value="">-- Select Course --</option>
                        <?php
                        foreach ($courses as $course_code) {
                            echo "<option value=\"{$course_code}\">" . strtoupper($course_code) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="upload-type" class="block text-gray-700 text-sm font-bold mb-2">Submission Type:</label>
                    <select id="upload-type" name="submission_type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        <option value="">-- Select Type --</option>
                        <option value="assignment">Assignment</option>
                        <option value="test-answer">Test Answer</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="upload-file" class="block text-gray-700 text-sm font-bold mb-2">Upload File:</label>
                    <input type="file" id="upload-file" name="uploaded_file" class="block w-full text-sm text-gray-700
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100" required>
                    <p class="text-xs text-gray-500 mt-1">Max file size: 10MB. Allowed formats: PDF, DOCX, TXT, JPG, PNG.</p>
                </div>
                <div class="mb-6">
                    <label for="submission-notes" class="block text-gray-700 text-sm font-bold mb-2">Notes (Optional):</label>
                    <textarea id="submission-notes" name="submission_notes" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Add any comments or notes for your submission"></textarea>
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit" class="btn-primary bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Submit File</button>
                </div>
            </form>
        </div>
    </section>
</div>

</body>
</html>