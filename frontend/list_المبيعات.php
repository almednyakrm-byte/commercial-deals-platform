**list_المبيعات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-lg font-bold">Home</a>
                <div class="flex items-center">
                    <p class="mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </nav>
        </header>
        <main class="p-4">
            <h1 class="text-2xl font-bold mb-4">المبيعات</h1>
            <div class="flex justify-between mb-4">
                <a href="create_المبيعات.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
                <form action="" method="GET" class="flex items-center">
                    <input type="search" name="search" placeholder="Search..." class="p-2 pl-10 text-sm text-gray-700 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Search</button>
                </form>
            </div>
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $search = $_GET['search'] ?? '';
                    $records = json_decode(file_get_contents('../backend/المبيعات.php?search=' . $search), true);
                    foreach ($records as $record) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $record['id'] ?></td>
                            <td class="px-4 py-2"><?= $record['name'] ?></td>
                            <td class="px-4 py-2">
                                <a href="edit_المبيعات.php?id=<?= $record['id'] ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                                <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(<?= $record['id'] ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        function deleteRecord(id) {
            fetch('../backend/المبيعات.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting record');
                }
            })
            .catch(error => console.error(error));
        }
    </script>
</body>
</html>

**backend/المبيعات.php**

<?php
// Fetch records from database
$search = $_GET['search'] ?? '';
$records = array();
// Replace with your database connection and query
$records = array(
    array('id' => 1, 'name' => 'Record 1', 'searchable' => 'Record 1'),
    array('id' => 2, 'name' => 'Record 2', 'searchable' => 'Record 2'),
    array('id' => 3, 'name' => 'Record 3', 'searchable' => 'Record 3')
);
if ($search) {
    $records = array_filter($records, function($record) use ($search) {
        return strpos($record['searchable'], $search) !== false;
    });
}
echo json_encode($records);
?>

Note: Replace the `backend/المبيعات.php` file with your actual database connection and query to fetch records.