        

            
            
            
           
            

    <script>
        // --- Dashboard Logic ---
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarItems = document.querySelectorAll('.sidebar-item');
        const dashboardSections = document.querySelectorAll('.dashboard-section');

        // Toggle sidebar visibility on mobile
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        // Function to show a specific section and update active sidebar item
        function showSection(sectionId) {
            dashboardSections.forEach(section => {
                section.classList.add('hidden'); // Hide all sections
            });
            document.getElementById(sectionId).classList.remove('hidden'); // Show the target section

            sidebarItems.forEach(item => {
                item.classList.remove('active'); // Remove active class from all sidebar items
            });
            document.querySelector(`.sidebar-item[href="#${sectionId}"]`).classList.add('active'); // Add active class to current item

            // Close sidebar on mobile after selection
            if (window.innerWidth < 768) {
                sidebar.classList.add('-translate-x-full');
            }
        }

        // Add click listeners to sidebar items
        sidebarItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault(); // Prevent default link behavior
                const sectionId = item.getAttribute('href').substring(1); // Get section ID from href
                showSection(sectionId);
            });
        });

        // Show overview section by default on load
        document.addEventListener('DOMContentLoaded', () => {
            showSection('overview');
        });
    </script>
</body>
</html>
