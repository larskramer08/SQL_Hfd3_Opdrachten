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
<style type="text/css">
    .box1 {
        padding: 5px;
        border: 2px solid black;
        width: 600px;
        float: left
    }
</style>

<div class="box1">
    Overzicht van aantallen en totale voorraadwaarde per productLine
    <table border='2' bgcolor='#cccccc'>
        <tr>
            <th>productLine</th>
            <th>aantalProducten</th>
            <th>waardeVoorraad</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($resultProducts)) {
            ?>
            <tr>
                <td width='210'><?= $row["productLine"] ?></td>
                <td width='210'><?= $row["aantalProducten"] ?></td>
                <td width='210'>€<?= number_format($row["totalValue"], 2) ?></td>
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
    <form method="POST" action="">
        <select id="productLine" name="productLine">
            <?php
            while ($row = mysqli_fetch_assoc($resultProductLines)) {
                $selected = ($row["productLine"] == $selectedProductLine) ? "selected" : "";
                echo "<option value='" . $row["productLine"] . "' $selected>" . $row["productLine"] . "</option>";
            }
            ?>
        </select>
        <input type="submit" value="Filter">
    </form>

    <?php if (!empty($selectedProductLine)): ?>
        <h3>De geselecteerde productlijn is: <?= htmlspecialchars($selectedProductLine) ?></h3>
        <p>Totale aantal producten in deze productlijn is: <?= $totalFilteredProducts ?></p>
        <table border='2' bgcolor='#cccccc'>
            <tr>
                <th>productCode</th>
                <th>productName</th>
                <th>buyPrice</th>
            </tr>
            <?php
            foreach ($filteredProducts as $product) {
                ?>
                <tr>
                    <td width='210'><?= $product["productCode"] ?></td>
                    <td width='210'><?= $product["productName"] ?></td>
                    <td width='210'><?= number_format($product["buyPrice"], 2) ?></td>
                </tr>
                <?php
            }
            ?>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
