<?php
  include("../../config/connection.php");
  session_start();
  if (isset($_POST['add'])) {
      $category_name=$_POST['category_name'];
      $sql_add = "INSERT INTO tblcategory(category_name) VALUES ('$category_name')";
      mysqli_query($mysqli,$sql_add);
      header('location: ../../index.php?cat=cat_list');
  }
?>

<!-- Đoạn mã này được sử dụng để thêm một danh mục mới vào cơ sở dữ liệu. Khi người dùng nhấn nút "add" 
trên giao diện, đoạn mã này sẽ được thực thi. Nó lấy giá trị của trường "category_name" 
từ biểu mẫu và thêm nó vào bảng "tblcategory" trong cơ sở dữ liệu. Sau đó, 
trình duyệt sẽ được chuyển hướng đến trang "index.php?cat=cat_list". -->