**create_مشاريع.php**

<?php
// Session validation
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

// Include header
include '../includes/header.php';

// Include navigation
include '../includes/navigation.php';

// Include form
include '../includes/create_مشاريع.php';

// Include footer
include '../includes/footer.php';


**create_مشاريع.php**

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24 2xl:px-48">
    <div class="flex justify-center">
        <div class="w-full xl:w-3/5 p-6 mt-6 lg:mt-0 xl:ml-12 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة مشروع جديد</h2>
            <form id="create-project-form" class="space-y-6">
                <div class="flex flex-wrap -mx-3 mb-6">
                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="name">اسم المشروع</label>
                        <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="name" type="text" placeholder="اسم المشروع">
                    </div>
                    <div class="w-full md:w-1/2 px-3">
                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="description">وصف المشروع</label>
                        <textarea class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="description" rows="4" placeholder="وصف المشروع"></textarea>
                    </div>
                </div>
                <div class="flex flex-wrap -mx-3 mb-6">
                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="start_date">تاريخ بداية المشروع</label>
                        <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="start_date" type="date" placeholder="تاريخ بداية المشروع">
                    </div>
                    <div class="w-full md:w-1/2 px-3">
                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="end_date">تاريخ نهاية المشروع</label>
                        <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="end_date" type="date" placeholder="تاريخ نهاية المشروع">
                    </div>
                </div>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة المشروع</button>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-project-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/مشاريع.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = '../list_مشاريع.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>


**Note:** This code uses the jQuery library for the AJAX request. Make sure to include it in your project. Also, replace `../backend/مشاريع.php` with the actual URL of your backend script.