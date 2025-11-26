<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm Mới</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            background: #f8f1e7;
        }
        header {
            position: relative;
            text-align: center;
            padding: 60px 20px;
            font-weight: bold;
            background: url("hoa1.jpg") no-repeat center/cover;
            background-size: cover;
        }
        header::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(227, 143, 161, 0.45);
            z-index: 0;
        }
        header p {
            position: relative;
            z-index: 1;
            font-family: "Great Vibes", cursive;
            font-size: 60px;
            color: #ffffff;
            text-shadow: 2px 3px 8px rgba(17, 15, 15, 0.5);
            margin: 0;
        }
        nav {
            background: #d86c88;
            padding: 12px;
            text-align: center;
        }
        nav a {
            color: #fff7f2;
            text-decoration: none;
            margin: 0 18px;
            font-weight: bold;
            font-size: 18px;
        }
        .add-product {
            width: 90%;
            max-width: 600px;
            margin: 50px auto 100px auto;
            padding: 30px;
            background: #fff3f6;   
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            text-align: center;
            font-family: "Poppins", sans-serif;
        }
        .add-product h2 {
            font-family: "Great Vibes", cursive;
            font-size: 40px;
            color: #b20000;  
            margin-bottom: 25px;
        }
        .add-product input[type="text"],
        .add-product input[type="file"] {
            width: 80%;
            padding: 12px 10px;
            margin: 10px 0;
            border: 2px solid #e5b5c1;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }
        .add-product input[type="text"]:focus,
        .add-product input[type="file"]:focus {
            border-color: #d86c88;
        }
        .add-product button {
            background: #d86c88;
            color: #fff7f2;
            padding: 12px 30px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .add-product button:hover {
            background: #b14d6b;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <header>
        <p>🌸 THÊM SẢN PHẨM MỚI 🌸</p>
    </header>
    <nav>
        <a href="index.php">Trang Chủ</a>
        <a href="#">Giới thiệu</a>
        <a href="#">Sản Phẩm</a>
        <a href="add_product_form.php">Thêm Sản Phẩm</a>
        <a href="#">Liên Hệ</a>
    </nav>
    <div class="add-product">
        <h2>Thêm Sản Phẩm</h2>
        <form action="add_product.php" method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Tên sản phẩm" required><br>
            <input type="text" name="price" placeholder="Giá sản phẩm" required><br>
            <input type="file" name="image" required><br><br>
            <button type="submit">Thêm Sản Phẩm</button>
        </form>
    </div>

</body>
</html>
