**create_الإيرادات.php**

<?php
// Session validation
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';

// Include form script
include 'create_الإيرادات_form.php';

// Include footer
include 'footer.php';
?>


**create_الإيرادات_form.php**

<?php
// Form script
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة إيرادات جديدة</h2>
    <form id="create-إيرادات-form" class="space-y-4">
        <div>
            <label for="date" class="block text-sm font-medium text-gray-700">التاريخ</label>
            <input type="date" id="date" name="date" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" placeholder="التاريخ">
        </div>
        <div>
            <label for="amount" class="block text-sm font-medium text-gray-700">المبلغ</label>
            <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" placeholder="المبلغ">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">الوصف</label>
            <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:outline-none focus:ring-emerald-600 focus:border-emerald-600" placeholder="الوصف"></textarea>
        </div>
        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600">إضافة</button>
    </form>
</div>

<script>
    // AJAX script
    $(document).ready(function() {
        $('#create-إيرادات-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/الإيرادات.php',
                data: formData,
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


**backend/الإيرادات.php**

<?php
// Database connection
include 'db_connection.php';

// Check if form data is submitted
if (isset($_POST['date']) && isset($_POST['amount']) && isset($_POST['description'])) {
    // Prepare SQL query
    $sql = "INSERT INTO الإيرادات (date, amount, description) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $_POST['date'], $_POST['amount'], $_POST['description']);
    $stmt->execute();
    $stmt->close();
    echo 'success';
} else {
    echo 'Error: Invalid form data';
}
?>