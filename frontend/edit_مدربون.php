**edit_مدربون.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/مدربون.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set form data
$form_data = [
    'name' => $data['name'],
    'email' => $data['email'],
    'phone' => $data['phone'],
];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مدرب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">تعديل مدرب</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold text-gray-700">اسم المدرب</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border border-gray-400 rounded" value="<?php echo $form_data['name']; ?>">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-bold text-gray-700">بريد الالكتروني</label>
                <input type="email" id="email" name="email" class="block w-full p-2 mt-1 border border-gray-400 rounded" value="<?php echo $form_data['email']; ?>">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-sm font-bold text-gray-700">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 mt-1 border border-gray-400 rounded" value="<?php echo $form_data['phone']; ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مدربون.php',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        if (data.success) {
                            window.location.href = 'list_مدربون.php';
                        } else {
                            alert('Error: ' + data.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error: ' + error);
                    }
                });
            });
        });
    </script>
</body>
</html>

**backend/مدربون.php**

<?php
// Check if ID exists in URL
if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Error: ID not found.']);
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Check if ID exists in database
// Replace this with your actual database query
$data = [
    'id' => $id,
    'name' => 'اسم المدرب',
    'email' => 'بريد الالكتروني',
    'phone' => 'رقم الهاتف',
];

echo json_encode($data);