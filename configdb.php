<?php
require 'config.php';

$sql = "SELECT YEAR(orderDate) AS Year, status, COUNT(*) AS Count FROM orders WHERE YEAR(orderDate) BETWEEN 2004 AND 2005 GROUP BY Year, status ORDER BY Year DESC";
$result = mysqli_query($con, $sql);

$sqlPayments = "SELECT YEAR(paymentDate) AS Year, COUNT(*) AS PaymentCount, SUM(amount) AS TotalAmount FROM payments WHERE YEAR(paymentDate) IN (2003, 2004, 2005) GROUP BY Year ORDER BY Year DESC";
$resultPayments = mysqli_query($con, $sqlPayments);

$sqlorders = "SELECT orderNumber, orderDate, status, comments FROM orders WHERE YEAR(orderDate) = 2005 AND status = 'Shipped' AND comments IS NOT NULL";
$resultorders = mysqli_query($con, $sqlorders);


$sqlProducts = "SELECT productLine, COUNT(productCode) AS aantalProducten, SUM(quantityInStock * buyPrice) AS totalValue FROM products GROUP BY productLine";
$resultProducts = mysqli_query($con, $sqlProducts);

$selectedProductLine = "";
$filteredProducts = [];
$totalFilteredProducts = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['productLine'])) {
    $selectedProductLine = $_POST['productLine'];
    $sqlFilteredProducts = "SELECT productCode, productName, buyPrice FROM products WHERE productLine = '$selectedProductLine'";
    $resultFilteredProducts = mysqli_query($con, $sqlFilteredProducts);
    while ($row = mysqli_fetch_assoc($resultFilteredProducts)) {
        $filteredProducts[] = $row;
        $totalFilteredProducts++;
    }
}

$sqlCustomers = "SELECT customerName, country, CONCAT('€', creditLimit) AS creditLimit FROM customers WHERE country IN ('USA', 'Australia', 'Japan') AND creditLimit > 100000";
$resultCustomers = mysqli_query($con, $sqlCustomers);

$sqlcountry = "SELECT country, COUNT(*) AS aantalcustomers FROM customers GROUP BY country HAVING COUNT(*) > 10";
$resultcountry = mysqli_query($con, $sqlcountry);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['beginletter'])) {
    $beginletter = mysqli_real_escape_string($con, $_POST['beginletter']);
    $sqlname = "SELECT customerName, CONCAT(contactFirstName, ' ', contactLastName) AS contactFullname, phone FROM customers WHERE customerName LIKE '$beginletter%'";
    $resultname = mysqli_query($con, $sqlname);
    $customerCount = mysqli_num_rows($resultname);
} else {
    $sqlname = "SELECT customerName, CONCAT(contactFirstName, ' ', contactLastName) AS contactFullname, phone FROM customers";
    $resultname = mysqli_query($con, $sqlname);
    $customerCount = mysqli_num_rows($resultname);
}
$sqlProductLines = "SELECT DISTINCT productLine FROM products";
$resultProductLines = mysqli_query($con, $sqlProductLines);

