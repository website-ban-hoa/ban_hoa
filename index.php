<?php
include 'db.php';
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Shop Bán Hoa</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header>
        <p>🌸 SHOP BÁN HOA – FLOWER SHOP 🌸</p>
    </header>
    <nav>
        <a href="#">Trang Chủ</a>
        <a href="#">Giới thiệu</a>
        <a href="#">Sản Phẩm</a>
        <a href="#">Giỏ hàng</a>
        <a href="#">Liên Hệ</a>
        <a href="add_product_form.php">Thêm Sản Phẩm</a>
    </nav>
    <div class="container">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="product">
                        <img src="'. $row['image'] .'" alt="'. $row['name'] .'" />
                        <h1>'. $row['name'] .'</h1>
                        <p class="price">'. $row['price'] .'</p>
                        <button>Mua Ngay</button>
                      </div>';
            }
        } else {
            echo "<p>Chưa có sản phẩm nào.</p>";
        }
        ?>
    </div>
</body>
</html>
