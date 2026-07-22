**create_متدربون.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Create form
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة متدرب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة متدرب</h2>
        <form id="create-form" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم المتدرب</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">بريد إلكتروني</label>
                <input type="email" id="email" name="email" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700">العنوان</label>
                <textarea id="address" name="address" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/متدربون.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_متدربون.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**Note:** Make sure to replace `../backend/db.php` with the actual path to your database connection file, and `../backend/متدربون.php` with the actual path to your backend script that handles the form submission.