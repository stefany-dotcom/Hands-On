<?php

/*
NAME : DIZON, STEFANY GEIER A.
BLOCK : WD - 201

TOPIC : Ordering System with Control Structures
*/

$products = [
  'Toffee'    => ['price' => 2.99, 'stock' => 25, 'ordered' => 0],
  'Mints'     => ['price' => 1.99, 'stock' => 8,  'ordered' => 0],
  'Fudge'     => ['price' => 3.49, 'stock' => 0,  'ordered' => 30],
  'Chocolate' => ['price' => 2.00, 'stock' => 83, 'ordered' => 0],
  'Licorice'  => ['price' => 1.50, 'stock' => 0,  'ordered' => 0],
];

$name       = '';
$delivery   = 'pickup';
$ordered    = false;
$order      = [];
$notes      = [];
$subtotal   = 0;

$status = [];
foreach ($products as $item => $info) {
  if ($info['stock'] >= 10) {
    $status[$item] = 'Good availability';
  } elseif ($info['stock'] > 0) {
    $status[$item] = 'Low stock';
  } elseif ($info['ordered'] > 0) {
    $status[$item] = 'Coming soon';
  } else {
    $status[$item] = 'Sold out';
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ordered  = true;
  $name     = trim($_POST['name'] ?? '');
  $delivery = $_POST['delivery'] ?? 'pickup';

  foreach ($products as $item => $info) {
    $qty = (int) ($_POST['qty'][$item] ?? 0);

    if ($qty > 0 && $info['stock'] === 0) {
      $notes[] = "$item is not available right now.";
      $qty = 0;
    } elseif ($qty > $info['stock']) {
      $notes[] = "Only {$info['stock']} packs of $item are in stock, so your order was reduced.";
      $qty = $info['stock'];
    }

    if ($qty > 0) {
      $order[$item] = $qty;
      $subtotal += $info['price'] * $qty;
    }
  }
}

$display_name = ($name !== '') ? htmlspecialchars($name) : 'Guest';
$fee          = ($delivery === 'delivery') ? 5 : 0;

$day = date('l');
switch ($day) {
  case 'Monday':
    $offer = '20% off your entire order';
    break;
  case 'Saturday':
  case 'Sunday':
    $offer = '10% off your entire order';
    break;
  default:
    $offer = 'Buy three packs, get one free (ask at the counter)';
}

$discount_rate = match ($day) {
  'Monday'             => 20,
  'Saturday', 'Sunday' => 10,
  default              => 0,
};

$discount = ($subtotal / 100) * $discount_rate;
$total    = $subtotal - $discount + $fee;
?>
<?php require_once 'includes/candy-header.php'; ?>

  <h2>Offers on <?= $day ?></h2>
  <p><?= $offer ?></p>

  <h2 id="products">Place Your Order</h2>
  <form method="post" action="candy-order.php">
    <p>Name: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"></p>

    <table>
      <tr>
        <th>Candy</th>
        <th>Price</th>
        <th>Status</th>
        <th>Quantity</th>
      </tr>
      <?php foreach ($products as $item => $info) { ?>
      <tr>
        <td><?= $item ?></td>
        <td>$<?= number_format($info['price'], 2) ?></td>
        <td><?= $status[$item] ?></td>
        <td><input type="number" name="qty[<?= $item ?>]" min="0" max="100" value="<?= $order[$item] ?? 0 ?>"></td>
      </tr>
      <?php } ?>
    </table>

    <p>Get your order by:
      <input type="radio" name="delivery" value="pickup" <?= ($delivery === 'pickup') ? 'checked' : '' ?>> Pickup
      <input type="radio" name="delivery" value="delivery" <?= ($delivery === 'delivery') ? 'checked' : '' ?>> Delivery ($5)
    </p>

    <p><input type="submit" value="Place Order" class="button"></p>
  </form>

  <h2 id="receipt">Receipt</h2>
  <?php if (!$ordered) { ?>
    <p>No order placed yet.</p>
  <?php } elseif ($subtotal === 0) { ?>
    <p>Hi <?= $display_name ?>, no items were ordered. Please choose a quantity.</p>
    <?php foreach ($notes as $note) { ?>
      <p><?= $note ?></p>
    <?php } ?>
  <?php } else { ?>
    <p>Thank you, <?= $display_name ?>!</p>
    <table>
      <tr>
        <th>Candy</th>
        <th>Packs</th>
        <th>Amount</th>
      </tr>
      <?php foreach ($order as $item => $qty) { ?>
      <tr>
        <td><?= $item ?></td>
        <td><?= $qty ?></td>
        <td>$<?= number_format($products[$item]['price'] * $qty, 2) ?></td>
      </tr>
      <?php } ?>
    </table>
    <p>Subtotal: $<?= number_format($subtotal, 2) ?></p>
    <p>Discount (<?= $discount_rate ?>%): -$<?= number_format($discount, 2) ?></p>
    <p>Delivery fee: $<?= number_format($fee, 2) ?></p>
    <p>Total: $<?= number_format($total, 2) ?></p>
    <?php foreach ($notes as $note) { ?>
      <p><?= $note ?></p>
    <?php } ?>
  <?php } ?>

  <h2 id="bulk">Prices for Multiple Packs (Toffee)</h2>
  <p>
  <?php
  $counter = 1;
  $packs   = 5;
  $price   = $products['Toffee']['price'];
  while ($counter <= $packs) {
    echo $counter;
    echo ' packs cost $';
    echo number_format($price * $counter, 2);
    echo '<br>';
    $counter++;
  }
  ?>
  </p>

  <h2>Prices for Large Orders (Toffee)</h2>
  <p>
  <?php

  for ($i = 10; $i <= 100; $i = $i + 10) {
    echo $i;
    echo ' packs cost $';
    echo number_format($price * $i, 2);
    echo '<br>';
  }
  ?>
  </p>

  <h2>Fudge Restock Countdown</h2>
  <p>
  <?php

  $left = 3;
  do {
    echo $left . ' day(s) until the next batch of fudge arrives';
    echo '<br>';
    $left--;
  } while ($left > 0);
  ?>
  </p>

<?php include 'includes/candy-footer.php'; ?>