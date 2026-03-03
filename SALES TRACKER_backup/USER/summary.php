<?php
include "../ADMIN/configdb.php";

$filter = $_GET['filter'] ?? 'day';
$search = $_GET['search'] ?? '';

$searchCondition = "";

if(!empty($search)){
    $safeSearch = $conn->real_escape_string($search);
    $searchCondition = "WHERE p.product_name LIKE '%$safeSearch%'";
}

switch($filter){

    case "day":
        $groupBy = "DATE(s.sale_date)";
        $labelSelect = "DATE(s.sale_date) AS period_label";
        $periodLabel = "Daily Sales";
        break;

    case "week":
        $groupBy = "YEARWEEK(s.sale_date, 1)";
        $labelSelect = "CONCAT('Week ', WEEK(s.sale_date,1), ' - ', YEAR(s.sale_date)) AS period_label";
        $periodLabel = "Weekly Sales";
        break;

    case "month":
        $groupBy = "MONTH(s.sale_date), YEAR(s.sale_date)";
        $labelSelect = "CONCAT(MONTHNAME(s.sale_date), ' ', YEAR(s.sale_date)) AS period_label";
        $periodLabel = "Monthly Sales";
        break;

    case "year":
        $groupBy = "YEAR(s.sale_date)";
        $labelSelect = "YEAR(s.sale_date) AS period_label";
        $periodLabel = "Yearly Sales";
        break;

    default:
        $groupBy = "DATE(s.sale_date)";
        $labelSelect = "DATE(s.sale_date) AS period_label";
        $periodLabel = "Daily Sales";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sales Summary</title>
<link rel="stylesheet" type="text/css" href="systemdesign1.css">

<style>

body{
    padding:120px 40px;
    linear-gradient(
            rgba(6, 10, 25, 0.75),
            rgba(6, 10, 25, 0.85)
        ),
    font-family:Arial, sans-serif;
}

h1{
    margin-bottom:20px;
}

.filter-bar{
    margin-bottom:20px;
}

.filter-bar a{
    text-decoration:none;
    padding:8px 15px;
    margin-right:10px;
    background:#007bff;
    color:white;
    border-radius:6px;
    font-weight:bold;
}

.filter-bar a.active{
    background:#28a745;
}

.table-container{
    background:grey;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e3d59;
    color:black;
    padding:12px;
    text-align:left;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}



.badge{
    background:#28a745;
    color:white;
    padding:4px 8px;
    border-radius:20px;
    font-size:13px;
}

.search-box{
    margin-bottom:20px;
}

.search-box input{
    padding:10px;
    width:250px;
    border-radius:6px;
    border:1px solid #ccc;
}

.search-box button{
    padding:10px 15px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

.search-box button:hover{
    background:#218838;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav id="navb" class="navbar">
        <div id="divb" class="navdiv"> <a href="#">SALES SUMMARY</a>
            <ul id="ulb">
                <li><a href="dashboard.php">HOME</a></li>
            <li><a href="info.php">ABOUT</a></li>
            <li><a href="inventory.php">INVENTORY</a></li>
            <li><a href="summary.php">SUMMARY</a></li>
            <div class="menu">
                <li class="btn7">SETTING

                <div class="content">
                    <a href="myprof.php">Profile </a>
                    <a href="logout.php">Logout </a>
                    
                </div>
            </div>
            
            </ul>
        </div>
    </nav>

<h1>📊 <?= $periodLabel ?></h1>

<div class="filter-bar">
    <a href="summary.php?filter=day&search=<?= $search ?>"   class="<?= $filter=='day'?'active':'' ?>">DAILY</a>
    <a href="summary.php?filter=week&search=<?= $search ?>"  class="<?= $filter=='week'?'active':'' ?>">WEEKLY</a>
    <a href="summary.php?filter=month&search=<?= $search ?>" class="<?= $filter=='month'?'active':'' ?>">MONTHLY</a>
    <a href="summary.php?filter=year&search=<?= $search ?>"  class="<?= $filter=='year'?'active':'' ?>">YEARLY</a>
</div>

<!-- SEARCH BAR -->
<div class="search-box">
    <form method="GET">
        <input type="hidden" name="filter" value="<?= $filter ?>">
        <input type="text" name="search" placeholder="Search product name..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔍 Search</button>
    </form>
</div>

<div class="table-container">
<table>

<tr>
    <th>Period</th>
    <th>Product Name</th>
    <th>Quantity Sold</th>
    <th>Remaining Stock</th>
</tr>

<?php

$sql = "
SELECT 
    $labelSelect,
    p.product_name,
    SUM(s.quantity_sold) AS total_qty,
    p.quantity_arrived
FROM sales_log s
JOIN products p ON s.product_id = p.product_id
$searchCondition
GROUP BY $groupBy, p.product_id
ORDER BY s.sale_date DESC
";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>
            <td><span class='badge'>{$row['period_label']}</span></td>
            <td>{$row['product_name']}</td>
            <td>{$row['total_qty']}</td>
            <td>{$row['quantity_arrived']}</td>
          </tr>";
}
?>

</table>
</div>

</body>
</html>