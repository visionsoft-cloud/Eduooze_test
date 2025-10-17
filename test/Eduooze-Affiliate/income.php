<?php
session_start();
include 'db.php';
$sponsor_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT c.*, p.amount AS payment_amount FROM commissions c 
JOIN payments p ON c.payment_id = p.id WHERE c.sponsor_id = ?");
$stmt->execute([$sponsor_id]);
$data = $stmt->fetchAll();
?>

<h2>Your Referral Earnings</h2>
<table border="1">
<tr><th>Payment ID</th><th>Commission</th><th>Status</th><th>Date</th></tr>
<?php foreach ($data as $row): ?>
<tr>
<td><?php echo $row['payment_id']; ?></td>
<td>₹<?php echo $row['commission_amount']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php endforeach; ?>
</table>
