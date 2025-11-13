<?php

ini_set("display_errors", 1);
error_reporting(E_ALL);


$url = "https://api.escuelajs.co/api/v1/products";


$response = file_get_contents($url);


if ($response === FALSE) {
    die(" Error fetching API data.");
}

$data = json_decode($response, true);

$products = array_slice($data, 0, 12);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Product API Integration</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 40px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px;
        }

        .title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .price {
            font-size: 18px;
            color: #0d47a1;
            font-weight: bold;
        }

        .desc {
            font-size: 14px;
            color: #666;
            margin-top: 8px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <h1> Product List from API</h1>

    <div class="grid">
        <?php
        if (!empty($products)) {
            foreach ($products as $item) {
                $title = htmlspecialchars($item['title']);
                $price = htmlspecialchars($item['price']);
                $desc = htmlspecialchars(substr($item['description'], 0, 60)) . "...";
                $image = !empty($item['images'][0]) ? $item['images'][0] : "https://via.placeholder.com/300";

                echo "
                <div class='card'>
                    <img src='$image' alt='$title'>
                    <div class='card-content'>
                        <div class='title'>$title</div>
                        <div class='price'>₹$price</div>
                        <div class='desc'>$desc</div>
                    </div>
                </div>";
            }
        } else {
            echo "<p style='text-align:center;'>No products found.</p>";
        }
        ?>
    </div>
</body>
</html>
