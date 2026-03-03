<?php
include "../ADMIN/configdb.php";

/* ================================
   SAVE INVENTORY + SALES
================================ */
if(isset($_POST['save_inventory'])){
    if(isset($_POST['product_name'])){
        foreach($_POST['product_name'] as $key => $name){
            $name  = trim($name);
            $qty   = (int)$_POST['quantity'][$key];
            $sold  = 0; // sold input can be optional
            $price = (float)$_POST['price'][$key];
            $mfd   = $_POST['mfd_date'][$key];
            $exp   = $_POST['exp_date'][$key];

            if(!empty($name) && $price >= 0){
                $check = $conn->query("SELECT * FROM products WHERE product_name = '$name'");
                if($check->num_rows > 0){
                    // EXISTING PRODUCT
                    $product = $check->fetch_assoc();
                    $product_id = $product['product_id'];
                    $newQty = $product['quantity_arrived'] + $qty - $sold;
                    if($newQty < 0) $newQty = 0;
                   $conn->query("UPDATE products 
              SET quantity_arrived = '$newQty', 
                  price = '$price',
                  exp_date = '$exp'
              WHERE product_id = '$product_id'");
                } else {
                    // NEW PRODUCT
                    $remain = $qty - $sold;
                    if($remain < 0) $remain = 0;
                    $conn->query("INSERT INTO products (product_name, price, quantity_arrived, exp_date)
              VALUES ('$name', '$price', '$remain', '$exp')");
                    $product_id = $conn->insert_id;
                }
                // Optionally insert sale log
                if($sold > 0){
                    $conn->query("INSERT INTO sales_log (product_id, quantity_sold, sale_date)
                                  VALUES ('$product_id', '$sold', '$mfd')");
                }
            }
        }
        echo "<script>alert('Inventory saved successfully'); window.location='inventory.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Inventory</title>
<link rel="stylesheet" type="text/css" href="systemdesign1.css">
<style>
body { padding: 120px 20px 20px 20px; }
.card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); color: #000; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
th { background: #007bff; color: white; }
input { width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; text-align: center; }
button { margin-top: 15px; padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background: #218838; }

.bb{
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
    

<h1>➕ Add Inventory</h1>
<a href="inventory.php" class="bb"> CURR_INV</a>
<a href="exp.php" class="bb"> EXPIRY PRODUCT</a>

<div class="card">
<form method="POST">
<button type="button" onclick="addRow()">➕ Add Row</button>
<table>
<thead>
<tr>
  <th>Product</th>
  <th>Quantity</th>
  <th>Mfg.Date</th>
  <th>Exp.Date</th>
  <th>Price Pcs</th>
</tr>
</thead>
<tbody id="inputTable"></tbody>
</table>
<br>
<button type="submit" name="save_inventory">💾 Save</button>
</form>
</div>

<script>
function addRow() {
  const table = document.getElementById("inputTable");
  const row = table.insertRow();
  row.innerHTML = `
    <td><input type="text" name="product_name[]" required></td>
    <td><input type="number" name="quantity[]" min="0" value="0"></td>
    <td><input type="date" name="mfd_date[]" required></td>
    <td><input type="date" name="exp_date[]" required></td>
    <td><input type="number" name="price[]" min="0" step="0.01" required></td>
  `;
}
// auto add first row
addRow();
</script>

</body>
</html>