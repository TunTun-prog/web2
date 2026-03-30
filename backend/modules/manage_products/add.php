<?php 
    include("../../config/connection.php"); 
    if (isset($_POST['submit'])) {// Kiểm tra xem việc gửi biểu mẫu có tồn tại không
        $product_title = $_POST['product_title'];// Lấy dữ liệu biểu mẫu
        $product_price = $_POST['product_price'];
        $product_quantity = $_POST['product_quantity'];
        $product_description = $_POST['product_description'];
        $imageName = $_FILES['product_image']['name'];
        $imageTemp = $_FILES['product_image']['tmp_name'];
        move_uploaded_file($imageTemp, "../../../assets/images/products/" . $imageName);// Tải hình ảnh sản phẩm lên
        $category_id = $_POST['category'];// Trích xuất dữ liệu biểu mẫu bổ sung
        $product_author = $_POST['product_author'];
        $product_discount = $_POST['product_discount'];
        $sql_add = "INSERT INTO tblproduct(category_id,product_author,product_title,product_description,product_price,product_quantity,product_image,product_discount) VALUES('".$category_id."','".$product_author."','".$product_title."','".$product_description."','".$product_price."','".$product_quantity."','".$imageName."','".$product_discount."')";
       // Xây dựng truy vấn SQL để chèn sản phẩm mới 
        mysqli_query($mysqli,$sql_add);//thêm sản phẩm mới
        }
    header('location: ../../index.php?product=product_list');//chuyển sang danh sách sản phẩm
?>