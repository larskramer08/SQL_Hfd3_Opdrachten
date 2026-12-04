<?php
include'configdb.php';
    ?>

<!DOCTYPE html>
<html>
<head>
    <title>Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .menu {
            list-style-type: none;
            padding: 0;
            margin: 0;
            background-color: #808080;
            width: 345px;
            top: 10px;
            left: 10px;
        }
        .menu li {
            display: inline-block;
            margin: 0;
        }
        .menu li a {
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: block;
            font-size: 14px;
        }
        .menu li a:hover {
            background-color: dimgray;
        }
    </style>
    <script>
        function showSection(sectionId) {
            var sections = document.querySelectorAll('.content');
            sections.forEach(function(section) {
                section.classList.remove('active');
            });
            document.getElementById(sectionId).classList.add('active');
        }
    </script>
</head>
<body>

<ul class="menu">
    <li><a href="sales.php" onclick="showSection('sales')">Sales</a></li>
    <li><a href="customers.php" onclick="showSection('customers')">Customers</a></li>
    <li><a href="products.php" onclick="showSection('product_catalogus')">Product catalogus</a></li>
</ul>
</body>
</html>

<style type="text/css">
    .box1 {
        padding: 5px;
        border: 2px solid black;
        width: 600px;
        float: left
    }
</style>
