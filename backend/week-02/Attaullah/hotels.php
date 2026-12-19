<?php

$hotels = [
    ['name' => 'Shelton Rezidor', 'city' => 'Peshawar', 'price' => 8500],
    ['name' => 'Mardan Palace Inn', 'city' => 'Mardan', 'price' => 3500],
    ['name' => 'Swat View Hotel', 'city' => 'Mingora', 'price' => 4500],
    ['name' => 'Serena Hotel', 'city' => 'Islamabad', 'price' => 25000],
    ['name' => 'Khyber Star Lodge', 'city' => 'Abbottabad', 'price' => 4000],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotels List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 60%; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>

    <h2>All Hotels</h2>
    <table>
        <thead>
            <tr>
                <th>Hotel Name</th>
                <th>City</th>
                <th>Price Per Night (PKR)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hotels as $hotel): ?>
                <tr>
                    <td><?= htmlspecialchars($hotel['name']) ?></td>
                    <td><?= htmlspecialchars($hotel['city']) ?></td>
                    <td>Rs. <?= number_format($hotel['price']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Budget Hotels (Under Rs. 5,000 per night)</h2>
    <ul>
        <?php foreach ($hotels as $hotel): ?>
            <?php if ($hotel['price'] < 5000): ?>
                <li>
                    <strong><?= htmlspecialchars($hotel['name']) ?></strong> 
                    (<?= htmlspecialchars($hotel['city']) ?>) — 
                    Rs. <?= number_format($hotel['price']) ?> / night
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>

</body>
</html>
