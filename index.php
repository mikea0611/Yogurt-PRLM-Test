<?php
    $user = "Francine";
    $pagbati = "Hello," . $user;

    $offer = [
    "Strawberry Yogurt" => ["quantity" => 2, "normal_price" => 150.00, "discount" => 10.00],
];

    $reg_price = $offer['Strawberry Yogurt']['quantity'] * $offer['Strawberry Yogurt']['normal_price'];
    $offer_price = $offer['Strawberry Yogurt']['quantity'] * $offer['Strawberry Yogurt']['discount'];
    $saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/styles.css">
</head> 

<?php require 'header.php'; ?>

<body>
    <h1><?php echo $pagbati; ?></h1>

    <div class="circle"><?php echo "$" . $saving; ?></div>

    <div class="offer-details">
        <h2>Special Offer: Strawberry Yogurt</h2>
        <p><strong>Fresh and fruity! Strawberry yogurt is always a great pick!</strong></p>

        <p>Buy <?php echo $offer['Strawberry Yogurt']['quantity']; ?> packs of Strawberry Yogurt for a special price!</p>
        <p>Regular Price: $<?php echo $reg_price; ?></p>
        <p>Discounted Price: $<?php echo $offer_price; ?></p>
        <p>You save: $<?php echo $saving; ?>!</p>
    </div>

    <?php require 'footer.php'; ?>
</body>
</html>

