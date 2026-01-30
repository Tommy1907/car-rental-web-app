<?php
session_start();
include "database.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$sql = "
SELECT 
    r.RENTAL_ID,
    c.NAME AS CUSTOMER_NAME,
    car.BRAND_MODEL,
    r.START_DATE,
    r.END_DATE,
    r.DAILY_RATE,
    r.TOTAL_COST,
    p.METHOD AS PAYMENT_METHOD,
    p.PAYMENT_DATE
FROM RENTAL r
JOIN CUSTOMER c ON r.CUSTOMER_ID = c.CUSTOMER_ID
JOIN CAR car ON r.CAR_ID = car.CAR_ID
LEFT JOIN PAYMENT p ON r.RENTAL_ID = p.RENTAL_ID
ORDER BY r.RENTAL_ID ASC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Reservations</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        body {
            background: #0e1726;
            color: white;
            font-family: Poppins, sans-serif;
            padding: 35px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #2a3444;
        }

        th {
            background: rgba(255,255,255,0.10);
            color: #66d9ff;
            font-size: 14px;
        }

        tr:hover {
            background: rgba(255,255,255,0.08);
        }
    </style>
</head>
<body>

<h1>All Reservations</h1>

<table>
    <tr>
        <th>Rental ID</th>
        <th>Customer</th>
        <th>Car</th>
        <th>Start</th>
        <th>End</th>
        <th>Daily Rate</th>
        <th>Total Cost</th>
        <th>Payment Method</th>
        <th>Payment Date</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row["RENTAL_ID"] ?></td>
            <td><?= $row["CUSTOMER_NAME"] ?></td>
            <td><?= $row["BRAND_MODEL"] ?></td>
            <td><?= $row["START_DATE"] ?></td>
            <td><?= $row["END_DATE"] ?></td>
            <td>$<?= number_format($row["DAILY_RATE"], 2) ?></td>
            <td>$<?= number_format($row["TOTAL_COST"], 2) ?></td>
            <td><?= $row["PAYMENT_METHOD"] ?? "—" ?></td>
            <td><?= $row["PAYMENT_DATE"] ?? "—" ?></td>
        </tr>
    <?php endwhile; ?>

</table>

</body>
</html>