<?php include ("sidebar.php"); ?>
 
 <!-- Upload Assignments & Test Answer Section -->
                <section id="upload-assignments" class="dashboard-section">
                    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Upload Assignment / Test Answer</h2>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <form id="upload-form">
                            <div class="mb-4">
                                <label for="upload-course" class="block text-gray-700 text-sm font-bold mb-2">Select Course:</label>
                                <select id="upload-course" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="">-- Select Course --</option>
                                    <option value="csc401">CSC 401: Software Engineering</option>
                                    <option value="mth402">MTH 402: Numerical Analysis</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="upload-type" class="block text-gray-700 text-sm font-bold mb-2">Submission Type:</label>
                                <select id="upload-type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="">-- Select Type --</option>
                                    <option value="assignment">Assignment</option>
                                    <option value="test-answer">Test Answer</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="upload-file" class="block text-gray-700 text-sm font-bold mb-2">Upload File:</label>
                                <input type="file" id="upload-file" class="block w-full text-sm text-gray-700
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100" required>
                                <p class="text-xs text-gray-500 mt-1">Max file size: 10MB. Allowed formats: PDF, DOCX, TXT, JPG, PNG.</p>
                            </div>
                            <div class="mb-6">
                                <label for="submission-notes" class="block text-gray-700 text-sm font-bold mb-2">Notes (Optional):</label>
                                <textarea id="submission-notes" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Add any comments or notes for your submission"></textarea>
                            </div>
                            <div class="flex items-center justify-between">
                                <button type="submit" class="btn-primary">Submit File</button>
                            </div>
                        </form>
                    </div>
                </section>
