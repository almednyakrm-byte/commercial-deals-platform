**edit_الأرباح.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/الأرباح.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data is available
if (isset($data['error'])) {
    echo 'Error fetching data: ' . $data['error'];
    exit;
}

// Set form fields
$profit_name = $data['profit_name'];
$profit_description = $data['profit_description'];
$profit_amount = $data['profit_amount'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit الأرباح</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Edit الأرباح</h2>
        <form id="edit-profit-form">
            <div class="mb-4">
                <label for="profit_name" class="block text-sm font-medium text-gray-700">Name:</label>
                <input type="text" id="profit_name" name="profit_name" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $profit_name ?>">
            </div>
            <div class="mb-4">
                <label for="profit_description" class="block text-sm font-medium text-gray-700">Description:</label>
                <textarea id="profit_description" name="profit_description" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm"><?= $profit_description ?></textarea>
            </div>
            <div class="mb-4">
                <label for="profit_amount" class="block text-sm font-medium text-gray-700">Amount:</label>
                <input type="number" id="profit_amount" name="profit_amount" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $profit_amount ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Update</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-profit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/الأرباح.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_الأرباح.php';
                        } else {
                            alert('Error updating record: ' + response.error);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**Note:** Make sure to replace `../backend/الأرباح.php` with the actual URL of your backend script that handles the PUT request. Also, ensure that the backend script returns the updated data in JSON format.