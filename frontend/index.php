<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مشاريع بناء السدود</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-100">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">مرحباً!</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg font-bold text-emerald-600">مشاريع</h2>
                <p id="projects-count" class="text-3xl font-bold text-gray-600">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg font-bold text-emerald-600">موارد</h2>
                <p id="resources-count" class="text-3xl font-bold text-gray-600">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg font-bold text-emerald-600">سجلات</h2>
                <p id="records-count" class="text-3xl font-bold text-gray-600">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism">
                <h2 class="text-lg font-bold text-emerald-600">إجمالي المشاريع</h2>
                <p id="total-projects" class="text-3xl font-bold text-gray-600">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <a href="projects.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة المشاريع</a>
            <a href="resources.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة الموارد</a>
            <a href="records.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إدارة السجلات</a>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/projects.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('projects-count').innerHTML = data.count;
            });

        fetch('api/resources.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('resources-count').innerHTML = data.count;
            });

        fetch('api/records.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('records-count').innerHTML = data.count;
            });

        fetch('api/total-projects.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-projects').innerHTML = data.count;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>

    <style>
        .glassmorphism {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</body>
</html>