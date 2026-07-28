**edit_الإيرادات.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/الإيرادات.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الإيرادات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4 text-emerald-600">تعديل الإيرادات</h1>
        <form id="edit-income-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">الإسم:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $existingRecord['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-gray-700">المبلغ:</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $existingRecord['amount'] ?>">
            </div>
            <div class="mb-4">
                <label for="date" class="block text-sm font-medium text-gray-700">التاريخ:</label>
                <input type="date" id="date" name="date" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $existingRecord['date'] ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">حفظ التغييرات</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-income-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/الإيرادات.php',
                    data: $(this).serialize() + '&id=' + <?= $id ?>,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_الإيرادات.php';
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


**../backend/الإيرادات.php**

<?php
// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details from database
$existingRecord = // fetch data from database using $id

// Output JSON response
header('Content-Type: application/json');
echo json_encode($existingRecord);