<?php
include "../ADMIN/configdb.php";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SALES TRACKER SYSTEM</title>
<link rel="stylesheet" type="text/css" href="systemdesign1.css">

<style>
/* Local Styles for Inventory Page */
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
  background: #007bff;
  color: white;
}

.add-inv-btn {
  display: block;
  width: 200px;
  margin: 20px auto; /* center the button */
  text-align: center;
  padding: 12px 20px;
  background-color: #28a745;
  color: white;
  font-weight: bold;
  text-decoration: none;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.add-inv-btn:hover {
  background-color: #218838;
  transform: scale(1.05);
}
</style>

</head>
<body>

<!-- NAVBAR -->
<!-- NAVBAR -->
<nav id="navb" class="navbar">
    <div id="divb" class="navdiv">
        <a href="#">INVENTORY</a>

        <ul id="ulb">
            <li><a href="dashboard.php">HOME</a></li>
            <li><a href="info.php">ABOUT</a></li>
            <li><a href="inventory.php">INVENTORY</a></li>
            <li><a href="summary.php">SUMMARY</a></li>

            <!-- SETTINGS DROPDOWN -->
            <li class="menu">
                <a href="#">SETTING</a>
                <ul class="content">
                    <li><a href="myprof.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </li>

        </ul>
    </div>
</nav>
            

<h1>📦 Current Inventory</h1>
<a href="exp.php" class="add-inv-btn">EXPIRY PRODUCT</a>

<!-- ADD INVENTORY BUTTON -->
<a href="addinv.php" class="add-inv-btn">➕ ADD INVENTORY</a>

<!-- SEARCH FORM -->
<form method="GET" style="text-align:center; margin-bottom:20px;">
    <input type="text" name="search" placeholder="Search product name..."
        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
        style="padding:8px;width:250px;border-radius:6px;border:1px solid #ccc;">

    <button type="submit"
        style="padding:8px 15px;background:#007bff;color:white;border:none;border-radius:6px;cursor:pointer;">
        🔍 Search
    </button>

    <a href="inventory.php"
        style="padding:8px 15px;background:#6c757d;color:white;text-decoration:none;border-radius:6px;">
        Reset
    </a>
</form>

<div class="card">
<h3>📊 Current Inventory Table</h3>

<table>
<thead>
<tr>
 <tr>
  <th>Product</th>
  <th>Stock</th>
  <th>PRICE /PCS</th>
  <th>EDIT</th>
</tr>
</tr>
</thead>
<tbody>
<?php
$search = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "
        SELECT 
            p.product_id,
            p.product_name,
            p.quantity_arrived,
            p.price
        FROM products p
        WHERE p.product_name LIKE '%$search%'
        ORDER BY p.product_name ASC
    ";
} else {
    $sql = "
        SELECT 
            p.product_id,
            p.product_name,
            p.quantity_arrived,
            p.price
        FROM products p
        ORDER BY p.product_name ASC
    ";
}

$result = $conn->query($sql);


    while($row = $result->fetch_assoc()){
    ?>
        <tr>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= $row['quantity_arrived'] ?></td>
            <td><?= number_format($row['price'], 2) ?></td>
            <td>
            <a href="edit_product.php?id=<?= $row['product_id'] ?>" 
                style="padding:6px 12px;background:#ffc107;color:#000;border-radius:6px;text-decoration:none;font-weight:bold;">
       ✏ Edit
    </a>
  </td>
</tr>
    <?php } ?>
</tbody>
</table>
</div>

</body>
</html>