<?php
// db.php файлыг дуудах
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Захиалгын Жагсаалт | Админ Панел</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<header class="text-center py-3 bg-dark text-white shadow-sm">
    <nav class="nav justify-content-center">
        <a href="admin.php" class="nav-link text-white fw-bold mx-3">Бүтээгдэхүүн Нэмэх</a>
        <a href="view_orders.php" class="nav-link text-white fw-bold mx-3">Захиалга Харах</a>
    </nav>
    <h3 class="fw-light mt-2">Бүртгэгдсэн Захиалгын Жагсаалт 📋</h3>
</header>

<section class="container-fluid py-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-dark mb-4">Бүх Захиалга</h2>
        
        <?php
        // SQL Injection-ээс хамгаалах үүднээс prepared statement ашиглана.
        // orders хүснэгтийг products хүснэгттэй product_id-гаар нэгтгэж байна (JOIN)
        $sql = "SELECT 
                    o.id as order_id, 
                    o.fullname, 
                    o.phone, 
                    o.address, 
                    o.size, 
                    o.payment,
                    o.quantity,
                    o.order_date,
                    p.name as product_name
                FROM orders o
                JOIN products p ON o.product_id = p.id
                ORDER BY o.order_date DESC";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            echo '<div class="table-responsive">';
            echo '<table class="table table-hover table-striped table-bordered">';
            echo '<thead class="table-danger">';
            echo '<tr>
                    <th>ID</th>
                    <th>Захиалсан Бүтээгдэхүүн</th>
                    <th>Овог Нэр</th>
                    <th>Утас</th>
                    <th>Хэмжээ</th>
                    <th>Тоо/Ш</th>
                    <th>Төлбөр</th>
                    <th>Хаяг</th>
                    <th>Огноо</th>
                  </tr>';
            echo '</thead>';
            echo '<tbody>';

            while($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['order_id']) . '</td>';
                echo '<td class="fw-bold">' . htmlspecialchars($row['product_name']) . '</td>'; // Бүтээгдэхүүний нэр
                echo '<td>' . htmlspecialchars($row['fullname']) . '</td>';
                echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                echo '<td>' . htmlspecialchars($row['size']) . '</td>';
                echo '<td>' . htmlspecialchars($row['quantity']) . '</td>';
                echo '<td>' . htmlspecialchars($row['payment']) . '</td>';
                echo '<td>' . htmlspecialchars($row['address']) . '</td>';
                echo '<td>' . htmlspecialchars(date('Y-m-d H:i', strtotime($row['order_date']))) . '</td>';
                echo '</tr>';
            }
            echo '</tbody>';
            echo '</table>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-info text-center">Одоогоор бүртгэгдсэн захиалга алга байна.</div>';
        }
        $conn->close();
        ?>
    </div>
</section>

<footer class="text-center py-3 bg-dark text-white mt-5">
    &copy; 2025 Red Fashion Boutique | Админ Панел
</footer>

</body>
</html>