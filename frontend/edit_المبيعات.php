**edit_المبيعات.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/المبيعات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found';
    exit;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 mt-6">
        <h1 class="text-3xl font-bold text-emerald-600">تعديل المبيعات</h1>
        <form id="edit-form" class="bg-white p-4 mt-6 rounded shadow-md">
            <div class="grid grid-cols-1 gap-4">
                <div class="col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">اسم المبيعات:</label>
                    <input type="text" id="name" name="name" value="<?= $data['name'] ?>" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-emerald-600 focus:border-emerald-600">
                </div>
                <div class="col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">وصف المبيعات:</label>
                    <textarea id="description" name="description" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm focus:ring-emerald-600 focus:border-emerald-600"><?= $data['description'] ?></textarea>
                </div>
                <div class="col-span-2">
                    <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المبيعات.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_المبيعات.php';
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


**backend/المبيعات.php**

<?php
// Check if ID exists in URL
if (!isset($_GET['id'])) {
    echo 'Error: ID not found';
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Check if ID exists in database
// Replace with your actual database query
$data = array(
    'name' => 'المبيعات',
    'description' => 'وصف المبيعات',
);

// Return data as JSON
echo json_encode($data);


Note: This code assumes that you have a database setup and a function to fetch data from it. Replace the `backend/المبيعات.php` file with your actual database query. Also, make sure to update the `list_المبيعات.php` file to handle the redirect after successful update.