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
        echo "Product" . $product["name"] . "<br>";
        echo "Price" . $product["price"] . "<br>";
        echo "Stock" . $product["Stock"] . "<br>";
    ?>

    <hr>

    <h2>Exercise 3
    </h2>
    <?php
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25]
            // Add at least three more products
            ["id" => 103, "name" => "Mechanical Keyboard", "category" => "Accessories", "price" => 4500, "stock" => 8],
            ["id" => 104, "name" => "Ultrabook Pro 14", "category" => "Laptops", "price" => 95000, "stock" => 5],
            ["id" => 105, "name" => "Bluetooth Headphones", "category" => "Audio", "price" => 3200, "stock" => 15]
        ];

        foreach ($products as $product) {
            echo "ID: " . $product["id"] . " | ";
            echo "Name: " . $product["name"] . " | ";
            echo "Category: " . $product["category"] . " | ";
            echo "Price: " . $product["price"] . " | ";
            echo "Stock: " . $product["stock"] . "<br>";
        }
    ?>
</body>
</html>

