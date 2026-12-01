
<?php

// 1. Lấy dữ liệu từ file JSON
$file = "products.json";

if (file_exists($file)) {
    $product = json_decode(file_get_contents($file), true);
} else {
    $product = array();
}


// 2. Lưu dữ liệu vào file JSON
function saveProduct($product, $file) {
    file_put_contents($file, json_encode($product, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}


// 3. Thêm sản phẩm
if (isset($_POST["btnAdd"])) {

    $id = $_POST["id"];
    $name = $_POST["name"];
    $image = $_POST["image"];
    $price = $_POST["price"];

    // Kiểm tra ID đã tồn tại chưa
    $check = false;

    foreach ($product as $value) {
        if ($value["id"] == $id) {
            $check = true;
        }
    }

    if ($check == true) {
        echo "<script>alert('ID đã tồn tại!');</script>";
    } else {

        $object = array(
            "id" => $id,
            "name" => $name,
            "image" => $image,
            "price" => $price
        );

        $product[] = $object;

        saveProduct($product, $file);

        echo "<script>alert('Thêm sản phẩm thành công!');</script>";
    }
}


// 4. Xóa sản phẩm
if (isset($_POST["btnDelete"])) {

    $id = $_POST["idDelete"];

    foreach ($product as $key => $value) {
        if ($value["id"] == $id) {
            unset($product[$key]);
        }
    }

    // Đánh lại vị trí mảng
    $product = array_values($product);

    saveProduct($product, $file);

    echo "<script>alert('Xóa sản phẩm thành công!');</script>";
}


// 5. Lấy dữ liệu sản phẩm cần sửa
$editProduct = null;

if (isset($_POST["btnEdit"])) {

    $id = $_POST["idEdit"];

    foreach ($product as $value) {
        if ($value["id"] == $id) {
            $editProduct = $value;
        }
    }
}


// 6. Cập nhật sản phẩm
if (isset($_POST["btnUpdate"])) {

    $id = $_POST["id"];
    $name = $_POST["name"];
    $image = $_POST["image"];
    $price = $_POST["price"];
    $oldID = $_POST["oldID"];

    // Kiểm tra ID trùng với sản phẩm khác
    $check = false;

    foreach ($product as $value) {
        if ($value["id"] == $id && $value["id"] != $oldID) {
            $check = true;
        }
    }

    if ($check == true) {
        echo "<script>alert('ID đã tồn tại!');</script>";
    } else {

        foreach ($product as $key => $value) {

            if ($value["id"] == $oldID) {

                $product[$key] = array(
                    "id" => $id,
                    "name" => $name,
                    "image" => $image,
                    "price" => $price
                );

            }

        }

        saveProduct($product, $file);

        echo "<script>alert('Cập nhật sản phẩm thành công!');</script>";
    }
}


// 7. Lấy dữ liệu mới nhất
if (file_exists($file)) {
    $product = json_decode(file_get_contents($file), true);
} else {
    $product = array();
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin quản lý sản phẩm</title>

    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        form {
            width: 300px;
            border: 1px solid #ddd;
            padding: 15px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0 10px;
            box-sizing: border-box;
        }

        button {
            padding: 7px 12px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            width: 80px;
            height: 100px;
            object-fit: cover;
        }

        .btnEdit {
            background-color: #3498db;
            color: white;
            border: none;
        }

        .btnDelete {
            background-color: #e74c3c;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

<h2>Admin quản lý sản phẩm</h2>

<!-- 8. Form thêm và sửa sản phẩm -->
<form method="POST">

    <label>ID:</label>
    <input type="text" name="id"
        value="<?php echo $editProduct['id'] ?? ''; ?>"
        required>

    <label>Name:</label>
    <input type="text" name="name"
        value="<?php echo $editProduct['name'] ?? ''; ?>"
        required>

    <label>Image:</label>
    <input type="text" name="image"
        value="<?php echo $editProduct['image'] ?? ''; ?>"
        required>

    <label>Price:</label>
    <input type="number" name="price"
        value="<?php echo $editProduct['price'] ?? ''; ?>"
        min="1" required>

    <?php if ($editProduct != null) { ?>

        <input type="hidden" name="oldID"
            value="<?php echo $editProduct['id']; ?>">

        <button type="submit" name="btnUpdate">
            Update
        </button>

    <?php } else { ?>

        <button type="submit" name="btnAdd">
            OK
        </button>

    <?php } ?>

</form>


<h3>Danh sách sản phẩm</h3>

<table>

    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Image</th>
            <th>Price</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($product as $value) { ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($value["id"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($value["name"]); ?>
                </td>

                <td>
                    <img src="<?php echo htmlspecialchars($value["image"]); ?>"
                        alt="Sản phẩm">
                </td>

                <td>
                    <?php echo htmlspecialchars($value["price"]); ?>đ
                </td>

                <td>
                    <form method="POST">
                        <input type="hidden" name="idEdit"
                            value="<?php echo htmlspecialchars($value["id"]); ?>">

                        <button type="submit" name="btnEdit"
                            class="btnEdit">
                            Sửa
                        </button>
                    </form>
                </td>

                <td>
                    <form method="POST"
                        onsubmit="return confirm('Bạn có muốn xóa sản phẩm này không?')">

                        <input type="hidden" name="idDelete"
                            value="<?php echo htmlspecialchars($value["id"]); ?>">

                        <button type="submit" name="btnDelete"
                            class="btnDelete">
                            Xóa
                        </button>
                    </form>
                </td>

            </tr>

        <?php } ?>

    </tbody>

</table>

</body>
</html>
