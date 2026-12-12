<?php

/*
NAME : DIZON, STEFANY GEIER A.
BLOCK : WD - 201

TOPIC : Ordering System with Control Structures
*/

$menu = [
  'Chicken Adobo Meal' => 75,
  'Pancit Canton'      => 45,
  'Burger'             => 55,
  'Fried Rice'         => 25,
  'Iced Tea'           => 20,
  'Bottled Water'      => 15,
];

$name          = '';
$order_type    = '';
$payment       = '';
$items_ordered = [];
$subtotal      = 0;
$ordered       = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ordered    = true;
  $name       = trim($_POST['name'] ?? '');
  $order_type = $_POST['order_type'] ?? '';
  $payment    = $_POST['payment'] ?? '';

  foreach ($menu as $item => $price) {
    $qty = (int) ($_POST['qty'][$item] ?? 0);
    if ($qty > 0) {
      $items_ordered[$item] = $qty;
      $subtotal += $price * $qty;
    }
  }
}

$display_name = ($name !== '') ? htmlspecialchars($name) : 'Guest';

if ($subtotal >= 500) {
  $discount_rate = 10;
  $discount_note = '10% off for orders of 500 pesos or more';
} elseif ($subtotal >= 200) {
  $discount_rate = 5;
  $discount_note = '5% off for orders of 200 pesos or more';
} else {
  $discount_rate = 0;
  $discount_note = 'No discount yet. Spend 200 pesos or more to get 5% off';
}

switch ($order_type) {
  case 'dine_in':
    $service_label = 'Dine in';
    $fee = 0;
    break;
  case 'take_out':
    $service_label = 'Take out';
    $fee = 10;
    break;
  default:
    $service_label = 'Not selected';
    $fee = 0;
}

$payment_message = match ($payment) {
  'cash'  => 'Please pay at the counter.',
  'gcash' => 'Please show your GCash receipt at the counter.',
  'card'  => 'Please tap or insert your card at the counter.',
  default => 'No payment method selected.',
};

$discount = ($subtotal / 100) * $discount_rate;
$total    = $subtotal - $discount + $fee;
?>
<?php require_once 'includes/header.php'; ?>

  <h2 id="menu">Place Your Order</h2>
  <form method="post" action="canteen.php">
    <p>Name: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"></p>

    <table>
      <tr>
        <th>Item</th>
        <th>Price</th>
        <th>Quantity</th>
      </tr>
      <?php foreach ($menu as $item => $price) { ?>
      <tr>
        <td><?= $item ?></td>
        <td>&#8369;<?= number_format($price, 2) ?></td>
        <td><input type="number" name="qty[<?= $item ?>]" min="0" max="20" value="<?= $items_ordered[$item] ?? 0 ?>"></td>
      </tr>
      <?php } ?>
    </table>

    <p>Order type:
      <input type="radio" name="order_type" value="dine_in" <?= ($order_type === 'dine_in' || $order_type === '') ? 'checked' : '' ?>> Dine in
      <input type="radio" name="order_type" value="take_out" <?= ($order_type === 'take_out') ? 'checked' : '' ?>> Take out
    </p>

    <p>Payment:
      <select name="payment">
        <option value="cash"  <?= ($payment === 'cash')  ? 'selected' : '' ?>>Cash</option>
        <option value="gcash" <?= ($payment === 'gcash') ? 'selected' : '' ?>>GCash</option>
        <option value="card"  <?= ($payment === 'card')  ? 'selected' : '' ?>>Card</option>
      </select>
    </p>

    <p><input type="submit" value="Place Order" class="button"></p>
  </form>

  <h2 id="receipt">Receipt</h2>
  <?php if (!$ordered) { ?>
    <p>No order placed yet.</p>
  <?php } elseif ($subtotal === 0) { ?>
    <p>Hi <?= $display_name ?>, you did not select any items. Please set a quantity.</p>
  <?php } else { ?>
    <p>Thank you, <?= $display_name ?>!</p>
    <table>
      <tr>
        <th>Item</th>
        <th>Qty</th>
        <th>Amount</th>
      </tr>
      <?php foreach ($items_ordered as $item => $qty) { ?>
      <tr>
        <td><?= $item ?></td>
        <td><?= $qty ?></td>
        <td>&#8369;<?= number_format($menu[$item] * $qty, 2) ?></td>
      </tr>
      <?php } ?>
    </table>
    <p>Subtotal: &#8369;<?= number_format($subtotal, 2) ?></p>
    <p>Discount (<?= $discount_rate ?>%): -&#8369;<?= number_format($discount, 2) ?></p>
    <p>Order type: <?= $service_label ?> (fee: &#8369;<?= number_format($fee, 2) ?>)</p>
    <p>Total: &#8369;<?= number_format($total, 2) ?></p>
    <p><?= $discount_note ?></p>
    <p><?= $payment_message ?></p>
  <?php } ?>

  <h2 id="specials">Daily Special</h2>
  <?php
  $day = date('l');
  switch ($day) {
    case 'Monday':
      $special = 'Free Iced Tea with any meal';
      break;
    case 'Friday':
      $special = 'Burger and Fried Rice combo for 70 pesos';
      break;
    default:
      $special = 'Ask the counter for today\'s special';
  }
  ?>
  <p><?= $day ?>: <?= $special ?></p>

<?php include 'includes/footer.php'; ?>