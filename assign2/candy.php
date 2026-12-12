<?php

/*
NAME : DIZON, STEFANY GEIER A.
BLOCK : WD - 201

TOPIC : Include Files to Repeat Code
*/

$stock = 25;

if ($stock >= 10) {
  $message = 'Good availability';
} elseif ($stock > 0 && $stock < 10) {
  $message = 'Low stock';
} else {
  $message = 'Out of stock';
}
?>
<?php require_once 'includes/header.php'; ?>

  <h2>Welcome</h2>
  <p>A wide selection of delicious candy handmade in our kitchen!</p>

  <h2>Chocolate</h2>
  <p><?= $message ?></p>

<?php include 'includes/footer.php'; ?>