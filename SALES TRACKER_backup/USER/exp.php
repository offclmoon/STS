<?php
include "../ADMIN/configdb.php";

$today = date('Y-m-d');
$oneMonthLater = date('Y-m-d', strtotime('+1 month'));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>EXPIRY PRODUCTS</title>
<link rel="stylesheet" type="text/css" href="systemdesign1.css">

<style>
body { padding: 120px 20px 20px 20px; }

.card {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  color: #000;
  margin-bottom: 20px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}

th, td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
}

th {
  background: #dc3545;
  color: white;
}

.expired {
  background: #ffcccc;
  font-weight: bold;
}

.warning {
  background: #fff3cd;
  font-weight: bold;
}

.badge-expired {
  color: white;
  background: #dc3545;
  padding: 4px 8px;
  border-radius: 5px;
}

.badge-warning {
  color: #000;
  background: #ffc107;
  padding: 4px 8px;
  border-radius: 5px;
}
</style>

</head>
<body>

<!-- NAVBAR -->
<nav id="navb" class="navbar">
        <div id="divb" class="navdiv"> <a href="#">ACCOUNT SETTING </a>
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
    

<h1>⏰ Expiry Monitoring</h1>

<div class="card">
<h3>❌ Expired Products</h3>

<table>
<thead>
<tr>
  <th>Product</th>
  <th>Stock</th>
  <th>Expiry Date</th>
  <th>Status</th>
</tr>
</thead>
<tbody>


<?php
$expired = $conn->query("
    SELECT *, DATEDIFF('$today', exp_date) AS days_expired
    FROM products 
    WHERE exp_date IS NOT NULL
    AND exp_date != '0000-00-00'
    AND exp_date < '$today'
    ORDER BY exp_date ASC
");

if($expired->num_rows == 0){
    echo "<tr><td colspan='4'>No expired products 🎉</td></tr>";
}

while($row = $expired->fetch_assoc()){
?>
<tr class="expired">
  <td><?= htmlspecialchars($row['product_name']) ?></td>
  <td><?= $row['quantity_arrived'] ?></td>
  <td><?= date('F d, Y', strtotime($row['exp_date'])) ?></td>
  <td>
      <span class="badge-expired">
          EXPIRED <?= $row['days_expired'] ?> day(s) ago
      </span>
  </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h3>⚠ Near Expiry (Within 1 Month)</h3>

<table>
<thead>
<tr>
  <th>Product</th>
  <th>Stock</th>
  <th>Expiry Date</th>
  <th>Status</th>
</tr>
</thead>
<tbody>
<?php
$warning = $conn->query("
    SELECT *, DATEDIFF(exp_date, '$today') AS days_left
    FROM products 
    WHERE exp_date IS NOT NULL
AND exp_date != '0000-00-00'
AND exp_date >= '$today'
AND exp_date <= '$oneMonthLater'
    ORDER BY exp_date ASC
");

if($warning->num_rows == 0){
    echo "<tr><td colspan='4'>No near-expiry products 🎉</td></tr>";
}

while($row = $warning->fetch_assoc()){
?>
<tr class="warning">
  <td><?= htmlspecialchars($row['product_name']) ?></td>
  <td><?= $row['quantity_arrived'] ?></td>
  <td><?= date('F d, Y', strtotime($row['exp_date'])) ?></td>
  <td>
      <span class="badge-warning">
          <?= $row['days_left'] ?> day(s) left
      </span>
  </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</body>
</html>