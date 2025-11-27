<?php
include 'db.php'; 

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Формоос мэдээллийг авах
    $name = htmlspecialchars(trim($_POST['name']));
    $description = htmlspecialchars(trim($_POST['description']));
    $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);
    
    // 2. Зургийн файлтай ажиллах
    $image_name = 'default.jpg';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "img/";
        // Зургийн нэрийг онцгой болгох
        $image_name = time() . '_' . basename($_FILES["image"]["name"]); 
        $target_file = $target_dir . $image_name;

        // Зургийг IMG хавтас руу хуулах
        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $message = "<div class='alert alert-danger'>Зургийг хуулах үед алдаа гарлаа.</div>";
            $image_name = 'default.jpg'; // Алдаа гарвал default-ийг ашиглах
        }
    }

    // 3. Database-д оруулах (Prepared Statement ашиглан)
    if (!empty($name) && $price !== false) {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $name, $description, $price, $image_name);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>🎉 **".$name."** нэртэй бүтээгдэхүүн амжилттай нэмэгдлээ!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Алдаа гарлаа: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>Бүтээгдэхүүний нэр болон үнийг заавал бөглөнө үү!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Админ | Бүтээгдэхүүн Нэмэх</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<header class="text-center py-3 bg-dark text-white shadow-sm">
    <h3 class="fw-light">Админ Панел: Бүтээгдэхүүн Нэмэх</h3>
</header>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-4">
                <h2 class="text-center text-dark mb-4">Шинэ Бүтээгдэхүүн Нэмэх</h2>

                <?php echo $message; // Мессежийг харуулах ?>

                <form method="POST" action="admin.php" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Бүтээгдэхүүний Нэр:</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Тайлбар:</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label fw-bold">Үнэ (₮):</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Зураг Оруулах (JPG/PNG):</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-bold py-2">Бүтээгдэхүүн Нэмэх</button>
                </form>
            </div>
        </div>
    </div>
</section>

</body>
</html>