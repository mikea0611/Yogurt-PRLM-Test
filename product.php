<?php
    $name = "Francine"; 
    $greeting = "Hello!";

    if (!empty($name)) {
        $greeting = "Hello, " . $name;
    }

    $product = "Yogurt Serving"; 
    $cost = 150;  

    $totals = [];  

    for ($counter = 1; $counter <= 15; $counter++) {
        $subtotal = $cost * $counter;
        $discount = ($cost / 100) * ($counter * 4);  

        $totals[$counter] = $subtotal - $discount;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <?php require 'header.php'; ?>

    <h1><?php echo $greeting; ?></h1>
    
    <h2>Special Offer: <?php echo $product; ?></h2>

    <table class="table">
        <thead>
            <tr>
                <th>Quantity</th>
                <th>Price</th>
            </tr>
        </thead>
        
        <tbody>
        <?php foreach ($totals as $quantity => $price): ?>
            <tr>
                <td>
                    <?php 
                        echo $quantity . ' ' . ($quantity == 1 ? 'pack' : 'packs'); 
                    ?>
                </td>
                <td>
                    <?php echo "₱" . $price; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php require 'footer.php'; ?>

</body>
</html>
