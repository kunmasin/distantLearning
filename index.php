<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ahman Pategi University - Distant Learning</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Light green-gray background */
            color: #334155; /* Darker text color */
        }
        /* Custom styles for better aesthetics if needed, though Tailwind covers most */
        .btn-primary {
            @apply bg-green-700 text-white px-6 py-3 rounded-full shadow-lg hover:bg-green-800 transition duration-300 ease-in-out;
        }
        .btn-secondary {
            @apply bg-transparent text-green-700 border border-green-700 px-6 py-3 rounded-full hover:bg-green-50 transition duration-300 ease-in-out;
        }
        .logo{
            width: 10%;
            height: 10%;

        }
    </style>
</head>
<body class="antialiased">

    <!-- Header Section -->
    <header class="bg-white shadow-sm py-4 px-6 md:px-12 fixed w-full z-50">
        <nav class="container mx-auto flex justify-between items-center">
            <div class="flex items-center">
                <!-- University Logo/Name -->
                <a href="#" class="text-2xl font-bold text-green-800 flex items-center">
                    <img src="apu.jpeg" alt="APU Logo" class="mr-2 rounded-full logo">
                    Ahman Pategi University
                </a>
            </div>
            <!-- Desktop Navigation -->
            <ul class="hidden md:flex space-x-8 text-lg font-medium">
                <li><a href="#" class="text-gray-700 hover:text-green-700 transition duration-200">Home</a></li>
                <li><a href="#" class="text-gray-700 hover:text-green-700 transition duration-200">Courses</a></li>
                <li><a href="#" class="text-gray-700 hover:text-green-700 transition duration-200">About Us</a></li>
                <li><a href="#" class="text-gray-700 hover:text-green-700 transition duration-200">Admissions</a></li>
                <li><a href="#" class="text-gray-700 hover:text-green-700 transition duration-200">Contact</a></li>
                <li><a href="login.php" class="btn-primary py-2 px-4 text-base">Login</a></li>
                <li><a href="register.php" class="btn-primary py-2 px-4 text-base">Register</a></li>
            </ul>
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </nav>
        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="hidden md:hidden bg-white mt-4 rounded-lg shadow-md">
            <ul class="flex flex-col space-y-4 p-4">
                <li><a href="#" class="block text-gray-700 hover:text-green-700 transition duration-200">Home</a></li>
                <li><a href="#" class="block text-gray-700 hover:text-green-700 transition duration-200">Courses</a></li>
                <li><a href="#" class="block text-gray-700 hover:text-green-700 transition duration-200">About Us</a></li>
                <li><a href="#" class="block text-gray-700 hover:text-green-700 transition duration-200">Admissions</a></li>
                <li><a href="#" class="block text-gray-700 hover:text-green-700 transition duration-200">Contact</a></li>
                <li><a href="login.php" class="btn-primary block text-center mt-4">Login</a></li>
                <li><a href="register.php" class="btn-primary block text-center mt-4">Register</a></li>

            </ul>
        </div>
    </header>

    <main class="pt-20">
        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-green-600 to-green-800 text-white py-20 px-6 md:px-12 rounded-b-3xl shadow-xl">
            <div class="container mx-auto flex flex-col md:flex-row items-center justify-between gap-10">
                <div class="md:w-1/2 text-center md:text-left">
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6">
                        Learn Anytime, Anywhere with APU Distant Learning
                    </h1>
                    <p class="text-lg md:text-xl mb-8 opacity-90">
                        Unlock your potential with flexible online degree programs and courses designed for your success.
                        Achieve your academic goals without compromising your life commitments.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center md:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="#" class="btn-primary">Explore Courses</a>
                        <a href="#" class="btn-secondary text-white border-white hover:bg-white hover:text-green-700">Apply Now</a>
                    </div>
                </div>
                <div class="md:w-1/2 flex justify-center md:justify-end">
                    <!-- Placeholder Image for online learning -->
                    <img src="apu.jpeg" alt="APU Online Learning" class="rounded-xl shadow-2xl max-w-full h-auto">
                </div>
            </div>
        </section>

        <!-- Why Choose Us Section (Features/Benefits) -->
        <section class="py-16 px-6 md:px-12 bg-white rounded-xl shadow-md mx-auto container mt-10">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-green-800">Why Choose APU Distant Learning?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1: Flexibility -->
                <div class="flex flex-col items-center text-center p-6 bg-green-50 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                    <div class="text-green-600 mb-4">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Flexible Schedule</h3>
                    <p class="text-gray-600">Study at your own pace, on your own time, fitting education around your life and commitments.</p>
                </div>
                <!-- Feature 2: Accessibility -->
                <div class="flex flex-col items-center text-center p-6 bg-green-50 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                    <div class="text-green-600 mb-4">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948.684L10 4l-2 3m-2 3h10a2 2 0 002-2V6a2 2 0 00-2-2H8l-2 3m-2 3v7a3 3 0 003 3h10a3 3 0 003-3V10a3 3 0 00-3-3H9.28a1 1 0 00-.948-.684L7 4l-2 3m-2 3v7a3 3 0 003 3h10a3 3 0 003-3V10a3 3 0 00-3-3H9.28a1 1 0 00-.948-.684L7 4l-2 3"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Global Accessibility</h3>
                    <p class="text-gray-600">Access quality education from anywhere in the world, breaking geographical barriers.</p>
                </div>
                <!-- Feature 3: Quality Education -->
                <div class="flex flex-col items-center text-center p-6 bg-green-50 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                    <div class="text-green-600 mb-4">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.747 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Accredited Programs</h3>
                    <p class="text-gray-600">Benefit from the same rigorous curriculum and esteemed faculty as on-campus students.</p>
                </div>
                <!-- Feature 4: Diverse Programs -->
                <div class="flex flex-col items-center text-center p-6 bg-green-50 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                    <div class="text-green-600 mb-4">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Diverse Course Offerings</h3>
                    <p class="text-gray-600">Choose from a wide range of undergraduate and postgraduate programs across various disciplines.</p>
                </div>
            </div>
        </section>

        <!-- Popular Courses Section -->
        <section class="py-16 px-6 md:px-12 bg-gray-50">
            <div class="container mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-green-800">Our Popular Online Programs</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Course Card 1 -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                        <img src="https://placehold.co/400x250/A7F3D0/047857?text=Computer+Science" alt="Computer Science Course" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2 text-gray-800">B.Sc. Computer Science</h3>
                            <p class="text-gray-600 mb-4">Explore the fundamentals of computing, software development, and data science.</p>
                        </div>
                    </div>
                    <!-- Course Card 2 -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                        <img src="https://placehold.co/400x250/BFDBFE/1D4ED8?text=Business+Admin" alt="Business Administration Course" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2 text-gray-800">B.Sc. Business Administration</h3>
                            <p class="text-gray-600 mb-4">Develop essential management and leadership skills for the modern business world.</p>
                        </div>
                    </div>
                    <!-- Course Card 3 -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                        <img src="https://placehold.co/400x250/FECACA/B91C1C?text=Mass+Comm" alt="Mass Communication Course" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2 text-gray-800">B.A. Mass Communication</h3>
                            <p class="text-gray-600 mb-4">Master the art of communication, journalism, and media studies in the digital age.</p>
                        </div>
                    </div>
                </div>
                <!--<div class="text-center mt-12">
                    <a href="#" class="btn-primary">View All Programs</a>
                </div>-->
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-16 px-6 md:px-12 bg-green-700 text-white rounded-t-3xl shadow-xl">
            <div class="container mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-12">What Our Students Say</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Testimonial 1 -->
                    <div class="bg-green-800 p-8 rounded-lg shadow-lg">
                        <p class="text-lg italic mb-4">"APU's distant learning program allowed me to pursue my degree while managing my full-time job. The flexibility and quality of instruction are truly exceptional!"</p>
                        <p class="font-semibold">- Aisha Bello, B.Sc. Business Admin</p>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="bg-green-800 p-8 rounded-lg shadow-lg">
                        <p class="text-lg italic mb-4">"The online resources and support from lecturers at Ahman Pategi University made my learning experience seamless and highly engaging. I highly recommend it!"</p>
                        <p class="font-semibold">- David Okoro, B.Sc. Computer Science</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action Section (Footer CTA) -->
        <section class="bg-white py-16 px-6 md:px-12">
            <div class="container mx-auto text-center p-10 bg-green-50 rounded-lg shadow-md">
                <h2 class="text-3xl md:text-4xl font-bold text-green-800 mb-6">Ready to Start Your Learning Journey?</h2>
                <p class="text-lg text-gray-700 mb-8">Join thousands of students achieving their dreams with Ahman Pategi University's flexible distant learning programs.</p>
                <a href="#" class="btn-primary">Enroll Now</a>
            </div>
        </section>
    </main>

    <!-- Footer Section -->
    <footer class="bg-gray-900 text-white py-10 px-6 md:px-12 rounded-t-3xl">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <!-- About APU -->
            <div>
                <h3 class="text-xl font-semibold mb-4 text-green-300">Ahman Pategi University</h3>
                <p class="text-gray-400 text-sm">Committed to providing accessible and quality education through innovative distant learning solutions.</p>
            </div>
            <!-- Quick Links -->
            <div>
                <h3 class="text-xl font-semibold mb-4 text-green-300">Quick Links</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white transition duration-200">About Us</a></li>
                    <li><a href="#" class="hover:text-white transition duration-200">Online Courses</a></li>
                    <li><a href="#" class="hover:text-white transition duration-200">Admissions</a></li>
                    <li><a href="#" class="hover:text-white transition duration-200">Student Support</a></li>
                    <li><a href="#" class="hover:text-white transition duration-200">Privacy Policy</a></li>
                </ul>
            </div>
            <!-- Contact Info -->
            <div>
                <h3 class="text-xl font-semibold mb-4 text-green-300">Contact Us</h3>
                <p class="text-gray-400 text-sm">
                    Patigi, Kwara State, Nigeria<br>
                    Email: info@ahmanpategiuni.edu.ng<br>
                    Phone: +234 801 234 5678
                </p>
            </div>
            <!-- Social Media -->
            <div>
                <h3 class="text-xl font-semibold mb-4 text-green-300">Follow Us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646A4.156 4.156 0 0021.608 4.1c-.88.52-1.862.89-2.9 1.09a4.102 4.102 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.102 4.102 0 001.27 5.477A4.072 4.072 0 014 9.404v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07A4.108 4.108 0 007.957 16.5c-4.118 3.23-9.787 4.634-15.034 3.987A11.64 11.64 0 010 17.665a16.635 16.635 0 001.764 2.586z"></path></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.776-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33V22H12c5.523 0 10-4.477 10-10z" clip-rule="evenodd"></path></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-200">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.418 2.86 8.163 6.839 9.504.5.092.682-.217.682-.483 0-.237-.009-.868-.013-1.703-2.782.605-3.369-1.34-3.369-1.34-.454-1.158-1.11-1.465-1.11-1.465-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.529 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.116-4.555-4.95 0-1.093.39-1.988 1.029-2.681-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.025A9.564 9.564 0 0112 6.844c.85.004 1.70.115 2.5.324 1.909-1.296 2.747-1.025 2.747-1.025.546 1.379.202 2.398.099 2.65.64.693 1.029 1.598 1.029 2.681 0 3.841-2.335 4.687-4.565 4.948.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.577.688.483A10.05 10.05 0 0022 12c0-5.523-4.477-10-10-10z" clip-rule="evenodd"></path></svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="text-center text-gray-500 text-sm mt-8">
            &copy; <span id="current-year"></span> Ahman Pategi University. All rights reserved.
        </div>
    </footer>

    <script>
        // Get the current year for the copyright notice
        document.getElementById('current-year').textContent = new Date().getFullYear();

        // Mobile menu toggle functionality
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when a link is clicked (optional, for SPA-like behavior)
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
