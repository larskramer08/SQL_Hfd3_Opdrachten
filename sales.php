<?php
include 'configdb.php';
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
            margin-top: 1px;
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

<div class="box1">
    Overzicht van het aantal orders per status en per jaar, voor de jaren 2004 en 2005, uit de tabel orders
    <table border='2' bgcolor='#cccccc'>
        <tr>
            <th>Jaar</th>
            <th>Status</th>
            <th>Aantal</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td width='210'><?= $row["Year"] ?></td>
                <td width='210'><?= $row["status"] ?></td>
                <td width='210'><?= $row["Count"] ?></td>
            </tr>
            <?php
        }
        ?>
    </table>
</div>

<style type="text/css">
    .box2 {
        padding: 20px;
        border: 2px solid black;
        width: 600px;
        margin-left: 640px;
    }
</style>

<div class="box2">
    Overzicht van het totaal van alle ontvangen betalingen per jaar, uit de tabel payments
    <table border='2' bgcolor='#cccccc'>
        <tr>
            <th>Jaar</th>
            <th>aantalBetalingen</th>
            <th>totaalBetalingen</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($resultPayments)) {
            ?>
            <tr>
                <td width='210'><?= $row["Year"] ?></td>
                <td width="210"><?= $row["PaymentCount"] ?></td>
                <td width='210'>€<?= number_format($row["TotalAmount"],2) ?></td>
            </tr>
            <?php
        }
        ?>
    </table>
</div>

<style type="text/css">
    .box3 {
        padding: 10px;
        border: 2px solid black;
        width: 620px;
        margin-top: 10px;
        margin-left: 640px;
    }
</style>

<div class="box3">
    Overzicht van het totaal van alle ontvangen betalingen per jaar, uit de tabel payments
    <table border='2' bgcolor='#cccccc'>
        <tr>
            <th>orderNumber</th>
            <th>orderDatum</th>
            <th>status</th>
            <th>comments</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($resultorders)) {
            ?>
            <tr>
                <td width='210' height="10"><?= $row["orderNumber"] ?></td>
                <td width="210" height="10"><?= date("j F y", strtotime($row["orderDate"])) ?></td>
                <td width="210" height="10"><?= $row["status"] ?></td>
                <td width="210" height="10"><?= $row["comments"] ?></td>
            </tr>
            <?php
        }
        ?>
</div>
</table>