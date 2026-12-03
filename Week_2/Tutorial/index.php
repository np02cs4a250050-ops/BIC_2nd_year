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
    <?php
    // Exercise 14
    require_once __DIR__ . "/functions.php";

    function renderProducts(array $products)
    {
        if (count($products) === 0) {
            echo "<p>No products to display.</p>";
            return;
        }

        echo "<ul>";
        foreach ($products as $product) {
            echo "<li>";
            echo htmlspecialchars($product["name"]) . " - ";
            echo htmlspecialchars($product["category"]) . " - ";
            echo htmlspecialchars(formatPrice($product["price"])) . " - ";
            echo "stock: " . htmlspecialchars($product["stock"]);
            echo "</li>";
        }
        echo "</ul>";
    }
    ?>

    <h2>Exercise 1</h2>
    <?php
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    echo "<ul>";
    foreach ($categories as $category) {
        echo "<li>" . htmlspecialchars($category) . "</li>";
    }
    echo "</ul>";
    ?>

    <h2>Exercise 2</h2>
    <?php
    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "<ul>";
    echo "<li>Name: " . htmlspecialchars($product["name"]) . "</li>";
    echo "<li>Price: " . htmlspecialchars(formatPrice($product["price"])) . "</li>";
    echo "<li>Stock: " . htmlspecialchars($product["stock"]) . "</li>";
    echo "</ul>";
    ?>

    <h2>Exercise 3</h2>
    <?php
    $products = [
        ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
        ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
        ["id" => 103, "name" => "Mechanical Keyboard", "category" => "Accessories", "price" => 4200, "stock" => 4],
        ["id" => 104, "name" => "Bluetooth Speaker", "category" => "Audio", "price" => 3500, "stock" => 0],
        ["id" => 105, "name" => "14-inch Laptop Sleeve", "category" => "Laptops", "price" => 950, "stock" => 9],
    ];

    echo "<p>" . count($products) . " products in the catalogue.</p>";
    ?>

    <h2>Exercise 4</h2>
    <?php
    renderProducts($products);
    ?>

    <h2>Exercise 5</h2>
    <?php
    $expensiveProducts = array_filter($products, function ($product) {
        return $product["price"] > 500;
    });

    renderProducts($expensiveProducts);
    ?>

    <h2>Exercise 6</h2>
    <?php
    $lowStockProducts = array_filter($products, function ($product) {
        return $product["stock"] < 10;
    });

    echo "<ul>";
    foreach ($lowStockProducts as $product) {
        echo "<li>" . htmlspecialchars($product["name"]) . " - stock: " . htmlspecialchars($product["stock"]) . "</li>";
    }
    echo "</ul>";
    ?>

    <h2>Exercise 7</h2>
    <?php
    $productNames = array_map(function ($product) {
        return $product["name"];
    }, $products);

    echo "<ul>";
    foreach ($productNames as $name) {
        echo "<li>" . htmlspecialchars($name) . "</li>";
    }
    echo "</ul>";
    ?>

    <h2>Exercise 8</h2>
    <?php
    $displayStrings = array_map(function ($product) {
        return $product["name"] . " - " . formatPrice($product["price"]);
    }, $products);

    echo "<ul>";
    foreach ($displayStrings as $line) {
        echo "<li>" . htmlspecialchars($line) . "</li>";
    }
    echo "</ul>";
    echo "<p>Original \$products is unchanged: " . count($products) . " products, " . count($products[0]) . " fields each.</p>";
    ?>

    <h2>Exercise 9</h2>
    <?php
    $totalStockValue = array_reduce($products, function ($carry, $product) {
        return $carry + ($product["price"] * $product["stock"]);
    }, 0);

    echo "<p>Total stock value: " . htmlspecialchars(formatPrice($totalStockValue)) . "</p>";
    ?>

    <h2>Exercise 10</h2>
    <?php
    $inStockCount = array_reduce($products, function ($carry, $product) {
        return $carry + ($product["stock"] > 0 ? 1 : 0);
    }, 0);

    echo "<p>Products in stock: " . htmlspecialchars($inStockCount) . " of " . count($products) . "</p>";
    ?>

    <h2>Exercise 11</h2>
    <?php
    $reversedProducts = array_reverse($products);

    echo "<h3>Original order</h3>";
    echo "<p>" . htmlspecialchars(implode(", ", array_column($products, "name"))) . "</p>";

    echo "<h3>Reversed order</h3>";
    echo "<p>" . htmlspecialchars(implode(", ", array_column($reversedProducts, "name"))) . "</p>";
    ?>

    <h2>Exercise 12</h2>
    <?php
    echo "<p>formatPrice(850) returns " . htmlspecialchars(formatPrice(850)) . "</p>";
    echo "<p>formatPrice(4200) returns " . htmlspecialchars(formatPrice(4200)) . "</p>";
    echo "<p>Every price on this page is rendered through formatPrice().</p>";
    ?>

    <h2>Exercise 13</h2>
    <?php
    $affordableProducts = getProductsUnderPrice($products, 1000);

    renderProducts($affordableProducts);
    ?>

    <h2>Exercise 14</h2>
    <?php
    echo "<p>formatPrice() and getProductsUnderPrice() are defined in functions.php and loaded with require_once.</p>";
    echo "<p>Page generated at " . htmlspecialchars(date("Y-m-d H:i:s")) . "</p>";
    ?>
</body>
</html>
