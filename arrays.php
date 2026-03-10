<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .green-txt{
            font-weight:700;
            color:green;
            font-size:40px;
        }
        .red-txt{
            font-weight:700;
            color:red;
            font-size:20px;
        }
        .blue-txt{
           font-weight:700;
            color:blue;
            font-size:20px;
        }
    </style>
</head>
<body>
</body>
</html>
<?php

    $_POST = [
    "customer name" => "Joshua Joram Kyewalabye",
    "products"      => ["Rice", "<h1>Injected an H1 successfully</h1>"],
    "quantities"    => [2, 1],
    ];

    //extract data from form
    $errors = false;

    $customerName = htmlspecialchars($_POST['customer name']);

    $products = [];
    foreach ($_POST['products'] as $product) {
    $products[] = htmlspecialchars($product);
    echo htmlspecialchars($product);
    }

    $quantities = [];
    foreach ($_POST['quantities'] as $quantity) {
    if (is_numeric($quantity)) {
        $quantities[] = (int) $quantities;
    } else {
        $errors = true;
        echo '<p class="red-txt">The quantity should be an integer</p>';
        echo '<p class="blue-txt">Please fill in fill in your quantities as integers</p>';
    }
    }

    //error checking

    if (empty($customerName)) {
    echo '<p class="red-txt">The name field is missing</p>';
    $errors = true;
    echo '<p class="blue-txt">Please fill in your name</p>';
    }
    if (empty($products)) {
    echo '<p class="red-txt">There are no products in your list</p>';
    $errors = true;
    echo '<p  class="blue-txt">Please fill in fill in your products</p>';
    }

    if (empty($quantities)) {
    echo '<p class="red-txt">The product quanitity field is still blank</p>';
    $errors = true;
    echo '<p class="blue-txt">Please fill in fill in your quantities</p>';
    }

    if (! $errors) {echo '<p class="green-txt"> Everything is fine ,Your details have been recorded successfully</p>';}

?>