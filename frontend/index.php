<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة مراكز تدريب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة مراكز تدريب</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً بكم</h2>
            <p class="text-gray-600">منصة إدارة مراكز تدريب مع إدارة الدورات والمدربين والمتدربين</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد المدربين</h3>
                    <p id="instructors-count" class="text-gray-600"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد المتدربين</h3>
                    <p id="trainees-count" class="text-gray-600"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الدورات</h3>
                    <p id="courses-count" class="text-gray-600"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">الرابط السريع</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="instructors.php" class="bg-white rounded-lg shadow-md p-4 hover:bg-gray-100">
                    <h3 class="text-lg font-bold text-emerald-600">مدربون</h3>
                </a>
                <a href="trainees.php" class="bg-white rounded-lg shadow-md p-4 hover:bg-gray-100">
                    <h3 class="text-lg font-bold text-emerald-600">متدربون</h3>
                </a>
                <a href="courses.php" class="bg-white rounded-lg shadow-md p-4 hover:bg-gray-100">
                    <h3 class="text-lg font-bold text-emerald-600">دورات</h3>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('instructors-count').innerText = data.instructors_count;
                document.getElementById('trainees-count').innerText = data.trainees_count;
                document.getElementById('courses-count').innerText = data.courses_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a Javascript API call from the backend files.

Note: You need to replace `api/stats.php` with the actual URL of your backend API file that returns the stats data in JSON format.