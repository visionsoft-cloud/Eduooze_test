<?php
session_start();
include 'db.php';

$product_id = $_GET['id'];
$ref_code = isset($_GET['ref']) ? $_GET['ref'] : null;

// Store referral in session for after payment
if ($ref_code) {
    $_SESSION['referral_code'] = $ref_code;
}

$product = $pdo->prepare("SELECT * FROM products WHERE id=?");
$product->execute([$product_id]);
$prod = $product->fetch();
?>

<h2>Buy Product: <?php echo $prod['name']; ?></h2>
<p>Price: ₹<?php echo $prod['price']; ?></p>

<form method="POST" action="payment.php">
    <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
    <input type="hidden" name="price" value="<?php echo $prod['price']; ?>">
    <button type="submit">Pay Now</button>
</form>
