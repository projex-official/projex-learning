<?php

function calculateTotal(float $days, float $hotelPrice, float $foodPerDay, float $transport) {
    $hotelTotal = $days * $hotelPrice;
    $foodTotal = $days * $foodPerDay;
    return $hotelTotal + $foodTotal + $transport;
}

$error = "";
$totalBudget = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $days = $_POST['days'] ?? '';
    $hotel = $_POST['hotel'] ?? '';
    $food = $_POST['food'] ?? '';
    $transport = $_POST['transport'] ?? '';

    if (empty($days) || empty($hotel) || empty($food) || empty($transport)) {
        $error = "Please fill in all fields before calculating your trip budget.";
    } elseif ($days <= 0 || $hotel < 0 || $food < 0 || $transport < 0) {
        $error = "Please enter valid positive numbers.";
    } else {
        $totalBudget = calculateTotal((float)$days, (float)$hotel, (float)$food, (float)$transport);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip Budget Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; max-width: 450px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 16px; cursor: pointer; }
        .error { color: #b00020; background: #ffe6e6; padding: 10px; margin-top: 15px; border-radius: 4px; }
        .result { color: #155724; background: #d4edda; padding: 12px; margin-top: 15px; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>Trip Budget Calculator</h2>

    <form method="POST" action="">
        <label for="days">Number of Days:</label>
        <input type="number" name="days" id="days" value="<?= htmlspecialchars($_POST['days'] ?? '') ?>">

        <label for="hotel">Hotel Price per Night (PKR):</label>
        <input type="number" name="hotel" id="hotel" value="<?= htmlspecialchars($_POST['hotel'] ?? '') ?>">

        <label for="food">Food Cost per Day (PKR):</label>
        <input type="number" name="food" id="food" value="<?= htmlspecialchars($_POST['food'] ?? '') ?>">

        <label for="transport">Total Transport Cost (PKR):</label>
        <input type="number" name="transport" id="transport" value="<?= htmlspecialchars($_POST['transport'] ?? '') ?>">

        <button type="submit">Calculate Total Budget</button>
    </form>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($totalBudget !== null): ?>
        <div class="result">
            <strong>Estimated Trip Total:</strong> Rs. <?= number_format($totalBudget, 2) ?>
        </div>
    <?php endif; ?>

</body>
</html>
