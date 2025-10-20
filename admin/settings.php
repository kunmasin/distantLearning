  <?php include ("sidebar.php"); ?>
<!-- System Settings Section -->
            <section id="system-settings" class="dashboard-section">
                <h2 class="text-2xl font-semibold mb-6 text-gray-800">System Settings</h2>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold text-blue-700 mb-4">Platform Configuration</h3>
                    <form>
                        <div class="mb-4">
                            <label for="platform-name" class="block text-gray-700 text-sm font-bold mb-2">Platform Name:</label>
                            <input type="text" id="platform-name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="APU Distant Learning Portal">
                        </div>
                        <div class="mb-4">
                            <label for="registration-status" class="block text-gray-700 text-sm font-bold mb-2">Student Registration:</label>
                            <select id="registration-status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="open">Open</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="btn-primary">Save Settings</button>
                        </div>
                    </form>
                    <div class="mt-8">
                        <h3 class="text-xl font-semibold text-blue-700 mb-4">Audit Logs</h3>
                        <p class="text-gray-700">View system activity and user actions for security and compliance.</p>
                        <button class="btn-secondary mt-4">View Audit Logs</button>
                    </div>
                </div>
            </section>
