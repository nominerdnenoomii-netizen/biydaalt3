<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Захиалга | NEMONE RED CLOTHES</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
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

<section class="container py-5">
    <h2 class="text-center mb-5 text-danger fw-bold">Захиалга Баталгаажуулах</h2>
    
    <form class="col-lg-6 col-md-8 mx-auto p-4 border rounded shadow-lg bg-white" method="POST">
        
        <div class="mb-3">
            <label class="form-label fw-bold text-dark">Бүтээгдэхүүн Сонгох:</label>
            <select name="product" class="form-select" required>
                <option value="">Барааг сонгоно уу</option>
                <?php
                
                $stmt_select = $conn->prepare("SELECT id, name FROM products ORDER BY name ASC");
                $stmt_select->execute();
                $products = $stmt_select->get_result();
                
                while($p = $products->fetch_assoc()){
                    $id = htmlspecialchars($p['id']);
                    $name = htmlspecialchars($p['name']);
                    echo '<option value="'.$id.'">'.$name.'</option>';
                }
                $stmt_select->close();
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-dark">Хэмжээ:</label>
            <select name="size" class="form-select" required>
                <option value="">Хэмжээг сонгоно уу</option>
                <option>S</option>
                <option>M</option>
                <option>L</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-dark">Овог Нэр:</label>
            <input class="form-control" type="text" name="fullname" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-dark">Хүргэлтийн Хаяг:</label>
            <input class="form-control" type="text" name="address" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-dark">Төлбөрийн Хэлбэр:</label>
            <select class="form-select" name="payment" required>
                <option value="">Төлбөрийн хэлбэр сонгоно уу</option>
                <option>Cash on Delivery (Хүргэлтээр бэлнээр)</option>
                <option>Credit Card (Картаар)</option>
            </select>
        </div>
        
        <button class="btn btn-danger btn-lg w-100 mt-4 shadow-sm" type="submit">Захиалга Илгээх</button>
    </form>

    <?php
        
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            
          
            $product_id = filter_var($_POST['product'], FILTER_SANITIZE_NUMBER_INT);
            $size = htmlspecialchars($_POST['size']);
            $name = htmlspecialchars($_POST['fullname']);
            $address = htmlspecialchars($_POST['address']);
            $payment = htmlspecialchars($_POST['payment']);

           
            $stmt = $conn->prepare("INSERT INTO orders (product_id, size, fullname, address, payment) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $product_id, $size, $name, $address, $payment);
            
            if ($stmt->execute()) {
                echo "<div class='alert alert-success text-center mt-4 col-lg-6 col-md-8 mx-auto'>
                        <h4 class='alert-heading'>🎉 Баяр хүргэе!</h4>
                        <p>Таны захиалга амжилттай бүртгэгдлээ. Бид удахгүй тантай холбогдох болно.</p>
                      </div>";
            } else {
                echo "<div class='alert alert-danger text-center mt-4 col-lg-6 col-md-8 mx-auto'>
                        <p>Уучлаарай, захиалга бүртгэх үед алдаа гарлаа: " . $stmt->error . "</p>
                      </div>";
            }
            $stmt->close();
        }
    ?>
</section>

<footer class="text-center py-3 bg-dark text-white mt-5">
    &copy; 2025 Red Fashion Boutique | Бүх эрх хуулиар хамгаалагдсан.
</footer>

</body>
</html>