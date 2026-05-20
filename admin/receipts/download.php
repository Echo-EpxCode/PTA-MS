<?php
include '../../config/setup.php';

$id = intval($_GET['id']);

$query = "
SELECT r.*, p.reference_number, p.amount_paid, u.first_name, u.last_name
FROM receipts r
LEFT JOIN payments p ON p.id = r.payment_id
LEFT JOIN users u ON u.id = p.user_id
WHERE r.id = $id
";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Receipt not found");
}

$fullname = $data['first_name'] . ' ' . $data['last_name'];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Receipt Print</title>
    <style>
        body {
            font-family: Arial;
            padding: 40px;
        }

        .box {
            border: 1px solid #000;
            padding: 20px;
            width: 500px;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="box">
        <h2>PTA RECEIPT</h2>
        <p><b>Receipt:</b> <?= $data['receipt_number']; ?></p>
        <p><b>Student:</b> <?= $fullname; ?></p>
        <p><b>Reference:</b> <?= $data['reference_number']; ?></p>
        <p><b>Amount:</b> ₱<?= $data['amount_paid']; ?></p>
    </div>

</body>

</html>
