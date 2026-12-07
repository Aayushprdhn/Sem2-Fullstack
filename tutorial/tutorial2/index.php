<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <hr>
    <h2>Exercise 1</h2>
    <?php
        // Your remaining PHP code will go here.
        
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];
        foreach ($categories as $category) {
            echo $category . "<br>";
        }
    ?>

    <hr>

    <h2>Exercise 2</h2>
    <?php
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];
        echo "Product: " . $product["name"] . "<br>";
        echo "Price: " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";
    ?>

    <hr>

    <h2>Exercise 3</h2>
    <?php
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            // Add at least three more products
            ["id" => 103, "name" => "Mechanical Keyboard", "category" => "Accessories", "price" => 4500, "stock" => 8],
            ["id" => 104, "name" => "Ultrabook Pro 14", "category" => "Laptops", "price" => 95000, "stock" => 5],
            ["id" => 105, "name" => "Bluetooth Headphones", "category" => "Audio", "price" => 3200, "stock" => 15]
        ];

        foreach ($products as $product) {
            echo "ID: " . $product["id"] . "<br>";
            echo "Name: " . $product["name"] . "<br>";
            echo "Category: " . $product["category"] . "<br>";
            echo "Price: " . $product["price"] . "<br>";
            echo "Stock: " . $product["stock"] . "<br>";
        }
    ?>

    <hr>

    <h2>Exercise 4</h2>
    <?php
        echo "<ul>";
        foreach ($products as $product) {
            echo "<li>";
            echo "Name: " . $product["name"] . " (" . $product["category"] . ") ";
            echo "Price: " . $product["price"] . " Stock: " . $product["stock"];
            echo "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 5</h2>
    <?php
        $expensiveProducts = array_filter($products, function($product) {
            return $product["price"] > 500;
        });

        echo "<ul>";
        foreach ($expensiveProducts as $product) {
            echo "<li>";
            echo "Name: " . $product["name"] . " (" . $product["category"] . ")  ";
            echo "Price: " . $product["price"] . "  Stock: " . $product["stock"];
            echo "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 6</h2>
    <?php
        $lowStockProducts = array_filter($products, function($product) {
            return $product["stock"] < 10;
        });

        echo "<ul>";
        foreach ($lowStockProducts as $product) {
            echo "<li>";
            echo "Name: " . $product["name"] . " | Stock: " . $product["stock"];
            echo "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 7</h2>
    <?php
        $productNames = array_map(function($product) {
            return $product["name"];
        }, $products);

        echo "<ul>";
        foreach ($productNames as $name) {
            echo "<li>" . $name . "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 8</h2>
    <?php
        $productLabels = array_map(function($product) {
            return $product["name"] . " - Rs. " . $product["price"];
        }, $products);

        echo "<ul>";
        foreach ($productLabels as $label) {
            echo "<li>" . $label . "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 9</h2>
    <?php
        $totalStockValue = array_reduce($products, function($carry, $product) {
            return $carry + ($product["price"] * $product["stock"]);
        }, 0);

        echo "<p>Total Stock Value: Rs. " . number_format($totalStockValue) . "</p>";
    ?>

    <hr>

    <h2>Exercise 10</h2>
    <?php
        $inStockCount = array_reduce($products, function($count, $product) {
            return $product["stock"] > 0 ? $count + 1 : $count;
        }, 0);

        echo "<p>Products in Stock: " . $inStockCount . "</p>";
    ?>

    <hr>

    <h2>Exercise 11</h2>
    <?php
        $reversedProducts = array_reverse($products);

        echo "<ul>";
        foreach ($reversedProducts as $product) {
            echo "<li>";
            echo "ID: " . $product["id"] . " — " . $product["name"] . " (" . $product["category"] . ")";
            echo "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 12</h2>
    <?php
        echo "<ul>";
        foreach ($products as $product) {
            echo "<li>";
            echo $product["name"] . " — " . formatPrice($product["price"]);
            echo "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 13</h2>
    <?php
        $budgetProducts = getProductsUnderPrice($products, 1000);

        echo "<ul>";
        foreach ($budgetProducts as $product) {
            echo "<li>";
            echo $product["name"] . " (" . $product["category"] . ") — " . formatPrice($product["price"]);
            echo "</li>";
        }
        echo "</ul>";
    ?>

    <hr>

    <h2>Exercise 14</h2>
    <p>Functions loaded successfully from <code>functions.php</code>: <?php echo formatPrice(2500); ?></p>

</body>
</html>