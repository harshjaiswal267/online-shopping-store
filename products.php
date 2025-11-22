<?php
session_start();

$products = [
    ["id"=>1, "name"=>"Classic Shirt", "price"=>20, "img"=>"shirtss.jpg"],
    ["id"=>2, "name"=>"Premium Hoodie", "price"=>35, "img"=>"hudii.jpg"],
    ["id"=>3, "name"=>"Formal Pants", "price"=>30, "img"=>"pantss.jpg"],
    ["id"=>4, "name"=>"Sports Shoes", "price"=>50, "img"=>"shoess.jpg"],
    ["id"=>5, "name"=>"Analog Watch", "price"=>45, "img"=>"watch.jpg"],
    ["id"=>6, "name"=>"Sunglasses", "price"=>25, "img"=>"glass.jpg"]
];

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (isset($_GET["add"])) {
    $id = $_GET["add"];
    foreach ($products as $p) {
        if ($p["id"] == $id) {
            $_SESSION["cart"][] = $p;
            $message = "Added to cart!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="products.php" class="active">Products</a>
    <a href="contact.php">Contact</a>
    <a href="cart.php" class="cart-btn">View Cart (<?php echo count($_SESSION["cart"]); ?>)</a>
</div>

<?php if(isset($message)) echo "<p class='alert'>$message</p>"; ?>

<h1 class="page-title">Our Products</h1>

<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <img src="<?php echo $product['img']; ?>" alt="" />
            <h3><?php echo $product["name"]; ?></h3>
            <p>$<?php echo $product["price"]; ?></p>
            <a href="products.php?add=<?php echo $product['id']; ?>" class="btn">Add to Cart</a>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
