<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Waste Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Truck driving with slow-down */
        @keyframes drive {
            0% {
                left: -80px;
            }

            35% {
                left: 40%;
            }

            45% {
                left: 40%;
            }

            65% {
                left: 70%;
            }

            75% {
                left: 70%;
            }

            100% {
                left: 100%;
            }
        }

        /* Truck bounce */
        @keyframes bounce {

            0%,
            100% {
                margin-top: 0px;
            }

            50% {
                margin-top: -6px;
            }
        }

        .truck {
            position: absolute;
            top: 50%;
            transform: translateY(-60%) scaleX(-1);
            animation:
                drive 18s linear infinite,
                bounce 1.5s ease-in-out infinite;
        }

        /* Road animation */
        @keyframes roadMove {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-200px);
            }
        }

        .road-line {
            position: absolute;
            top: 50%;
            width: 200%;
            height: 4px;
            background: repeating-linear-gradient(to right,
                    white 0px,
                    white 40px,
                    transparent 40px,
                    transparent 80px);
            animation: roadMove 5.5s linear infinite;
        }

        /* Garbage bins */
        .bin {
            position: absolute;
            bottom: 12px;
            font-size: 30px;
        }

        .bin1 {
            left: 40%;
            animation: lift1 18s linear infinite;
        }

        .bin2 {
            left: 70%;
            animation: lift2 18s linear infinite;
        }

        /* Bin lifting animation */
        @keyframes lift1 {

            0%,
            35% {
                transform: translateY(0);
                opacity: 1;
            }

            40% {
                transform: translateY(-60px);
                opacity: 1;
            }

            45%,
            100% {
                transform: translateY(-80px);
                opacity: 0;
            }
        }

        @keyframes lift2 {

            0%,
            65% {
                transform: translateY(0);
                opacity: 1;
            }

            70% {
                transform: translateY(-60px);
                opacity: 1;
            }

            75%,
            100% {
                transform: translateY(-80px);
                opacity: 0;
            }
        }
    </style>



</head>

<body class="bg-green-50 font-sans">

    <!-- Navbar -->
    <nav class="bg-green-700 text-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col md:flex-row md:justify-between md:items-center">
            <h1 class="text-xl font-bold text-center md:text-left">Waste Management System</h1>

            <div class="flex flex-wrap justify-center gap-3 mt-3 md:mt-0">
                <a href="#home" class="hover:underline">Home</a>
                <a href="#report" class="hover:underline">Report Waste</a>
                <a href="#schedule" class="hover:underline">Collection Schedule</a>
                <a href="#about" class="hover:underline">About</a>
                <a href="login.php" class="bg-white text-green-700 px-3 py-1 rounded hover:bg-gray-100">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Landing Section -->
    <section id="home" class="text-center py-16 md:py-20 bg-green-100 px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-green-800 mb-4">
            Community Waste Management
        </h2>

        <p class="text-gray-700 max-w-2xl mx-auto text-sm md:text-base">
            This system helps communities report waste issues, monitor garbage collection schedules,
            and promote proper waste segregation for a cleaner environment.
        </p>

        <button onclick="scrollToSection('report')"
            class="mt-6 bg-green-700 text-white px-6 py-3 rounded-2xl shadow hover:bg-green-800">
            Report Waste Now
        </button>

        <!-- Truck + Road Animation -->
        <div class="relative w-full h-28 mt-10 overflow-hidden">

            <!-- Road -->
            <div class="absolute bottom-0 w-full h-10 bg-gray-700">
                <div class="road-line"></div>
            </div>

            <!-- Garbage Bins -->
            <div class="bin bin1">🗑️</div>
            <div class="bin bin2">🗑️</div>

            <!-- Truck -->
            <div class="truck text-5xl">🚛</div>

        </div>



        <!-- Report Waste Section -->
        <section id="report" class="py-12 md:py-16 px-4">
            <div class="max-w-3xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow">
                <h3 class="text-xl md:text-2xl font-semibold mb-4 text-green-700">
                    Report Waste Issue
                </h3>

                <form id="wasteForm" class="space-y-4">
                    <input type="text" id="name" placeholder="Your Name" class="w-full border p-2 rounded" required />
                    <input type="text" id="location" placeholder="Waste Location" class="w-full border p-2 rounded"
                        required />

                    <select id="type" class="w-full border p-2 rounded" required>
                        <option value="">Select Waste Type</option>
                        <option>Plastic</option>
                        <option>Organic</option>
                        <option>Metal</option>
                        <option>Electronic</option>
                    </select>

                    <textarea id="notes" placeholder="Additional details" class="w-full border p-2 rounded"></textarea>

                    <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded w-full md:w-auto">
                        Submit Report
                    </button>
                </form>

                <p id="message" class="text-green-700 mt-4"></p>
            </div>
        </section>

        <!-- Schedule Section -->
        <section id="schedule" class="py-12 md:py-16 bg-green-100 px-4">
            <div class="max-w-4xl mx-auto">
                <h3 class="text-xl md:text-2xl font-semibold text-green-800 mb-6 text-center">
                    Collection Schedule
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-2xl shadow text-center">
                        <h4 class="font-bold">Monday</h4>
                        <p>Biodegradable Waste</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl shadow text-center">
                        <h4 class="font-bold">Wednesday</h4>
                        <p>Recyclable Waste</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl shadow text-center">
                        <h4 class="font-bold">Friday</h4>
                        <p>Residual Waste</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-12 md:py-16 px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h3 class="text-xl md:text-2xl font-semibold text-green-700">
                    About the System
                </h3>
                <p class="mt-4 text-gray-700 text-sm md:text-base">
                    The Waste Management System is designed for schools and local communities to track waste
                    reports and improve garbage collection coordination.
                </p>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-green-700 text-white text-center p-4">
            © 2026 Waste Management System
        </footer>

        <script>
            function scrollToSection(sectionId) {
                document.getElementById(sectionId).scrollIntoView({ behavior: 'smooth' });
            }

            document.getElementById('wasteForm').addEventListener('submit', function (e) {
                e.preventDefault();

                const name = document.getElementById('name').value;
                const location = document.getElementById('location').value;
                const type = document.getElementById('type').value;

                document.getElementById('message').textContent =
                    `Thank you, ${name}! Your ${type} waste report at ${location} has been submitted.`;

                this.reset();
            });
        </script>

</body>

</html>