<?php
session_start();

// Check if user is authenticated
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
    <title>منصة إدارة الصفقات التجارية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة الصفقات التجارية</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism bg-white p-4 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">مرحباً <?= $_SESSION['username'] ?></h2>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/3 xl:w-1/3 p-6">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">إجمالي المشتريات</h3>
                        <p id="total-purchases" class="text-3xl font-bold text-emerald-600"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/3 xl:w-1/3 p-6">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">إجمالي المبيعات</h3>
                        <p id="total-sales" class="text-3xl font-bold text-emerald-600"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/3 xl:w-1/3 p-6">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">إجمالي الإيرادات</h3>
                        <p id="total-revenue" class="text-3xl font-bold text-emerald-600"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/3 xl:w-1/3 p-6">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">إجمالي الأرباح</h3>
                        <p id="total-profit" class="text-3xl font-bold text-emerald-600"></p>
                    </div>
                </div>
            </div>
            <div class="flex justify-center mb-4">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mr-4" onclick="location.href='purchases.php'">المشتريات</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='sales.php'">المبيعات</button>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-purchases').innerText = data.total_purchases;
                document.getElementById('total-sales').innerText = data.total_sales;
                document.getElementById('total-revenue').innerText = data.total_revenue;
                document.getElementById('total-profit').innerText = data.total_profit;
            })
            .catch(error => console.error('Error:', error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call from the backend files.