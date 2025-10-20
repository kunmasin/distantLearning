<?php
include("config.php");

$course_code = $title = $content   = "";
$course_codeErr = $titleErr = $due_dateErr = $descriptionErr = "";

$sn = 1; 
$sql = " SELECT course_code, title,  content  FROM announcements";

$result = $mysqli->query($sql);   

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_code = test_input($_POST["course_code"]);
    $title = test_input($_POST["title"]);
    $content = test_input($_POST["content"]);
    
    if (!empty($course_code) && !empty($title) && !empty($content)) {
        $stmt = $mysqli->prepare("INSERT INTO announcements (course_code, title, content) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $course_code, $title, $content);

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
 <!-- Post Announcements Section -->
            <section id="announcements" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">Post New Announcement</h2>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <form method="POST">
                        <div class="mb-4">
                            <label for="announcement-title" class="block text-gray-700 text-sm font-bold mb-2">Title:</label>
                            <input type="text" id="announcement-title" name="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="e.g., Important Exam Update">
                        </div>
                        <div class="mb-4">
                            <label for="announcement-course" class="block text-gray-700 text-sm font-bold mb-2">Target Course (Optional):</label>
                            <select id="announcement-course" name="course_code" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="all">All Courses</option>
                                <option value="csc401">CSC 401: Software Engineering</option>
                                <option value="csc305">CSC 305: Data Structures</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="announcement-content" class="block text-gray-700 text-sm font-bold mb-2">Content:</label>
                            <textarea id="announcement-content" name="content" rows="6" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Write your announcement here..."></textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="btn-primary">Post Announcement</button>
                        </div>
                    </form>
                </div>
            </section>
