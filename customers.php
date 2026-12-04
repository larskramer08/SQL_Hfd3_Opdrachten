<?php
include 'configdb.php';
?>
<!DOCTYPE html>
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
    Klanten in de USA, Australie en Japan met een kredietlimiet van meer dan 100.000
    <table border='2' bgcolor='#cccccc'>
        <tr>
            <th>customerName</th>
            <th>coutnry</th>
            <th>creditLimiet</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($resultCustomers)) {
            ?>
            <tr>
                <td width='210'><?= $row["customerName"] ?></td>
                <td width='210'><?= $row["country"] ?></td>
                <td width='210'><?= $row["creditLimit"] ?></td>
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
    Overzicht van landen met meer dan 10 klanten in dat land
    <table border='2' bgcolor='#cccccc'>
        <tr>
            <th>country</th>
            <th>aantalCustomers</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($resultcountry)) {
            ?>
            <tr>
                <td width='210'><?= $row["country"] ?></td>
                <td width="210"><?= $row["aantalcustomers"] ?></td>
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
    Zoek klanten met een beginletter:
    <form method="post" action="">
        <label for="beginletter">Voer beginletter in:</label>
        <input type="text" name="beginletter" id="beginletter" maxlength="1" required>
        <input type="submit" value="Submit">
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['beginletter'])) { ?>
        <p>Alle klanten beginnend met de letter: '<?= htmlspecialchars($beginletter) ?>'</p>
        <p>Het aantal klanten in deze selectie is: <?= $customerCount ?></p>
    <?php } ?>

    <h3>Resultaten:
    <table border='2' bgcolor='#cccccc'>
        <tr>
            <th>Customer Name</th>
            <th>Contact Full Name</th>
            <th>Phone</th>
        </tr>
        <?php if ($resultname && mysqli_num_rows($resultname) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($resultname)) { ?>
                <tr>
                    <td><?= $row["customerName"] ?></td>
                    <td><?= $row["contactFullname"] ?></td>
                    <td><?= $row["phone"] ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="3">Geen resultaten gevonden.</td>
            </tr>
        <?php } ?>
    </table>
</div>
</div>

</body>
</html>