<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Бүтээгдэхүүн | NEMONE RED CLOTHES</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .product-card {
            transition: transform 0.3s ease-in-out;
        }
        .product-card:hover {
            transform: scale(1.03);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</head>
<body class="bg-light">

<header class="text-center py-4 bg-danger text-white shadow-sm">
    <nav class="nav justify-content-center">
        <a href="index.php" class="nav-link text-white fw-bold mx-3">Нүүр</a>
        <a href="products.php" class="nav-link text-white fw-bold mx-3">Бүтээгдэхүүн</a>
        <a href="order.php" class="nav-link text-white fw-bold mx-3">Захиалга</a>
    </nav>
    <h1 class="display-4 fw-light mt-2">NEMONE RED FASHION 🌹</h1>
</header>

<section id="products" class="container py-5">
    <h2 class="text-center mb-5 text-danger fw-bold">Бүх Цуглуулга</h2>
    <div class="row g-4 product-list">
        <?php
        // 🚨 $conn-ийг null-ээс хамгаалах
        if ($conn === null) {
            echo "<p class='text-center fs-5 text-danger'>Database-д холбогдоход алдаа гарсан тул бүтээгдэхүүнийг харуулах боломжгүй.</p>";
        } else {
            
            $stmt = $conn->prepare("SELECT id, name, description, price, image FROM products ORDER BY id DESC");
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    
                    $name = htmlspecialchars($row['name']);
                    $desc = htmlspecialchars($row['description']);
                    $price = htmlspecialchars(number_format($row['price']));
                    $image = htmlspecialchars($row['image']);
                    
                    // ⬇️ ЭНД ЗАСВАР ХИЙСЭН: Зургийн замд "img/"-г нэмсэн
                    echo '<div class="col-md-4">
                            <div class="card product-card h-100 shadow border-0">
                                <img src="img/'.$image.'" class="card-img-top" alt="'.$name.'" style="height: 300px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <h5 class="card-title fw-bold text-dark">'.$name.'</h5>
                                    <p class="card-text text-muted small">'.$desc.'</p>
                                    <p class="price fs-4 fw-bolder text-danger mt-3">'.$price.' ₮</p>
                                    <a href="order.php" class="btn btn-outline-danger">Захиалах</a>
                                </div>
                            </div>
                        </div>';
                }
            } else {
                echo "<p class='text-center fs-5 text-secondary'>Уучлаарай, бүтээгдэхүүн одоогоор алга байна. Database-ээ шалгана уу.</p>";
            }
            $stmt->close();
            $conn->close();
        }
        ?>
    </div>
</section>

<footer class="text-center py-3 bg-dark text-white mt-5">
    &copy; 2025 Red Fashion Boutique | Бүх эрх хуулиар хамгаалагдсан.
</footer>

</body>
</html> 