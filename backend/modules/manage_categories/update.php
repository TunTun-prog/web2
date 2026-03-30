<?php
    include("../../config/connection.php");//kết nối csdl
    if (isset($_POST['submit']) && isset($_GET['id'])) {
        $category_id = $_GET['id'];
        $category_name = $_POST['category_name'];
        if ($category_name != "") {
            $sql_fix = "UPDATE tblcategory SET category_name = '$category_name' WHERE category_id = $category_id";
            mysqli_query($mysqli, $sql_fix); 
        }
    }
    header('location:../../index.php?cat=cat_list');
?>
<!-- đoạn mã này xử lý việc cập nhật chỉnh sửa bản ghi danh mục dựa trên dữ liệu biểu mẫu đã gửi và ID danh mục được cung cấp. 
Nó sử dụng các truy vấn và chuyển hướng SQL để duy trì tính toàn vẹn dữ liệu và điều hướng người dùng. -->