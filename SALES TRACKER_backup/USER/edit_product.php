<?php
include "../ADMIN/configdb.php";

if(!isset($_GET['id'])){
    header("Location: inventory.php");
    exit;
}

$id = (int)$_GET['id'];

/* FETCH PRODUCT */
$get = $conn->query("SELECT * FROM products WHERE product_id = $id");
if($get->num_rows == 0){
    header("Location: inventory.php");
    exit;
}
$product = $get->fetch_assoc();

/* UPDATE PRODUCT INFO */
if(isset($_POST['update_product'])){
    $name  = trim($_POST['product_name']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['quantity'];

    $conn->query("UPDATE products 
                  SET product_name='$name',
                      price='$price',
                      quantity_arrived='$stock'
                  WHERE product_id=$id");

    echo "<script>alert('Product updated successfully'); window.location='inventory.php';</script>";
}

/* SELL PRODUCT FEATURE */
if(isset($_POST['sell_product'])){

    $qty_sold = (int)$_POST['quantity_sold'];
    $sale_date = date('Y-m-d');

    $current_stock = $product['quantity_arrived'];

    if($qty_sold > 0 && $qty_sold <= $current_stock){

        $new_stock = $current_stock - $qty_sold;

        // Update stock
        $conn->query("UPDATE products 
                      SET quantity_arrived='$new_stock'
                      WHERE product_id=$id");

        // Insert into sales log
        $conn->query("INSERT INTO sales_log (product_id, quantity_sold, sale_date)
                      VALUES ($id, $qty_sold, '$sale_date')");

        echo "<script>alert('Product sold successfully!'); window.location='edit_product.php?id=$id';</script>";
        exit();

    } else {
        echo "<script>alert('Invalid quantity!');</script>";
    }
}

/* DELETE */
if (isset($_POST['delete_product'])) {
    $conn->query("DELETE FROM products WHERE product_id = $id");
    echo "<script>alert('Product deleted successfully'); window.location='inventory.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link rel="stylesheet" type="text/css" href="systemdesign1.css">
<style>
body { padding: 120px 20px; }
.card {
  max-width: 500px;
  margin: auto;
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
input{
  width:100%;
  padding:10px;
  margin:10px 0;
  border:1px solid #ccc;
  border-radius:6px;
}
button{
  padding:10px 15px;
  background:#28a745;
  color:white;
  border:none;
  border-radius:6px;
  cursor:pointer;
  font-weight:bold;
}
button:hover{ background:#218838; }
.back{
  display:inline-block;
  margin-top:10px;
  text-decoration:none;
  color:#007bff;
}
.sell-btn{
  background:#007bff;
}
.sell-btn:hover{
  background:#0069d9;
}
</style>
</head>

<body>

<div class="card">
<h2>✏ Edit Product</h2>

<form method="POST">
    <label>Product Name</label>
    <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

    <label>Stock</label>
    <input type="number" name="quantity" min="0" value="<?= $product['quantity_arrived'] ?>" required>

    <label>Price per piece</label>
    <input type="number" name="price" min="0" step="0.01" value="<?= $product['price'] ?>" required>

    <button type="submit" name="update_product">💾 Update Product</button>

<hr style="margin:20px 0;">

<h3>🛒 Sell Product</h3>

<label>Quantity Sold</label>
<input type="number" name="quantity_sold" min="1" placeholder="Enter quantity sold">

<button type="submit" name="sell_product" class="sell-btn">📦 Confirm Sale</button>

<hr style="margin:20px 0;">

<button 
  type="submit" 
  name="delete_product" 
  onclick="return confirm('Are you sure you want to permanently delete this product?')"
  style="background:#dc3545;margin-top:10px;">
  🗑 Delete Product
</button>

</form>

<a href="inventory.php" class="back">⬅ Back to Inventory</a>
</div>

</body>
</html>