<?php
$books = [
    ["id" => 1, "name" => "Lap trinh PHP", "price" => 100000],
    ["id" => 2, "name" => "Lap trinh Python", "price" => 150000],
    ["id" => 3, "name" => "Lap trinh Java", "price" => 200000]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore</title>
</head>
<body>
    <h1>Website Bookstore - CI/CD Thanh Cong</h1>
    <h2>Danh sách sách</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Tên sách</th>
            <th>Giá bán</th>
        </tr>

        <?php foreach ($books as $book): ?>
        <tr>
            <td><?= $book["id"] ?></td>
            <td><?= $book["name"] ?></td>
            <td><?= number_format($book["price"]) ?> VNĐ</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>