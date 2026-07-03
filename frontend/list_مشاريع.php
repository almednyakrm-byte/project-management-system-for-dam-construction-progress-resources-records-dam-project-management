**list_مشاريع.php**

<?php
// Session validation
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
    <title>مشاريع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2c3e50;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #2c3e50;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-lg font-bold">مركز المشاريع</span>
        <span class="float-right">
            <a href="profile.php"><?= $_SESSION['username'] ?></a>
            <a href="logout.php">تسجيل الخروج</a>
        </span>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">قائمة المشاريع</h1>
        <div class="flex justify-between mb-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">
                <a href="create_مشاريع.php">إضافة مشروع جديد</a>
            </button>
            <div class="search-bar">
                <input type="search" id="search" placeholder="بحث...">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchProjects()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المشروع</th>
                    <th>تاريخ الإنشاء</th>
                    <th>حالة المشروع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="projects-list">
                <!-- Projects list will be populated here -->
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fetch@2.0.3/dist/fetch.min.js"></script>
    <script>
        function searchProjects() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/مشاريع.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                })
                .then(response => response.json())
                .then(data => {
                    const projectsList = document.getElementById('projects-list');
                    projectsList.innerHTML = '';
                    data.forEach(project => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${project.name}</td>
                            <td>${project.createdAt}</td>
                            <td>${project.status}</td>
                            <td>
                                <a href="edit_مشاريع.php?id=${project.id}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProject(${project.id})">حذف</button>
                            </td>
                        `;
                        projectsList.appendChild(row);
                    });
                });
            } else {
                fetch('../backend/مشاريع.php')
                .then(response => response.json())
                .then(data => {
                    const projectsList = document.getElementById('projects-list');
                    projectsList.innerHTML = '';
                    data.forEach(project => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${project.name}</td>
                            <td>${project.createdAt}</td>
                            <td>${project.status}</td>
                            <td>
                                <a href="edit_مشاريع.php?id=${project.id}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProject(${project.id})">حذف</button>
                            </td>
                        `;
                        projectsList.appendChild(row);
                    });
                });
            }
        }

        function deleteProject(id) {
            if (confirm('هل تريد حذف المشروع؟')) {
                fetch('../backend/مشاريع.php', {
                    method: 'DELETE',
                    params: { id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف المشروع بنجاح');
                        searchProjects();
                    } else {
                        alert('حدث خطأ أثناء حذف المشروع');
                    }
                });
            }
        }

        searchProjects();
    </script>
</body>
</html>

Note: This code assumes that you have a backend PHP script (`../backend/مشاريع.php`) that handles GET and DELETE requests for retrieving and deleting projects, respectively. You will need to implement this script separately.